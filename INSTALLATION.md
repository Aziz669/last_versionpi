# Guide d'Installation Complète

## Prérequis

- PHP 8.1 ou supérieur
- Composer installé
- XAMPP installé et configuré
- MySQL démarré dans XAMPP

## Installation étape par étape

### 1. Installer les dépendances Composer

```bash
composer install
```

Si Composer n'est pas installé, téléchargez-le depuis : https://getcomposer.org/

### 2. Configurer la base de données

#### Option A : Utiliser le script automatique (Windows PowerShell)

```powershell
.\setup-database.ps1
```

Le script vous guidera pour configurer la connexion à la base de données.

#### Option B : Configuration manuelle

1. Créez la base de données dans phpMyAdmin (`http://localhost/phpmyadmin`)
   - Nom : `pi_projet`
   - Interclassement : `utf8mb4_unicode_ci`

2. Éditez le fichier `.env.local` :

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

**Ajustez selon votre configuration :**
- Si vous avez un mot de passe root : `mysql://root:votre_mot_de_passe@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4`
- Si le port est différent : changez `3306` par votre port
- Si la version MySQL est différente : changez `8.0.32` par votre version

### 3. Créer les tables dans la base de données

```bash
# Créer les migrations
php bin/console make:migration

# Exécuter les migrations pour créer les tables
php bin/console doctrine:migrations:migrate
```

**OU** création directe du schéma :

```bash
php bin/console doctrine:schema:update --force
```

### 4. Vérifier la configuration

```bash
# Vérifier que la connexion fonctionne
php bin/console doctrine:database:create --if-not-exists

# Valider le schéma
php bin/console doctrine:schema:validate
```

### 5. Démarrer le serveur de développement

```bash
# Option 1 : Avec Symfony CLI (recommandé)
symfony server:start

# Option 2 : Avec le serveur PHP intégré
php -S 127.0.0.1:8000 -t public
```

Le projet sera accessible sur : **http://127.0.0.1:8000**

## Vérification de l'installation

### Vérifier PHP

```bash
php -v
```

Doit afficher PHP 8.1 ou supérieur.

### Vérifier Composer

```bash
composer --version
```

### Vérifier MySQL

1. Ouvrez XAMPP
2. Vérifiez que MySQL est démarré (fond vert)
3. Testez la connexion : `http://localhost/phpmyadmin`

## Structure créée

Après l'installation, votre projet aura cette structure :

```
pi_projet/
├── bin/
│   └── console          # Console Symfony
├── config/              # Configuration
│   ├── packages/       # Configuration des bundles
│   └── routes.yaml     # Routes
├── migrations/          # Migrations Doctrine
├── public/             # Point d'entrée web
│   └── index.php
├── src/                # Code source
│   ├── Controller/     # ✅ Contrôleurs créés
│   ├── Entity/         # ✅ Entités créées
│   ├── Form/           # ✅ Formulaires créés
│   ├── Repository/     # ✅ Repositories créés
│   └── Service/
├── templates/          # Templates Twig
├── var/                # Cache et logs
├── vendor/             # Dépendances Composer
├── .env                # Configuration environnement
├── .env.local          # Configuration locale (à créer)
├── composer.json       # Dépendances
└── README.md           # Documentation
```

## Entités disponibles

- ✅ **Poste** : Posts créés par admin/coach
- ✅ **Commentaire** : Commentaires des membres
- ✅ **PostLike** : Likes/dislikes
- ✅ **Favori** : Favoris des membres
- ✅ **Etats** : Classe utilitaire pour les statuts

## Routes disponibles

- `/poste/` - Liste des posts
- `/poste/new` - Créer un post (admin/coach)
- `/poste/{id}` - Voir un post
- `/poste/{id}/edit` - Modifier un post
- `/commentaire/new/{posteId}` - Commenter (membre)
- `/post-like/{posteId}/like` - Liker (membre)
- `/post-like/{posteId}/dislike` - Disliker (membre)
- `/favori/toggle/{posteId}` - Favoris (membre)
- `/favori/mes-favoris` - Mes favoris (membre)

## Dépannage

### Erreur "composer: command not found"

Installez Composer depuis https://getcomposer.org/

### Erreur de connexion à la base de données

1. Vérifiez que MySQL est démarré dans XAMPP
2. Vérifiez les identifiants dans `.env.local`
3. Vérifiez que la base de données existe

### Erreur "Class not found"

```bash
composer dump-autoload
```

### Erreur de permissions

Sur Windows, assurez-vous que les dossiers `var/` et `public/` sont accessibles en écriture.

## Prochaines étapes

1. ✅ Structure Symfony créée
2. ✅ Entités créées
3. ✅ Contrôleurs créés
4. ✅ Configuration de base de données
5. ⏳ Créer les templates Twig
6. ⏳ Ajouter le JavaScript pour les interactions AJAX
7. ⏳ Configurer l'authentification utilisateur

## Support

Pour plus d'informations :
- Consultez `README.md` pour la documentation générale
- Consultez `CONFIGURATION_DATABASE.md` pour les détails de configuration de la base de données
- Consultez `DOCUMENTATION_POSTES.md` pour la documentation du système de posts
