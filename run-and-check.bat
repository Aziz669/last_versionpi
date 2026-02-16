@echo off
chcp 65001 >nul
echo ========================================
echo   PI PROJET - Controle et Demarrage
echo ========================================
echo.

cd /d "%~dp0"

echo [1/6] Verification PHP...
php -v
if errorlevel 1 (
    echo   ERREUR - PHP non trouve.
    pause
    exit /b 1
)
echo   OK
echo.

echo [2/6] Nettoyage du cache...
php bin/console cache:clear
if errorlevel 1 (
    echo   ATTENTION - Erreur cache
) else (
    echo   OK - Cache vide
)
echo.

echo [3/6] Verification du conteneur (lint:container)...
php bin/console lint:container
if errorlevel 1 (
    echo   ERREUR - Verifier la configuration des services
) else (
    echo   OK - Conteneur valide
)
echo.

echo [4/6] Verification des routes...
php bin/console debug:router
if errorlevel 1 (
    echo   ERREUR - Routes
) else (
    echo   OK - Routes chargees
)
echo.

echo [5/6] Verification du schema Doctrine...
php bin/console doctrine:schema:validate
if errorlevel 1 (
    echo   ATTENTION - Schema ou base de donnees
) else (
    echo   OK - Schema valide
)
echo.

echo [6/6] Demarrage du serveur...
echo.
echo   URL : http://127.0.0.1:8000
echo   Arret : Ctrl+C
echo.
echo ========================================
echo.

php -S 127.0.0.1:8000 -t public

pause
