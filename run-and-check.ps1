# Script : Lancer le projet Symfony + Contrôle des erreurs
# Usage : .\run-and-check.ps1

$ErrorActionPreference = "Continue"
$projectPath = $PSScriptRoot

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  PI PROJET - Controle et Demarrage" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Set-Location $projectPath

# 1. Verifier PHP
Write-Host "[1/6] Verification PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1
    Write-Host "  OK - $($phpVersion[0])" -ForegroundColor Green
} catch {
    Write-Host "  ERREUR - PHP non trouve. Installez PHP ou ajoutez-le au PATH." -ForegroundColor Red
    exit 1
}
Write-Host ""

# 2. Vider le cache
Write-Host "[2/6] Nettoyage du cache..." -ForegroundColor Yellow
$cacheResult = php bin/console cache:clear 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "  OK - Cache vide" -ForegroundColor Green
} else {
    Write-Host "  ATTENTION - $cacheResult" -ForegroundColor Red
}
Write-Host ""

# 3. Verifier le conteneur (erreurs de configuration)
Write-Host "[3/6] Verification du conteneur Symfony (lint:container)..." -ForegroundColor Yellow
$lintResult = php bin/console lint:container 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "  OK - Conteneur valide" -ForegroundColor Green
} else {
    Write-Host "  ERREUR - Probleme dans la configuration des services:" -ForegroundColor Red
    Write-Host "  $lintResult" -ForegroundColor Red
}
Write-Host ""

# 4. Verifier les routes
Write-Host "[4/6] Verification des routes..." -ForegroundColor Yellow
$routesResult = php bin/console debug:router 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "  OK - Routes chargees" -ForegroundColor Green
} else {
    Write-Host "  ERREUR - $routesResult" -ForegroundColor Red
}
Write-Host ""

# 5. Verifier le schema Doctrine (base de donnees)
Write-Host "[5/6] Verification du schema Doctrine (base de donnees)..." -ForegroundColor Yellow
$schemaResult = php bin/console doctrine:schema:validate 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "  OK - Schema valide" -ForegroundColor Green
} else {
    Write-Host "  ATTENTION - Schema ou mapping:" -ForegroundColor Yellow
    Write-Host "  $schemaResult" -ForegroundColor Yellow
}
Write-Host ""

# 6. Synthese et demarrage
Write-Host "[6/6] Demarrage du serveur..." -ForegroundColor Yellow
Write-Host ""
Write-Host "  URL : http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "  Arret : Ctrl+C dans ce terminal" -ForegroundColor Gray
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

php -S 127.0.0.1:8000 -t public
