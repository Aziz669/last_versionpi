# Résoudre "127.0.0.1 a refusé la connexion"

## 1. Vérifier que le serveur est bien lancé

- Double-cliquez sur **`demarrer-serveur.bat`** (dans le dossier du projet).
- Une **fenêtre noire** doit rester ouverte avec du texte du type :  
  `PHP 8.1.x Development Server (http://127.0.0.1:8000) started`
- **Ne fermez pas cette fenêtre.** Si vous la fermez, le serveur s’arrête et vous aurez « connexion refusée ».

## 2. Tester avec une page simple

Dans le navigateur, ouvrez :

**http://127.0.0.1:8000/test.php**

- Si cette page s’affiche (« Serveur OK »), le serveur fonctionne. Le souci peut venir de la page d’accueil Symfony.
- Si cette page ne s’affiche pas, le serveur ne tourne pas ou le port est bloqué → passez à l’étape 3.

## 3. Essayer le port 8080

Double-cliquez sur **`demarrer-serveur-port-8080.bat`**, puis ouvrez :

**http://127.0.0.1:8080**

(Souvent utile si un pare-feu ou un autre logiciel bloque le port 8000.)

## 4. Lancer à la main dans le terminal

1. Ouvrez **PowerShell** ou **Invite de commandes**.
2. Tapez :
   ```bat
   cd c:\Users\kthir\Desktop\pi_projet
   php -S 127.0.0.1:8000 -t public
   ```
3. Vous devez voir : `Development Server ... started`
4. Ouvrez **http://127.0.0.1:8000** dans le navigateur.
5. Ne fermez pas la fenêtre du terminal.

Si la commande `php` n’est pas reconnue, PHP n’est pas dans le PATH. Utilisez le chemin complet, par exemple :

```bat
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
```

(Adaptez `C:\xampp` si votre XAMPP est ailleurs, par ex. `C:\xampp1`.)

## 5. Pare-feu Windows

- La première fois que le serveur démarre, Windows peut afficher une alerte « Pare-feu Windows ».
- Choisir **Autoriser l’accès** pour PHP (ou pour le serveur sur le port 8000/8080).

## 6. Résumé

| Problème | Action |
|----------|--------|
| Fenêtre du .bat se ferme toute seule | Lancer dans un terminal (étape 4) pour voir l’erreur affichée. |
| « php n’est pas reconnu » | Utiliser le chemin complet vers `php.exe` (XAMPP) ou ajouter PHP au PATH. |
| Rien ne s’ouvre sur 8000 | Tester **http://127.0.0.1:8000/test.php** puis **demarrer-serveur-port-8080.bat** et **http://127.0.0.1:8080**. |
| Toujours refusé | Vérifier pare-feu (étape 5) et qu’aucun autre programme n’utilise le port 8000 (ou 8080). |
