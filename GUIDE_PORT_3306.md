# Guide du Port 3306 - XAMPP MySQL

## Qu'est-ce que le port 3306 ?

Le **port 3306** est le **port par défaut** utilisé par MySQL/MariaDB pour les connexions. C'est le port sur lequel le serveur MySQL écoute les connexions entrantes.

## Port par défaut de XAMPP

Dans XAMPP, MySQL utilise généralement le port **3306** par défaut. Cependant, il peut être différent selon votre configuration.

## Comment vérifier votre port MySQL dans XAMPP

### Méthode 1 : Via le panneau de contrôle XAMPP

1. Ouvrez le **Panneau de contrôle XAMPP**
2. Regardez la colonne **Port** à côté de MySQL
3. Le numéro affiché est votre port MySQL (généralement **3306**)

### Méthode 2 : Via phpMyAdmin

1. Ouvrez **phpMyAdmin** : `http://localhost/phpmyadmin`
2. En bas de la page, vous verrez :
   - **Server:** localhost
   - **Server version:** X.X.X
   - **Protocol version:** 10
   - **Port:** **3306** (ou votre port)

### Méthode 3 : Via la ligne de commande

```bash
# Windows PowerShell
netstat -an | findstr :3306

# Si vous voyez une ligne avec LISTENING sur 3306, c'est votre port
```

### Méthode 4 : Vérifier dans le fichier de configuration

1. Allez dans le dossier XAMPP (généralement `C:\xampp\`)
2. Ouvrez `mysql\bin\my.ini` ou `mysql\bin\my.cnf`
3. Cherchez la ligne `port = 3306`

## Configuration dans votre projet Symfony

### Format de DATABASE_URL

```env
DATABASE_URL="mysql://[utilisateur]:[mot_de_passe]@[host]:[port]/[nom_base]?serverVersion=[version]&charset=utf8mb4"
```

### Exemples selon différents ports

#### Port 3306 (par défaut XAMPP)

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

#### Port 3307 (si 3306 est déjà utilisé)

```env
DATABASE_URL="mysql://root:@127.0.0.1:3307/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

#### Port 3308

```env
DATABASE_URL="mysql://root:@127.0.0.1:3308/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

## Que faire si le port 3306 est déjà utilisé ?

Si le port 3306 est déjà utilisé par un autre service, vous avez deux options :

### Option 1 : Changer le port MySQL dans XAMPP

1. Arrêtez MySQL dans XAMPP
2. Ouvrez `C:\xampp\mysql\bin\my.ini`
3. Cherchez `port = 3306` et changez-le (ex: `port = 3307`)
4. Redémarrez MySQL dans XAMPP
5. Mettez à jour votre `.env.local` avec le nouveau port

### Option 2 : Arrêter le service qui utilise le port 3306

```bash
# Trouver quel processus utilise le port 3306
netstat -ano | findstr :3306

# Arrêter le processus (remplacez PID par le numéro trouvé)
taskkill /PID [PID] /F
```

## Configuration recommandée pour votre projet

Pour votre projet, configurez dans `.env.local` :

### Si votre port MySQL est 3306 (standard XAMPP)

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

### Si vous avez un mot de passe root

```env
DATABASE_URL="mysql://root:votre_mot_de_passe@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

### Si votre port est différent (ex: 3307)

```env
DATABASE_URL="mysql://root:@127.0.0.1:3307/pi_projet?serverVersion=8.0.32&charset=utf8mb4"
```

## Vérifier que la connexion fonctionne

Après avoir configuré le port, testez la connexion :

```bash
# Tester la connexion
php bin/console doctrine:database:create --if-not-exists

# Si ça fonctionne, vous verrez :
# Created database `pi_projet` for connection named default
```

## Dépannage

### Erreur : "Connection refused on port 3306"

**Causes possibles :**
1. MySQL n'est pas démarré dans XAMPP
2. Le port est incorrect dans `.env.local`
3. Le port est utilisé par un autre service

**Solutions :**
1. Vérifiez que MySQL est démarré dans XAMPP
2. Vérifiez le port dans le panneau de contrôle XAMPP
3. Mettez à jour `.env.local` avec le bon port

### Erreur : "Access denied"

**Cause :** Mauvais utilisateur ou mot de passe

**Solution :** Vérifiez les identifiants dans `.env.local`

## Résumé

- **Port par défaut XAMPP MySQL :** 3306
- **Format dans .env.local :** `mysql://root:@127.0.0.1:3306/pi_projet?serverVersion=8.0.32&charset=utf8mb4`
- **Comment vérifier :** Panneau de contrôle XAMPP ou phpMyAdmin
- **Si différent :** Changez le numéro après `:` dans DATABASE_URL
