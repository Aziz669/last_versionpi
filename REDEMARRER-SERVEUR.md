# Réparer « 127.0.0.1 a refusé la connexion »

Quand **Symfony** dit que le serveur tourne déjà mais que le **navigateur** affiche « connexion refusée », le serveur n’est plus (ou pas) le bon. Suivre ces étapes dans l’ordre.

---

## 1. Arrêter le serveur Symfony

Dans un terminal (PowerShell ou CMD) :

```bash
symfony server:stop
```

Attendre le message de confirmation.

---

## 2. Vérifier que vous êtes dans le bon dossier

```bash
cd c:\Users\kthir\Desktop\pi_projet
```

---

## 3. Démarrer le serveur PHP du projet

```bash
php -S 127.0.0.1:8000 -t public
```

**Important :** bien écrire **`127.0.0.1:8000`** avec **deux-points** (`:`) avant le port, pas un point.

Vous devez voir une ligne du type :
`PHP 8.1.x Development Server (http://127.0.0.1:8000) started`

---

## 4. Ne pas fermer le terminal

Tant que cette fenêtre est ouverte, le serveur reste actif. Si vous la fermez, la connexion sera à nouveau refusée.

---

## 5. Ouvrir le site dans le navigateur

- **http://127.0.0.1:8000** → redirige vers la liste des posts  
- **http://127.0.0.1:8000/poste/** → liste des posts directement  

Si une des deux pages s’affiche, le problème est résolu.

---

## Récapitulatif des commandes

```bash
symfony server:stop
cd c:\Users\kthir\Desktop\pi_projet
php -S 127.0.0.1:8000 -t public
```

Puis laisser le terminal ouvert et aller sur **http://127.0.0.1:8000**.
