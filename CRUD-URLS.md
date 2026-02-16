# Où est le CRUD ? – URLs et accès

## Poste (posts)

| Action | URL | Méthode |
|--------|-----|--------|
| **C**reate (liste + formulaire) | http://127.0.0.1:8000/poste/ | GET |
| **C**reate (formulaire) | http://127.0.0.1:8000/poste/new | GET, POST |
| **R**ead (détail d’un post) | http://127.0.0.1:8000/poste/**{id}** | GET |
| **U**pdate (formulaire) | http://127.0.0.1:8000/poste/**{id}**/edit | GET, POST |
| **D**elete | http://127.0.0.1:8000/poste/**{id}** (formulaire avec bouton Supprimer) | POST |

**Exemple :** poste d’id 1  
- Lire : http://127.0.0.1:8000/poste/1  
- Modifier : http://127.0.0.1:8000/poste/1/edit  

---

## Commentaire

| Action | URL | Méthode |
|--------|-----|--------|
| **C**reate | http://127.0.0.1:8000/commentaire/new/**{posteId}** | GET, POST |
| **U**pdate | http://127.0.0.1:8000/commentaire/**{id}**/edit | GET, POST |
| **D**elete | formulaire sur la page d’édition ou dédié | POST |

---

## Favoris (membre)

| Action | URL |
|--------|-----|
| Toggle favori | POST http://127.0.0.1:8000/favori/toggle/**{posteId}** |
| Liste des favoris | http://127.0.0.1:8000/favori/mes-favoris |

---

## Like / Dislike (membre)

- POST http://127.0.0.1:8000/post-like/**{posteId}**/like  
- POST http://127.0.0.1:8000/post-like/**{posteId}**/dislike  

---

## En pratique

1. **Liste (Read list)** : http://127.0.0.1:8000/poste/
2. **Créer (Create)** : clic sur « + Créer un post » → http://127.0.0.1:8000/poste/new
3. **Lire un post (Read)** : clic sur un post dans la liste → http://127.0.0.1:8000/poste/1 (par ex.)
4. **Modifier (Update)** : sur la page du post, clic sur « Modifier » → http://127.0.0.1:8000/poste/1/edit
5. **Supprimer (Delete)** : sur la page du post, clic sur « Supprimer » (confirmation puis POST)

**Fichiers du CRUD Poste :**
- Contrôleur : `src/Controller/PosteController.php`
- Templates : `templates/poste/index.html.twig`, `new.html.twig`, `show.html.twig`, `edit.html.twig`
- Formulaire : `src/Form/PosteType.php`
- Entité : `src/Entity/Poste.php`
