# Projet Symfony - Démarrage Réussi ✅

## ✅ Base de données créée

La base de données `pi_projet` a été créée avec succès dans MySQL/XAMPP.

## ✅ Tables créées

Les migrations ont été exécutées avec succès. Les tables suivantes ont été créées :

- ✅ `user` - Table des utilisateurs
- ✅ `poste` - Table des posts
- ✅ `commentaire` - Table des commentaires
- ✅ `post_like` - Table des likes/dislikes
- ✅ `favori` - Table des favoris
- ✅ `article` - Table des articles (ancienne entité)
- ✅ `comment` - Table des commentaires (ancienne entité)

## 🚀 Serveur démarré

Le serveur Symfony est maintenant en cours d'exécution sur :

**http://127.0.0.1:8000**

## 📋 Routes disponibles

Une fois le serveur démarré, vous pouvez accéder aux routes suivantes :

### Posts
- `http://127.0.0.1:8000/poste/` - Liste des posts
- `http://127.0.0.1:8000/poste/new` - Créer un post (admin/coach)
- `http://127.0.0.1:8000/poste/{id}` - Voir un post
- `http://127.0.0.1:8000/poste/{id}/edit` - Modifier un post

### Commentaires
- `http://127.0.0.1:8000/commentaire/new/{posteId}` - Créer un commentaire (membre)

### Likes/Dislikes
- `http://127.0.0.1:8000/post-like/{posteId}/like` - Liker un post (membre)
- `http://127.0.0.1:8000/post-like/{posteId}/dislike` - Disliker un post (membre)

### Favoris
- `http://127.0.0.1:8000/favori/toggle/{posteId}` - Ajouter/retirer des favoris (membre)
- `http://127.0.0.1:8000/favori/mes-favoris` - Liste des favoris (membre)

## 🔧 Commandes utiles

### Arrêter le serveur
Appuyez sur `Ctrl+C` dans le terminal où le serveur tourne.

### Redémarrer le serveur
```bash
php -S 127.0.0.1:8000 -t public
```

### Vérifier la base de données
```bash
php bin/console doctrine:schema:validate
```

### Voir les routes disponibles
```bash
php bin/console debug:router
```

### Vider le cache
```bash
php bin/console cache:clear
```

## 📝 Prochaines étapes

1. ✅ Base de données créée
2. ✅ Tables créées
3. ✅ Serveur démarré
4. ⏳ Créer les templates Twig pour les nouvelles entités
5. ⏳ Ajouter le JavaScript pour les interactions AJAX
6. ⏳ Configurer l'authentification utilisateur

## ⚠️ Notes importantes

- Assurez-vous que MySQL est démarré dans XAMPP avant de démarrer le serveur
- Les sessions sont utilisées pour l'authentification
- Les rôles attendus sont : `admin`, `coach`, `membre`

## 🐛 Dépannage

### Erreur de connexion à la base de données
1. Vérifiez que MySQL est démarré dans XAMPP
2. Vérifiez la configuration dans `.env.local`

### Erreur 404
1. Vérifiez que le serveur est bien démarré
2. Vérifiez les routes avec `php bin/console debug:router`

### Erreur de cache
```bash
php bin/console cache:clear
```
