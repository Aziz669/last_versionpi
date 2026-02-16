# Comment lancer le serveur (éviter "connexion refusée")

## Pourquoi "127.0.0.1 a refusé la connexion" ?

Cette erreur apparaît quand **aucun programme n’écoute** sur `http://127.0.0.1:8000`. En pratique :
- le serveur n’a pas été démarré, ou
- la fenêtre du terminal où il tourne a été fermée, ou
- vous utilisez une autre URL que celle affichée par la commande.

---

## Méthode 1 : Lancer avec le script (recommandé)

1. Dans l’explorateur Windows, allez dans le dossier du projet :  
   `c:\Users\kthir\Desktop\pi_projet`
2. **Double-cliquez** sur **`demarrer-serveur.bat`**
3. Une fenêtre noire (invite de commandes) s’ouvre : **ne la fermez pas**
4. Dans votre navigateur, ouvrez : **http://127.0.0.1:8000**

Tant que la fenêtre du script reste ouverte, le serveur tourne et la page doit s’afficher.

---

## Méthode 2 : Lancer avec `symfony serve`

1. Ouvrez un terminal (PowerShell ou CMD).
2. Allez dans le projet :
   ```bash
   cd c:\Users\kthir\Desktop\pi_projet
   ```
3. Lancez :
   ```bash
   symfony serve
   ```
4. **Regardez le texte affiché dans le terminal.** Vous verrez une ligne du type :
   - `The server is running at https://127.0.0.1:8000`  
   - ou `http://127.0.0.1:8001`  
   - ou une adresse comme `https://pi-projet.wip`
5. **Ouvrez exactement l’URL indiquée** dans le navigateur (pas forcément `127.0.0.1:8000` si un autre port ou domaine est affiché).
6. **Ne fermez pas le terminal** tant que vous voulez utiliser le site.

Si vous fermez le terminal, le serveur s’arrête et vous retrouverez « connexion refusée ».

---

## Méthode 3 : Lancer avec PHP (sans Symfony CLI)

1. Ouvrez un terminal.
2. Allez dans le projet :
   ```bash
   cd c:\Users\kthir\Desktop\pi_projet
   ```
3. Lancez :
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
4. Ouvrez **http://127.0.0.1:8000** dans le navigateur.
5. Ne fermez pas le terminal tant que vous utilisez le site.

---

## En résumé

- **Connexion refusée** = le serveur n’est pas démarré ou la fenêtre/le terminal a été fermé.
- Avec **`demarrer-serveur.bat`** : gardez la fenêtre ouverte et utilisez **http://127.0.0.1:8000**.
- Avec **`symfony serve`** : utilisez **exactement l’URL affichée dans le terminal** et gardez le terminal ouvert.
