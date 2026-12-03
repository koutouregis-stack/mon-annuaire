@echo off
setlocal enabledelayedexpansion
chcp 65001 >nul

REM ============================================================
REM  Synchronisation automatique GitHub - mon-annuaire (v2)
REM  Fermer la fenetre (ou Ctrl+C) pour arreter proprement.
REM ============================================================

cd /d "%~dp0"

REM ---------- CONFIGURATION ----------
set "INTERVAL=60"
set "BRANCH=main"
set "REMOTE=origin"
set "LOG=%~dp0sync-log.txt"
set "LOCKFILE=%~dp0.git\sync.lock"
REM -----------------------------------

REM --- Verifications initiales ---
where git >nul 2>&1
if errorlevel 1 (
    echo [ERREUR] Git introuvable dans le PATH.
    pause & exit /b 1
)

git rev-parse --is-inside-work-tree >nul 2>&1
if errorlevel 1 (
    echo [ERREUR] Ce dossier n'est pas un depot Git.
    pause & exit /b 1
)

REM --- Verifier qu'aucune operation Git n'est en cours (rebase/merge) ---
call :check_git_state
if errorlevel 1 (
    echo [ERREUR] Une operation Git est deja en cours ^(rebase/merge^).
    echo         Terminez-la manuellement avant de relancer.
    pause & exit /b 1
)

REM --- Verifier/forcer le cache d'identifiants ---
for /f "delims=" %%c in ('git config --global credential.helper') do set "CREDHELPER=%%c"
if not defined CREDHELPER (
    echo [INFO] Configuration du cache d'identifiants Git...
    git config --global credential.helper manager
)

title Sync GitHub - mon-annuaire
echo ============================================================
echo   Synchronisation automatique GitHub - %BRANCH%
echo   Intervalle : %INTERVAL% s  ^|  Log : %LOG%
echo   Ctrl+C pour arreter proprement.
echo ============================================================
echo.

REM --- Piege Ctrl+C pour sortie propre ---
set "INTERRUPTED="
goto boucle

REM ============================================================
:boucle
if defined INTERRUPTED goto fin

REM --- Empecher deux instances simultanees ---
if exist "%LOCKFILE%" (
    echo [ATTENTION] Une autre instance semble active. Attente...
    timeout /t 5 /nobreak >nul
    goto boucle
)
echo. > "%LOCKFILE%"

set "TS=%date% %time%"
call :log "------------------------------------------------------------"
call :log "[%TS%] Synchronisation..."

REM --- 1) PULL avec rebase + autostash, detection d'echec ---
git pull --rebase --autostash %REMOTE% %BRANCH% >"%TEMP%\pull.log" 2>&1
set "PULL_RC=!errorlevel!"
if !PULL_RC! neq 0 (
    REM Verifier si un rebase est bloque (conflit)
    call :check_git_state
    if errorlevel 1 (
        call :log "  [PULL] CONFLIT detecte. Rebase interrompu."
        call :log "         Resolvez manuellement : git status / git rebase --abort"
        git rebase --abort >nul 2>&1
        call :log "         Rebase annule automatiquement."
    ) else (
        call :log "  [PULL] Echec (reseau/authentification ?)."
        type "%TEMP%\pull.log" >> "%LOG%"
    )
) else (
    call :log "  [PULL] OK"
)

REM --- 2) Ajout des modifications locales ---
git add -A >nul 2>&1

REM --- 3) Commit + push seulement si necessaire ---
git diff --cached --quiet
if errorlevel 1 (
    git commit -m "Auto-sync %TS%" >nul 2>&1
    if errorlevel 1 (
        call :log "  [COMMIT] Echec (rien a committer ou erreur)."
    ) else (
        REM Push avec un timeout pour eviter un blocage infini
        call :push_with_timeout
    )
) else (
    call :log "  [PUSH] Aucune modification locale."
)

REM --- Liberation du lock ---
del "%LOCKFILE%" >nul 2>&1

call :log "  Prochaine verification dans %INTERVAL% s..."
echo.

REM --- Attente interruptible (Ctrl+C casse le timeout) ---
timeout /t %INTERVAL% /nobreak >nul
if errorlevel 1 set "INTERRUPTED=1"
goto boucle

REM ============================================================
:fin
if exist "%LOCKFILE%" del "%LOCKFILE%" >nul 2>&1
call :log "[%date% %time%] Arret de la synchronisation."
echo.
echo Synchronisation arretee proprement. Au revoir.
timeout /t 2 >nul
exit /b 0

REM ============================================================
REM  Sous-routines
REM ============================================================

:check_git_state
REM Retourne 1 si un rebase/merge est en cours
if exist ".git\rebase-merge" exit /b 1
if exist ".git\rebase-apply" exit /b 1
if exist ".git\MERGE_HEAD" exit /b 1
exit /b 0

:push_with_timeout
REM Push avec limite de temps (via start /wait + taskkill si depassement)
set "PUSHLOG=%TEMP%\push.log"
start "" /b cmd /c "git push %REMOTE% %BRANCH% > "%PUSHLOG%" 2>&1"
REM Attendre max 30 s
set /a "TRIES=0"
:wait_push
tasklist /fi "imagename eq git.exe" 2>nul | find /i "git.exe" >nul
if errorlevel 1 goto push_done
set /a "TRIES+=1"
if !TRIES! geq 30 (
    call :log "  [PUSH] Timeout (>30s). Arret force de git.exe."
    taskkill /f /im git.exe >nul 2>&1
    goto push_done
)
timeout /t 1 /nobreak >nul
goto wait_push

:push_done
if exist "%PUSHLOG%" (
    findstr /i "error fatal rejected" "%PUSHLOG%" >nul
    if errorlevel 1 (
        call :log "  [PUSH] Modifications envoyees."
    ) else (
        call :log "  [PUSH] Echec :"
        type "%PUSHLOG%" >> "%LOG%"
    )
) else (
    call :log "  [PUSH] Statut inconnu."
)
exit /b 0

:log
echo %~1
echo %~1 >> "%LOG%"
exit /b 0