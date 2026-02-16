# Configuration de la Base de Données XAMPP

## Guide étape par étape

### 1. Démarrer XAMPP

1. Ouvrez le panneau de contrôle XAMPP
2. Cliquez sur "Start" pour **Apache** et **MySQL**
3. Vérifiez que les deux services sont démarrés (fond vert)

### 2. Créer la base de données

#### Option A : Via phpMyAdmin (Recommandé)

1. Ouvrez votre navigateur et allez sur : `http://localhost/phpmyadmin`
2. Cliquez sur l'onglet "Bases de données"
3. Dans "Créer une base de données", entrez le nom : `pi_projet`
4. Sélectionnez l'interclassement : `utf8mb4_general_ci` ou `utf8mb4_unicode_ci`
5. Cliquez sur "Créer"

#### Option B : Via la ligne de commande

```bash
# Se connecter à MySQL
mysql -u root -p

# Créer la base de données
CREATE DATABASE pi_projet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Quitter MySQL
exit;
```

### 3. Configurer le fichier .env.local

Éditez le fichier `.env.local` dans la racine du projet :

```env
# Exemple pour XAMPP standard (sans mot de passe root)
DATABASE_URL="mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

**Détails de la configuration :**

- `root` : Utilisateur MySQL (par défaut dans XAMPP)
- `@` : Pas de mot de passe (laissez vide si pas de mot de passe)
- `127.0.0.1` : Adresse localhost
- `3306` : Port MySQL par défaut
- `pi_projet` : Nom de votre base de données
- `8.0.32` : Version de MySQL (ajustez selon votre version)

### 4. Vérifier la version de MySQL

Pour connaître votre version MySQL :

1. Ouvrez phpMyAdmin
2. Regardez en bas de la page, la version est affichée
3. Ou exécutez : `SELECT VERSION();` dans SQL

### 5. Créer les tables

Une fois la base de données configurée, créez les tables :

```bash
# Option 1 : Avec migrations (recommandé)
php bin/console make:migration
php bin/console doctrine:migrations:migrate

# Option 2 : Création directe du schéma
php bin/console doctrine:schema:update --force
```

### 6. Vérifier la connexion

Testez la connexion :

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:schema:validate
```

## Exemples de configuration selon différents scénarios

### Scénario 1 : XAMPP standard (pas de mot de passe)

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

### Scénario 2 : XAMPP avec mot de passe root

```env
DATABASE_URL="mysql://root:monpassword@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

### Scénario 3 : Port MySQL différent (ex: 3307)

```env
DATABASE_URL="mysql://root:@127.0.0.1:3307/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

### Scénario 4 : Utilisateur personnalisé

```env
DATABASE_URL="mysql://monuser:monpassword@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

## Dépannage

### Erreur : "Access denied for user 'root'@'localhost'"

**Solution :**
1. Vérifiez que MySQL est démarré dans XAMPP
2. Si vous avez défini un mot de passe, ajoutez-le dans `.env.local`
3. Ou réinitialisez le mot de passe root dans XAMPP

### Erreur : "Unknown database 'pi_projet'"

**Solution :**
1. Créez la base de données dans phpMyAdmin
2. Ou utilisez : `php bin/console doctrine:database:create`

### Erreur : "Connection refused"

**Solution :**
1. Vérifiez que MySQL est démarré dans XAMPP
2. Vérifiez le port (par défaut 3306)
3. Vérifiez que le firewall n'bloque pas la connexion

### Erreur : "SQLSTATE[HY000] [2002] No connection could be made"

**Solution :**
1. Vérifiez que MySQL est démarré
2. Vérifiez l'adresse (utilisez `127.0.0.1` au lieu de `localhost`)
3. Vérifiez le port MySQL

## Commandes utiles

```bash
# Créer la base de données
php bin/console doctrine:database:create

# Valider le schéma
php bin/console doctrine:schema:validate

# Mettre à jour le schéma
php bin/console doctrine:schema:update --force

# Créer une migration
php bin/console make:migration

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Voir le statut des migrations
php bin/console doctrine:migrations:status
```

## Structure des tables créées

Après l'exécution des migrations, les tables suivantes seront créées :

- `poste` : Table des posts
- `commentaire` : Table des commentaires
- `post_like` : Table des likes/dislikes
- `favori` : Table des favoris

Plus toutes les tables liées à vos autres entités existantes.
