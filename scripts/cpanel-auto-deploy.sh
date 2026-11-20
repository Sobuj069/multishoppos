#!/usr/bin/env bash
set -u

# ==============================================================================
# SM Cloud POS - cPanel Cron Auto-Deploy Script
# Checks origin/<branch> and only pulls + clears caches when new commits exist.
# Safe: Never deletes .env, storage/, vendor/, or public/uploads/.
# ==============================================================================

export PATH="/usr/local/cpanel/3rdparty/bin:/usr/local/bin:/usr/bin:/bin:${PATH:-}"
export GIT_TERMINAL_PROMPT=0

BRANCH="${1:-main}"
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
LOG_DIR="${PROJECT_DIR}/storage/logs"
LOG_FILE="${LOG_DIR}/auto-deploy.log"
LOCK_DIR="${LOG_DIR}/auto-deploy.lock"

mkdir -p "$LOG_DIR"

log() {
    printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$1" >> "$LOG_FILE"
}

trim_log() {
    if [ -f "$LOG_FILE" ]; then
        local lines
        lines=$(wc -l < "$LOG_FILE" 2>/dev/null || echo 0)
        if [ "$lines" -gt 500 ]; then
            tail -n 300 "$LOG_FILE" > "${LOG_FILE}.tmp" && mv "${LOG_FILE}.tmp" "$LOG_FILE"
        fi
    fi
}

# Prevent overlapping runs (with 10-minute stale lock recovery)
if ! mkdir "$LOCK_DIR" 2>/dev/null; then
    if [ -n "$(find "$LOCK_DIR" -maxdepth 0 -mmin +10 2>/dev/null)" ]; then
        rmdir "$LOCK_DIR" 2>/dev/null || rm -rf "$LOCK_DIR"
        mkdir "$LOCK_DIR" 2>/dev/null || exit 0
    else
        exit 0
    fi
fi
trap 'rmdir "$LOCK_DIR" 2>/dev/null || rm -rf "$LOCK_DIR"' EXIT

cd "$PROJECT_DIR" || {
    log "ERROR: Cannot cd into $PROJECT_DIR"
    exit 1
}

# Locate git binary
GIT_BIN=""
for candidate in \
    "$(command -v git 2>/dev/null || true)" \
    "/usr/local/cpanel/3rdparty/bin/git" \
    "/usr/bin/git" \
    "/usr/local/bin/git"; do
    if [ -n "$candidate" ] && [ -x "$candidate" ]; then
        GIT_BIN="$candidate"
        break
    fi
done

if [ -z "$GIT_BIN" ]; then
    log "ERROR: git binary not found."
    exit 1
fi

# Locate CLI PHP >= 8.1 (avoids cPanel php-cgi traps)
PHP_BIN=""
for candidate in \
    "/usr/local/bin/ea-php83" \
    "/opt/cpanel/ea-php83/root/usr/bin/php" \
    "/usr/local/bin/ea-php82" \
    "/opt/cpanel/ea-php82/root/usr/bin/php" \
    "/usr/local/bin/ea-php81" \
    "/opt/cpanel/ea-php81/root/usr/bin/php" \
    "/usr/local/bin/php" \
    "$(command -v php 2>/dev/null || true)"; do
    if [ -n "$candidate" ] && [ -x "$candidate" ]; then
        if "$candidate" -r 'exit(version_compare(PHP_VERSION, "8.1.0", ">=") && PHP_SAPI === "cli" ? 0 : 1);' 2>/dev/null; then
            PHP_BIN="$candidate"
            break
        fi
    fi
done

# Fetch latest remote refs quietly
if ! FETCH_ERR=$("$GIT_BIN" -c core.fileMode=false fetch origin "$BRANCH" 2>&1); then
    log "ERROR: git fetch origin $BRANCH failed: $FETCH_ERR"
    trim_log
    exit 1
fi

LOCAL_HASH=$("$GIT_BIN" rev-parse HEAD 2>/dev/null || echo "")
REMOTE_HASH=$("$GIT_BIN" rev-parse "origin/$BRANCH" 2>/dev/null || echo "")

if [ -z "$REMOTE_HASH" ]; then
    log "ERROR: Could not resolve origin/$BRANCH."
    trim_log
    exit 1
fi

# Exit silently if already up to date (zero load, no log spam)
if [ "$LOCAL_HASH" = "$REMOTE_HASH" ]; then
    exit 0
fi

log "Update detected (${LOCAL_HASH:0:7} -> ${REMOTE_HASH:0:7}). Deploying branch '$BRANCH'..."

CHANGED_FILES=$("$GIT_BIN" diff --name-only "$LOCAL_HASH" "$REMOTE_HASH" 2>/dev/null || true)

# Pull safely; if local tracked files conflict, stash tracked changes only (preserves .env & uploads) and reset
if ! PULL_OUT=$("$GIT_BIN" -c core.fileMode=false pull --ff-only origin "$BRANCH" 2>&1); then
    log "WARNING: fast-forward pull failed ($PULL_OUT). Stashing tracked edits and resetting to origin/$BRANCH."
    "$GIT_BIN" stash push -m "auto-deploy-backup-$(date '+%Y%m%d-%H%M%S')" >> "$LOG_FILE" 2>&1 || true
    if ! RESET_OUT=$("$GIT_BIN" -c core.fileMode=false reset --hard "origin/$BRANCH" 2>&1); then
        log "ERROR: git reset --hard origin/$BRANCH failed: $RESET_OUT"
        trim_log
        exit 1
    fi
fi

# Run composer install only if composer.json or composer.lock changed
if printf '%s\n' "$CHANGED_FILES" | grep -qE '^composer\.(json|lock)$'; then
    COMPOSER_BIN="$(command -v composer 2>/dev/null || true)"
    if [ -n "$COMPOSER_BIN" ] && [ -x "$COMPOSER_BIN" ]; then
        log "composer.json/lock changed; running composer install..."
        COMPOSER_MEMORY_LIMIT=-1 "$COMPOSER_BIN" install --no-dev --no-interaction --optimize-autoloader >> "$LOG_FILE" 2>&1 \
            || log "WARNING: composer install failed; please run manually if needed."
    else
        log "NOTE: composer.json/lock changed, but composer binary was not found."
    fi
fi

# Laravel post-deploy commands
if [ -n "$PHP_BIN" ] && [ -f "${PROJECT_DIR}/artisan" ]; then
    if printf '%s\n' "$CHANGED_FILES" | grep -qE '^database/migrations/'; then
        log "New migrations detected; running php artisan migrate --force..."
        "$PHP_BIN" artisan migrate --force >> "$LOG_FILE" 2>&1 \
            || log "WARNING: migrate --force returned a non-zero exit code."
    fi

    "$PHP_BIN" artisan view:clear >> "$LOG_FILE" 2>&1 || true
    "$PHP_BIN" artisan route:clear >> "$LOG_FILE" 2>&1 || true
    "$PHP_BIN" artisan config:clear >> "$LOG_FILE" 2>&1 || true
else
    log "WARNING: CLI PHP >= 8.1 not found; skipped artisan cache clear."
fi

COMMIT_INFO=$("$GIT_BIN" log -1 --pretty=format:'%h - %s' 2>/dev/null || echo "$REMOTE_HASH")
log "Deploy completed successfully: $COMMIT_INFO"
trim_log
exit 0
