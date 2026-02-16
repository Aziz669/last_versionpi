# Documentation - Système de Posts et Commentaires

## Vue d'ensemble

Ce système permet aux **admins** et **coaches** de créer des posts, et aux **membres** de commenter, liker/disliker et ajouter aux favoris ces posts.

## Entités créées

### 1. **Poste** (`entity/Poste.php`)
Entité principale représentant un post créé par un admin ou un coach.

**Attributs :**
- `id` : Identifiant unique
- `contenu` : Contenu textuel du post
- `datePublication` : Date de publication
- `titrePoste` : Titre du post
- `datecreation` : Date de création
- `heurecreation` : Heure de création
- `statut` : Statut du post (Actif, Modéré, Fermé, Supprimé)
- `auteur` : Relation ManyToOne vers User (admin ou coach)

**Relations :**
- OneToMany avec `Commentaire`
- OneToMany avec `PostLike`
- OneToMany avec `Favori`

**Méthodes métier :**
- `Publier()` : Publie le post (statut = Actif)
- `Modifier()` : Permet la modification
- `Supprimer()` : Supprime le post (statut = Supprimé)
- `getLikesCount()` : Retourne le nombre de likes
- `getDislikesCount()` : Retourne le nombre de dislikes

### 2. **Commentaire** (`entity/Commentaire.php`)
Entité représentant un commentaire fait par un membre sur un post.

**Attributs :**
- `id` : Identifiant unique
- `contenu` : Contenu du commentaire
- `date_commentaire` : Date du commentaire
- `heure_commentaire` : Heure du commentaire
- `poste` : Relation ManyToOne vers Poste (id_poste)
- `auteur` : Relation ManyToOne vers User (id_auteur - membre)
- `statut` : Statut du commentaire (Actif, Modéré, Fermé, Supprimé)

**Méthodes métier :**
- `Publier()` : Publie le commentaire
- `Modifier()` : Permet la modification
- `Supprimer()` : Supprime le commentaire

### 3. **PostLike** (`entity/PostLike.php`)
Entité pour gérer les likes/dislikes d'un membre sur un post.

**Attributs :**
- `id` : Identifiant unique
- `user` : Relation ManyToOne vers User (membre)
- `poste` : Relation ManyToOne vers Poste
- `isLike` : Boolean (true = like, false = dislike)
- `createdAt` : Date de création

**Contrainte unique :** Un utilisateur ne peut liker/disliker qu'une seule fois par post.

### 4. **Favori** (`entity/Favori.php`)
Entité pour gérer les favoris d'un membre.

**Attributs :**
- `id` : Identifiant unique
- `user` : Relation ManyToOne vers User (membre)
- `poste` : Relation ManyToOne vers Poste
- `createdAt` : Date d'ajout aux favoris

**Contrainte unique :** Un utilisateur ne peut ajouter qu'une seule fois un post aux favoris.

### 5. **Etats** (`entity/Etats.php`)
Classe utilitaire définissant les statuts possibles.

**Constantes :**
- `ACTIF` : Post/Commentaire actif
- `MODERE` : Post/Commentaire modéré
- `FERME` : Post/Commentaire fermé
- `SUPPRIME` : Post/Commentaire supprimé

## Contrôleurs

### 1. **PosteController** (`template/controller/PosteController.php`)

**Routes :**
- `GET /poste/` : Liste tous les posts (accessible à tous)
- `GET /poste/new` : Formulaire de création (Admin/Coach uniquement)
- `POST /poste/new` : Crée un nouveau post (Admin/Coach uniquement)
- `GET /poste/{id}` : Affiche un post avec ses commentaires
- `GET /poste/{id}/edit` : Formulaire d'édition (Auteur ou Admin uniquement)
- `POST /poste/{id}/edit` : Modifie un post
- `POST /poste/{id}` : Supprime un post (Auteur ou Admin uniquement)

**Permissions :**
- **Admin** : Peut créer, modifier et supprimer tous les posts
- **Coach** : Peut créer et modifier uniquement ses propres posts
- **Membre** : Peut uniquement voir les posts

### 2. **CommentaireController** (`template/controller/CommentaireController.php`)

**Routes :**
- `GET /commentaire/new/{posteId}` : Formulaire de création
- `POST /commentaire/new/{posteId}` : Crée un nouveau commentaire (Membre uniquement)
- `GET /commentaire/{id}/edit` : Formulaire d'édition
- `POST /commentaire/{id}/edit` : Modifie un commentaire (Auteur uniquement)
- `POST /commentaire/{id}` : Supprime un commentaire (Auteur uniquement)

**Permissions :**
- **Membre** : Peut créer, modifier et supprimer uniquement ses propres commentaires

### 3. **PostLikeController** (`template/controller/PostLikeController.php`)

**Routes :**
- `POST /post-like/{posteId}/like` : Ajoute un like (Membre uniquement)
- `POST /post-like/{posteId}/dislike` : Ajoute un dislike (Membre uniquement)

**Fonctionnalités :**
- Si l'utilisateur clique sur le même bouton (like/dislike), le like/dislike est retiré
- Si l'utilisateur change d'avis (like → dislike ou vice versa), le type est modifié
- Retourne un JSON avec le nombre de likes/dislikes mis à jour

### 4. **FavoriController** (`template/controller/FavoriController.php`)

**Routes :**
- `POST /favori/toggle/{posteId}` : Ajoute/retire un post des favoris (Membre uniquement)
- `GET /favori/mes-favoris` : Liste tous les favoris d'un membre

**Fonctionnalités :**
- Toggle : Si le post est déjà en favori, il est retiré, sinon il est ajouté
- Retourne un JSON avec l'action effectuée

## Formulaires

### 1. **PosteType** (`from/PosteType.php`)
Formulaire pour créer/modifier un post.

**Champs :**
- `titrePoste` : TextType
- `contenu` : TextareaType
- `datePublication` : DateType
- `statut` : ChoiceType (avec les choix de Etats)

### 2. **CommentaireType** (`from/CommentaireType.php`)
Formulaire pour créer/modifier un commentaire.

**Champs :**
- `contenu` : TextareaType

## Repositories

Tous les repositories sont dans le dossier `repos/` :
- `PosteRepository.php` : Méthodes pour trouver les posts actifs, par auteur
- `CommentaireRepository.php` : Méthodes pour trouver les commentaires actifs d'un post
- `PostLikeRepository.php` : Méthode pour trouver le like/dislike d'un utilisateur
- `FavoriRepository.php` : Méthodes pour gérer les favoris

## Cas d'usage

### Admin crée un post
1. Admin se connecte
2. Va sur `/poste/new`
3. Remplit le formulaire (titre, contenu, date de publication)
4. Le post est créé avec statut "Actif" par défaut
5. Le post apparaît dans la liste `/poste/`

### Coach crée un post sur un plan d'exercice
1. Coach se connecte
2. Va sur `/poste/new`
3. Remplit le formulaire avec les informations du plan d'exercice de la semaine
4. Le post est créé et visible par tous

### Membre commente un post
1. Membre se connecte
2. Va sur `/poste/{id}` pour voir un post
3. Remplit le formulaire de commentaire
4. Le commentaire est ajouté et visible sous le post

### Membre like/dislike un post
1. Membre se connecte
2. Va sur `/poste/{id}`
3. Clique sur le bouton "Like" ou "Dislike"
4. Une requête AJAX est envoyée à `/post-like/{posteId}/like` ou `/post-like/{posteId}/dislike`
5. Le nombre de likes/dislikes est mis à jour

### Membre ajoute un post aux favoris
1. Membre se connecte
2. Va sur `/poste/{id}`
3. Clique sur le bouton "Favori"
4. Une requête AJAX est envoyée à `/favori/toggle/{posteId}`
5. Le post est ajouté aux favoris
6. Le membre peut voir tous ses favoris sur `/favori/mes-favoris`

## Prochaines étapes

1. **Créer les templates Twig** pour afficher les vues
2. **Ajouter le JavaScript** pour les interactions AJAX (like/dislike, favoris)
3. **Créer les migrations Doctrine** pour créer les tables en base de données :
   ```bash
   php bin/console make:migration
   php bin/console doctrine:migrations:migrate
   ```
4. **Configurer les routes** si nécessaire dans `config/routes.yaml`
5. **Ajouter la sécurité** pour vérifier les rôles utilisateurs

## Notes importantes

- Les entités font référence à `App\Entity\User` - assurez-vous que cette entité existe dans votre projet
- Les sessions sont utilisées pour gérer l'authentification - adaptez selon votre système d'authentification
- Les rôles attendus sont : `admin`, `coach`, `membre` - adaptez selon votre système de rôles
- Les templates Twig doivent être créés dans `templates/poste/`, `templates/commentaire/`, `templates/favori/`
