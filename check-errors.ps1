# Script : Controle des erreurs uniquement (sans demarrer le serveur)
# Usage : .\check-errors.ps1

$ErrorActionPreference = "Continue"
$projectPath = $PSScriptRoot
$hasError = $false

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CONTROLE DES ERREURS - PI PROJET" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Set-Location $projectPath

# 1. PHP
Write-Host "[1] PHP..." -NoNewline
try {
    php -v 2>&1 | Out-Null
    if ($LASTEXITCODE -eq 0) { Write-Host " OK" -ForegroundColor Green } else { throw "Erreur" }
} catch {
    Write-Host " ERREUR" -ForegroundColor Red
    $hasError = $true
}

# 2. Cache
Write-Host "[2] Cache (cache:clear)..." -NoNewline
$null = php bin/console cache:clear 2>&1
if ($LASTEXITCODE -eq 0) { Write-Host " OK" -ForegroundColor Green } else {
    Write-Host " ERREUR" -ForegroundColor Red
    php bin/console cache:clear 2>&1
    $hasError = $true
}

# 3. Conteneur
Write-Host "[3] Conteneur (lint:container)..." -NoNewline
$null = php bin/console lint:container 2>&1
if ($LASTEXITCODE -eq 0) { Write-Host " OK" -ForegroundColor Green } else {
    Write-Host " ERREUR" -ForegroundColor Red
    php bin/console lint:container 2>&1
    $hasError = $true
}

# 4. Routes
Write-Host "[4] Routes (debug:router)..." -NoNewline
$null = php bin/console debug:router 2>&1
if ($LASTEXITCODE -eq 0) { Write-Host " OK" -ForegroundColor Green } else {
    Write-Host " ERREUR" -ForegroundColor Red
    $hasError = $true
}

# 5. Schema Doctrine
Write-Host "[5] Schema BDD (doctrine:schema:validate)..." -NoNewline
$null = php bin/console doctrine:schema:validate 2>&1
if ($LASTEXITCODE -eq 0) { Write-Host " OK" -ForegroundColor Green } else {
    Write-Host " ATTENTION" -ForegroundColor Yellow
    php bin/console doctrine:schema:validate 2>&1
}

# 6. Lint YAML
Write-Host "[6] Config YAML (lint:yaml)..." -NoNewline
$null = php bin/console lint:yaml config 2>&1
if ($LASTEXITCODE -eq 0) { Write-Host " OK" -ForegroundColor Green } else {
    Write-Host " ERREUR" -ForegroundColor Red
    php bin/console lint:yaml config 2>&1
    $hasError = $true
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
if ($hasError) {
    Write-Host "  Controle termine avec des ERREURS." -ForegroundColor Red
} else {
    Write-Host "  Controle OK - Aucune erreur bloquante." -ForegroundColor Green
}
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Pour lancer le serveur : .\run-and-check.ps1" -ForegroundColor Gray
Write-Host "Ou : php -S 127.0.0.1:8000 -t public" -ForegroundColor Gray
