# Projet Symfony - Système de Posts et Commentaires

## Structure du Projet

Ce projet Symfony est bien structuré avec tous les dossiers standards :

```
pi_projet/
├── config/              # Configuration Symfony
│   ├── packages/       # Configuration des bundles
│   └── routes.yaml     # Configuration des routes
├── migrations/          # Migrations Doctrine
├── public/             # Point d'entrée web
│   └── index.php       # Fichier principal
├── src/                # Code source de l'application
│   ├── Controller/     # Contrôleurs
│   ├── Entity/         # Entités Doctrine
│   ├── Form/           # Formulaires Symfony
│   ├── Repository/     # Repositories Doctrine
│   └── Service/        # Services métier
├── templates/          # Templates Twig
├── var/                # Fichiers temporaires et cache
└── vendor/             # Dépendances Composer
```

## Installation

### 1. Installer les dépendances Composer

```bash
composer install
```

### 2. Configurer la base de données XAMPP

#### Étape 1 : Créer la base de données dans phpMyAdmin

1. Ouvrez XAMPP et démarrez Apache et MySQL
2. Allez sur `http://localhost/phpmyadmin`
3. Créez une nouvelle base de données (ex: `pi_projet`)

#### Étape 2 : Configurer le fichier .env.local

Éditez le fichier `.env.local` et configurez votre connexion à la base de données :

```env
# Pour XAMPP MySQL (sans mot de passe root)
DATABASE_URL="mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"

# Si vous avez un mot de passe pour root:
# DATABASE_URL="mysql://root:votre_mot_de_passe@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

**Format de DATABASE_URL :**
```
mysql://[utilisateur]:[mot_de_passe]@[host]:[port]/[nom_base]?serverVersion=[version]&charset=utf8mb4
```

**Exemples :**
- Sans mot de passe : `mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4`
- Avec mot de passe : `mysql://root:monpassword@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4`
- Port différent : `mysql://root:@127.0.0.1:3307/pi_projet?serverVersion=8.0.32&charset=utf8mb4`

### 3. Créer les tables dans la base de données

Une fois la base de données configurée, créez les migrations et exécutez-les :

```bash
# Créer les migrations à partir des entités
php bin/console make:migration

# Exécuter les migrations pour créer les tables
php bin/console doctrine:migrations:migrate
```

**OU** si vous préférez créer directement les tables sans migrations :

```bash
php bin/console doctrine:schema:update --force
```

### 4. Démarrer le serveur et contrôler les erreurs

**Option recommandée – tout en un (contrôles + démarrage) :**
```powershell
# PowerShell
.\run-and-check.ps1
```
```batch
# CMD
run-and-check.bat
```

**Contrôle des erreurs uniquement (sans démarrer le serveur) :**
```powershell
.\check-errors.ps1
```
Vérifie : PHP, cache, conteneur, routes, schéma BDD, YAML.

**Démarrage manuel :**
```bash
# Avec Symfony CLI (recommandé)
symfony server:start

# OU avec le serveur PHP intégré
php -S 127.0.0.1:8000 -t public
```

Le projet sera accessible sur : `http://127.0.0.1:8000`

## Entités créées

- **Poste** : Posts créés par admin/coach
- **Commentaire** : Commentaires des membres sur les posts
- **PostLike** : Likes/dislikes des membres
- **Favori** : Favoris des membres
- **Etats** : Classe utilitaire pour les statuts

## Routes disponibles

- `/poste/` - Liste des posts
- `/poste/new` - Créer un post (admin/coach)
- `/poste/{id}` - Voir un post
- `/poste/{id}/edit` - Modifier un post
- `/commentaire/new/{posteId}` - Créer un commentaire (membre)
- `/post-like/{posteId}/like` - Liker un post (membre)
- `/post-like/{posteId}/dislike` - Disliker un post (membre)
- `/favori/toggle/{posteId}` - Ajouter/retirer des favoris (membre)
- `/favori/mes-favoris` - Liste des favoris (membre)

## Configuration XAMPP

### Vérifier que MySQL fonctionne

1. Ouvrez le panneau de contrôle XAMPP
2. Vérifiez que MySQL est démarré (bouton "Start")
3. Le port par défaut est **3306**

### Vérifier la connexion

Vous pouvez tester la connexion avec cette commande :

```bash
php bin/console doctrine:database:create
```

Si la base existe déjà, utilisez :

```bash
php bin/console doctrine:schema:validate
```

## Dépannage

### Erreur de connexion à la base de données

1. Vérifiez que MySQL est démarré dans XAMPP
2. Vérifiez les identifiants dans `.env.local`
3. Vérifiez que la base de données existe dans phpMyAdmin
4. Vérifiez le port MySQL (par défaut 3306)

### Erreur "Class not found"

Exécutez :
```bash
composer dump-autoload
```

### Erreur de permissions

Sur Windows, assurez-vous que les dossiers `var/` et `public/` sont accessibles en écriture.

## Notes importantes

- Assurez-vous que l'entité `User` existe dans `src/Entity/User.php`
- Les rôles attendus sont : `admin`, `coach`, `membre`
- Les sessions sont utilisées pour l'authentification
