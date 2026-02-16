# Solution de connexion

## Étapes pour se connecter

### 1. Créer un compte (première fois)

1. Allez sur **http://127.0.0.1:8000/inscription**
2. Renseignez :
   - **Email** : votre email
   - **Mot de passe** : au moins 6 caractères (il sera haché)
   - **Nom** / **Prénom** : optionnels
   - **Rôle** : **Admin**, **Coach** ou **Membre**
3. Cliquez sur **Créer le compte**

### 2. Se connecter

1. Allez sur **http://127.0.0.1:8000/connexion**
2. Saisissez l’**email** et le **mot de passe** du compte
3. Cliquez sur **Se connecter**
4. Vous êtes redirigé vers la liste des posts et pouvez créer un post (si admin/coach) ou commenter (si membre)

### 3. Se déconnecter

- Cliquez sur **Déconnexion** dans la barre de navigation (en haut à droite).

---

## Rôles

| Rôle    | Droits |
|--------|--------|
| **Admin**  | Créer, modifier, supprimer tous les posts |
| **Coach**  | Créer et modifier ses propres posts (plans d’entraînement, etc.) |
| **Membre** | Commenter, liker/disliker, mettre en favoris (pas créer de post) |

---

## URLs

- **Connexion** : http://127.0.0.1:8000/connexion  
- **Inscription** : http://127.0.0.1:8000/inscription  
- **Déconnexion** : http://127.0.0.1:8000/deconnexion  

---

## Sécurité

- Les mots de passe sont enregistrés **hachés** (fonction PHP `password_hash`).
- La session conserve l’id, le rôle et l’email après connexion.
- Aucun cookie « remember me » pour l’instant : en fermant le navigateur vous êtes déconnecté.
