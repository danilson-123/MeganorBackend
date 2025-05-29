@echo off
set GIT_BASH=C:\Program Files\Git\bin\bash.exe
set WORKING_DIR=C:\Users\danil\OneDrive - Instituto Politécnico de Bragança\Ambiente de Trabalho\PSW2425\psw-tp-grupo-22
set BACKUP_SCRIPT=%WORKING_DIR%\backup\backup.sh
set LOG_PATH=%WORKING_DIR%\backup\logs\backup.log

if not exist "%WORKING_DIR%\backup\logs" (
    mkdir "%WORKING_DIR%\backup\logs"
)

pushd "%WORKING_DIR%"
echo === BACKUP [%DATE% %TIME%] === >> "%LOG_PATH%"
"%GIT_BASH%" "%BACKUP_SCRIPT%" >> "%LOG_PATH%" 2>&1
popd

echo BACKUP FINALIZADO.
