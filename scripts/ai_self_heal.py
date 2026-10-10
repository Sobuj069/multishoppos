"""
Autonomous Self-Healing Engine for CI/CD & Local Execution.
Runs tests, diagnoses failures against SPEC.md, uses Gemini to generate code patches, and updates files.
"""

import argparse
import json
import os
import re
import subprocess
import sys
from pathlib import Path
from typing import Any, Dict, List, Optional
from pydantic import BaseModel, Field


class FileFix(BaseModel):
    file_path: str = Field(description="Relative path from project root, e.g. resources/views/example.blade.php or app/Http/Controllers/HomeController.php")
    content: str = Field(description="Complete new file content")
    explanation: str = Field(description="Concise 1-line reason for this fix")


class FixResponse(BaseModel):
    fixes: List[FileFix] = Field(description="List of file modifications to fix the test failures")


def run_command(cmd: str | list[str], cwd: Path) -> tuple[int, str, str]:
    try:
        proc = subprocess.run(
            cmd,
            cwd=str(cwd),
            shell=isinstance(cmd, str),
            capture_output=True,
            text=True,
            timeout=300,
        )
        return proc.returncode, proc.stdout, proc.stderr
    except subprocess.TimeoutExpired:
        return -1, "", "Execution timed out (300s)"
    except Exception as exc:
        return -1, "", str(exc)


def _parse_fixes_from_text(text: str) -> List[Dict[str, str]]:
    clean = re.sub(r"^```(?:json)?\s*", "", text.strip())
    clean = re.sub(r"\s*```$", "", clean)
    try:
        data = json.loads(clean, strict=False)
        if isinstance(data, dict) and "fixes" in data:
            return data["fixes"]
        if isinstance(data, list):
            return data
    except Exception:
        pass
    start = clean.find("[")
    end = clean.rfind("]")
    if start != -1 and end != -1:
        try:
            return json.loads(clean[start:end+1], strict=False)
        except Exception:
            pass
    fixes = []
    blocks = re.findall(r'\{\s*"file_path"\s*:\s*"([^"]+)"\s*,\s*"content"\s*:\s*"(.*?)"\s*,\s*"explanation"\s*:\s*"([^"]*)"\s*\}', clean, re.DOTALL)
    for path, content, exp in blocks:
        content_decoded = content.replace('\\"', '"').replace('\\n', '\n').replace('\\t', '\t').replace('\\r', '')
        fixes.append({
            "file_path": path,
            "content": content_decoded,
            "explanation": exp,
        })
    return fixes


def call_gemini_fixer(
    api_key: str,
    spec_content: str,
    failing_cmd: str,
    stdout: str,
    stderr: str,
    project_dir: Path,
    model_name: str = "gemini-3.1-flash-lite",
) -> List[Dict[str, str]]:
    from google import genai

    client = genai.Client(api_key=api_key)

    referenced_files = []
    err_text = stdout + "\n" + stderr
    matches = re.findall(r"([a-zA-Z0-9_\-\\/]+\.(?:php|blade\.php|js|ts|vue|json|env)):?(\d+)?", err_text)
    for m in matches:
        p = m[0].replace("/", os.sep).replace("\\", os.sep)
        cand = project_dir / p
        if cand.is_file() and p not in referenced_files and "vendor" not in p and "node_modules" not in p:
            referenced_files.append(p)

    file_snippets = []
    for rf in referenced_files[:4]:
        try:
            full_p = project_dir / rf
            snippet = full_p.read_text(encoding="utf-8", errors="ignore")
            file_snippets.append(f"### Current Content of `{rf}`:\n```\n{snippet[:4000]}\n```")
        except Exception:
            pass

    snippets_str = "\n\n".join(file_snippets)

    prompt = f"""You are an expert autonomous software engineer and Laravel / Full-Stack code fixer.
A test suite execution failed for this project in CI/CD or local test runner.
Your task is to analyze the error stack trace and the system SPEC.md rules, and provide the exact file fixes so all tests pass and system integrity is preserved.

### System Specification (SPEC.md):
{spec_content[:4000]}

### Failing Command:
`{failing_cmd}`

### Error Output / Stack Trace:
{stdout[-3500:] if stdout else ""}
{stderr[-3500:] if stderr else ""}

{snippets_str}

### INSTRUCTIONS:
1. Identify the root cause of the test failure.
2. Provide the complete updated code for each file that needs to be created or modified.
3. Fix all related Blade components, routes, migrations, models, or controllers so the test passes.
"""

    models_to_try = [model_name, "gemini-3.1-flash-lite", "gemini-3.7-flash", "gemini-flash-latest"]
    seen = set()
    candidate_models = [m for m in models_to_try if not (m in seen or seen.add(m))]

    for m_cand in candidate_models:
        try:
            print(f"[*] Querying Gemini ({m_cand})...")
            response = client.models.generate_content(
                model=m_cand,
                contents=prompt,
                config={
                    "response_mime_type": "application/json",
                    "response_schema": FixResponse,
                }
            )
            text = response.text.strip() if response.text else ""
            fixes = _parse_fixes_from_text(text)
            if fixes:
                return fixes
        except Exception as exc:
            print(f"[!] {m_cand} structured call returned error: {exc}. Trying fallback format...")
            try:
                response = client.models.generate_content(
                    model=m_cand,
                    contents=prompt + '\n\nOutput ONLY a valid JSON array of objects: [{"file_path": "relative/path.php", "content": "complete file content", "explanation": "why"}]',
                )
                text = response.text.strip() if response.text else ""
                fixes = _parse_fixes_from_text(text)
                if fixes:
                    return fixes
            except Exception as exc2:
                print(f"[!] {m_cand} fallback call failed: {exc2}")

    return []


def main() -> None:
    parser = argparse.ArgumentParser(description="Autonomous Self-Healing CI/CD Engine")
    parser.add_argument("--project-dir", "-d", default=".", help="Target project directory")
    parser.add_argument("--spec", "-s", default="SPEC.md", help="Specification file")
    parser.add_argument("--test-cmd", "-t", default="php artisan test", help="Test command to run")
    parser.add_argument("--max-iter", "-i", type=int, default=5, help="Max iterations")
    parser.add_argument("--model", "-m", default="gemini-3.1-flash-lite", help="Model name")
    args = parser.parse_args()

    project_dir = Path(args.project_dir).resolve()
    spec_file = (project_dir / args.spec) if not Path(args.spec).is_absolute() else Path(args.spec)
    api_key = os.environ.get("GEMINI_API_KEY") or os.environ.get("GOOGLE_API_KEY")

    if not api_key:
        print("[-] Error: GEMINI_API_KEY or GOOGLE_API_KEY environment variable is required.")
        sys.exit(1)

    spec_content = spec_file.read_text(encoding="utf-8") if spec_file.is_file() else ""

    print(f"[*] Starting AI Self-Healing Workflow for: {project_dir}")
    print(f"[*] Test Command: {args.test_cmd}")

    iteration = 0
    while iteration < args.max_iter:
        iteration += 1
        print(f"\n[*] --- [Iteration {iteration}/{args.max_iter}] Running Test Verification ---")
        code, out, err = run_command(args.test_cmd, cwd=project_dir)

        if code == 0:
            print(f"\n[+] 🎉 ALL TESTS & SPECIFICATIONS PASSED ON ITERATION {iteration}!")
            sys.exit(0)

        print(f"[-] Test failed with exit code {code}")
        err_snippet = "\n".join([l for l in (out + '\n' + err).splitlines() if 'FAILED' in l or 'Exception' in l or 'Error' in l][:6])
        if err_snippet:
            print(f"[!] Failure points:\n{err_snippet}")

        print("[*] Diagnosing failure with Gemini AI...")
        fixes = call_gemini_fixer(
            api_key=api_key,
            spec_content=spec_content,
            failing_cmd=args.test_cmd,
            stdout=out,
            stderr=err,
            project_dir=project_dir,
            model_name=args.model,
        )

        if not fixes:
            print("[-] Gemini could not generate fixes. Aborting.")
            sys.exit(1)

        print(f"[+] Applying fixes for {len(fixes)} file(s)...")
        for fix in fixes:
            rel_path = fix.file_path if hasattr(fix, "file_path") else (fix.get("file_path", "") if isinstance(fix, dict) else "")
            content = fix.content if hasattr(fix, "content") else (fix.get("content", "") if isinstance(fix, dict) else "")
            explanation = fix.explanation if hasattr(fix, "explanation") else (fix.get("explanation", "") if isinstance(fix, dict) else "")

            if not rel_path or not content:
                continue

            target_file = project_dir / rel_path
            target_file.parent.mkdir(parents=True, exist_ok=True)
            target_file.write_text(content, encoding="utf-8")
            print(f"[+] Modified `{rel_path}` ({explanation})")

    print(f"[-] Reached maximum iterations ({args.max_iter}) without passing all tests.")
    sys.exit(1)


if __name__ == "__main__":
    main()
