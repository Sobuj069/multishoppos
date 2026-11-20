@echo off
setlocal
cd /d "%~dp0.."

set "GIT_EXE=G:\laragon\bin\git\bin\git.exe"
if not exist "%GIT_EXE%" set "GIT_EXE=git"

echo ============================================
echo   SM Cloud POS - Auto Push to GitHub/cPanel
echo ============================================
echo.

for /f "delims=" %%i in ('"%GIT_EXE%" status --porcelain') do set HAS_CHANGES=1
if not defined HAS_CHANGES (
    echo No local changes found to push.
    pause
    exit /b 0
)

"%GIT_EXE%" status -s
echo.
set /p COMMIT_MSG="Enter update note (or press Enter for auto message): "
if "%COMMIT_MSG%"=="" set "COMMIT_MSG=update: %date% %time%"

"%GIT_EXE%" add -A
"%GIT_EXE%" commit -m "%COMMIT_MSG%"
if errorlevel 1 (
    echo Commit failed!
    pause
    exit /b 1
)

"%GIT_EXE%" push origin main
if errorlevel 1 (
    echo Push failed! Check internet or GitHub credentials.
    pause
    exit /b 1
)

echo.
echo [SUCCESS] Pushed to GitHub! cPanel Cron Job will auto-update your live site shortly.
pause
