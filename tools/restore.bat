@echo off
REM XAMPP (Windows) uchun tiklash: tools\restore.bat backups\20261217_120000
setlocal
cd /d "%~dp0.."
if "%~1"=="" (echo Zaxira papkasini ko'rsating & exit /b 1)
set MYSQL_BIN=C:\xampp\mysql\bin
set /p ANS=Joriy baza va fayllar almashtiriladi. Davom etasizmi? (ha/yo'q) 
if /i not "%ANS%"=="ha" (echo Bekor qilindi & exit /b 0)
"%MYSQL_BIN%\mysql.exe" -u root -p --default-character-set=utf8mb4 < "%~1\database.sql"
rmdir /s /q storage\uploads
powershell -NoProfile -Command "Expand-Archive -Path '%~1\uploads.zip' -DestinationPath 'storage' -Force"
echo Tiklandi: %~1
endlocal
