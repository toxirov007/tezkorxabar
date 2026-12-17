@echo off
REM XAMPP (Windows) uchun zaxira nusxa. Loyiha papkasida ishga tushiring: tools\backup.bat
setlocal
cd /d "%~dp0.."
set MYSQL_BIN=C:\xampp\mysql\bin
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyyMMdd_HHmmss"') do set STAMP=%%i
set OUT=backups\%STAMP%
mkdir "%OUT%"
"%MYSQL_BIN%\mysqldump.exe" -u root -p --single-transaction --default-character-set=utf8mb4 --databases tezkorxabar > "%OUT%\database.sql"
powershell -NoProfile -Command "Compress-Archive -Path 'storage\uploads' -DestinationPath '%OUT%\uploads.zip'"
echo Zaxira tayyor: %OUT%
endlocal
