@echo off
chcp 65001 >nul
title Serveur Symfony - Port 8080

cd /d "%~dp0"

set "PHPEXE=php"
where php >nul 2>&1
if errorlevel 1 (
    if exist "C:\xampp\php\php.exe" set "PHPEXE=C:\xampp\php\php.exe"
    if exist "C:\xampp1\php\php.exe" set "PHPEXE=C:\xampp1\php\php.exe"
)

echo Serveur sur le port 8080 (si 8000 ne marche pas)
echo.
echo Ouvrez : http://127.0.0.1:8080
echo.
"%PHPEXE%" -S 127.0.0.1:8080 -t public
pause
