# Script de configuration de la base de données XAMPP pour Symfony
Write-Host "=== Configuration de la Base de Donnees XAMPP ===" -ForegroundColor Green
Write-Host ""

# Vérifier si PHP est disponible
$phpCheck = php -v 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERREUR: PHP n'est pas installe ou n'est pas dans le PATH" -ForegroundColor Red
    Write-Host "Assurez-vous que PHP est installe et accessible depuis la ligne de commande" -ForegroundColor Yellow
    exit 1
}

Write-Host "PHP trouve: $($phpCheck[0])" -ForegroundColor Cyan
Write-Host ""

# Demander les informations de connexion
Write-Host "Veuillez entrer les informations de connexion MySQL:" -ForegroundColor Yellow
Write-Host ""

$dbUser = Read-Host "Utilisateur MySQL (par defaut: root)"
if ([string]::IsNullOrWhiteSpace($dbUser)) {
    $dbUser = "root"
}

$dbPassword = Read-Host "Mot de passe MySQL (laissez vide si aucun)" -AsSecureString
$dbPasswordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($dbPassword))

$dbHost = Read-Host "Host MySQL (par defaut: 127.0.0.1)"
if ([string]::IsNullOrWhiteSpace($dbHost)) {
    $dbHost = "127.0.0.1"
}

$dbPort = Read-Host "Port MySQL (par defaut: 3306)"
if ([string]::IsNullOrWhiteSpace($dbPort)) {
    $dbPort = "3306"
}

$dbName = Read-Host "Nom de la base de donnees (par defaut: pi_projet)"
if ([string]::IsNullOrWhiteSpace($dbName)) {
    $dbName = "pi_projet"
}

$dbVersion = Read-Host "Version MySQL (par defaut: 8.0.32)"
if ([string]::IsNullOrWhiteSpace($dbVersion)) {
    $dbVersion = "8.0.32"
}

# Construire la DATABASE_URL
if ([string]::IsNullOrWhiteSpace($dbPasswordPlain)) {
    $databaseUrl = "mysql://$dbUser@$dbHost`:$dbPort/$dbName?serverVersion=$dbVersion&charset=utf8mb4"
} else {
    $databaseUrl = "mysql://$dbUser`:$dbPasswordPlain@$dbHost`:$dbPort/$dbName?serverVersion=$dbVersion&charset=utf8mb4"
}

Write-Host ""
Write-Host "Configuration genere:" -ForegroundColor Green
Write-Host "DATABASE_URL=`"$databaseUrl`"" -ForegroundColor Cyan
Write-Host ""

# Écrire dans .env.local
$envLocalPath = ".env.local"
$envContent = "# Configuration de la base de donnees`n"
$envContent += "# Genere automatiquement le $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')`n"
$envContent += "DATABASE_URL=`"$databaseUrl`"`n"

Set-Content -Path $envLocalPath -Value $envContent -Encoding UTF8

Write-Host "Fichier .env.local cree avec succes!" -ForegroundColor Green
Write-Host ""

# Proposer de créer la base de données
$createDb = Read-Host "Voulez-vous creer la base de donnees maintenant? (o/n)"
if ($createDb -eq "o" -or $createDb -eq "O" -or $createDb -eq "oui") {
    Write-Host ""
    Write-Host "Creation de la base de donnees..." -ForegroundColor Yellow
    
    # Construire la commande MySQL
    if ([string]::IsNullOrWhiteSpace($dbPasswordPlain)) {
        $mysqlCmd = "mysql -u $dbUser -h $dbHost -P $dbPort -e `"CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`""
    } else {
        $mysqlCmd = "mysql -u $dbUser -p$dbPasswordPlain -h $dbHost -P $dbPort -e `"CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`""
    }
    
    try {
        Invoke-Expression $mysqlCmd 2>&1 | Out-Null
        if ($LASTEXITCODE -eq 0) {
            Write-Host "Base de donnees '$dbName' creee avec succes!" -ForegroundColor Green
        } else {
            Write-Host "ATTENTION: Impossible de creer la base de donnees automatiquement." -ForegroundColor Yellow
            Write-Host "Veuillez la creer manuellement dans phpMyAdmin ou avec MySQL." -ForegroundColor Yellow
        }
    } catch {
        Write-Host "ATTENTION: Impossible de creer la base de donnees automatiquement." -ForegroundColor Yellow
        Write-Host "Veuillez la creer manuellement dans phpMyAdmin." -ForegroundColor Yellow
    }
}

Write-Host ""
Write-Host "=== Prochaines etapes ===" -ForegroundColor Green
Write-Host "1. Verifiez que MySQL est demarre dans XAMPP" -ForegroundColor Cyan
Write-Host "2. Si la base n'existe pas, creez-la dans phpMyAdmin: http://localhost/phpmyadmin" -ForegroundColor Cyan
Write-Host "3. Installez les dependances: composer install" -ForegroundColor Cyan
Write-Host "4. Creez les tables: php bin/console doctrine:migrations:migrate" -ForegroundColor Cyan
Write-Host ""
Write-Host "Configuration terminee!" -ForegroundColor Green
