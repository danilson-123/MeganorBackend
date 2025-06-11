@echo off
set PHP_PATH=C:\xampp\php\php.exe
set YII_SCRIPT="C:\Users\danil\OneDrive - Instituto Politécnico de Bragança\Ambiente de Trabalho\PSW2425\psw-tp-grupo-22\yii"
set COMANDO=notificacao/limpar-ocultas-antigas
set WORKING_DIR="C:\Users\danil\OneDrive - Instituto Politécnico de Bragança\Ambiente de Trabalho\PSW2425\psw-tp-grupo-22"
set LOG_PATH=%WORKING_DIR%\logs\app.log

if not exist %WORKING_DIR%\logs (
    mkdir %WORKING_DIR%\logs
)

pushd %WORKING_DIR%
echo === LOG [%DATE% %TIME%] === >> %LOG_PATH%
%PHP_PATH% %YII_SCRIPT% %COMANDO% >> %LOG_PATH% 2>&1
popd

echo FIM.
