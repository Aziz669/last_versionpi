@echo off
chcp 65001 >nul
title Serveur Symfony - PI Projet

cd /d "%~dp0"

echo ========================================
echo   Demarrage du serveur - PI Projet
echo ========================================
echo.

REM Essayer PHP dans le PATH, sinon XAMPP
set "PHPEXE=php"
where php >nul 2>&1
if errorlevel 1 (
    if exist "C:\xampp\php\php.exe" set "PHPEXE=C:\xampp\php\php.exe"
    if exist "C:\xampp1\php\php.exe" set "PHPEXE=C:\xampp1\php\php.exe"
)

"%PHPEXE%" -v >nul 2>&1
if errorlevel 1 (
    echo   ERREUR : PHP introuvable.
    echo   Ajoutez PHP au PATH ou installez XAMPP.
    echo.
    pause
    exit /b 1
)

echo   PHP trouve. Demarrage du serveur...
echo.
echo   URL a ouvrir dans le navigateur :
echo   http://127.0.0.1:8000
echo.
echo   Test serveur : http://127.0.0.1:8000/test.php
echo.
echo   NE FERMEZ PAS CETTE FENETRE.
echo   Arret : Ctrl+C
echo ========================================
echo.

"%PHPEXE%" -S 127.0.0.1:8000 -t public

echo.
echo Serveur arrete.
pause
