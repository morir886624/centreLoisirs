Title: L'environnement de travail
Author: Abdul Moeid MORIR
Date de création : 23/09/2025

------  


**Sommaire :**  
------  
> [TOC]  

<div style="page-break-after:always"></div>



## Objectif :

Dans ce rendu, je vais présenter comment mettre en place un environnement de travail complet pour un projet en HTML, CSS, JS, SQL, et PHP.  
L’objectif est que n’importe quel développeur puisse suivre ce document et réussir à reconstruire un environnement de travail sans difficulté.


<div style="page-break-after:always"></div>

## 1. Mise en place de l’environnement

Voici les logiciels que j’utilise et leurs versions :  

- Pack Office
- Typora 
- Teams
- Firefox, Chrome, Brave
- Figma  
- Apache : Apache/2.4.58 (Ubuntu)
- PHP  8.3.6  
- MariaDB Ver 15.1 Distrib 10.11.13-MariaDB
- Visual Studio Code 1.104.1
- Git version 2.43.0 
- FileZilla 3.69.3 (client SFTP)  


### 1.1. Choix de l’outil

J’ai choisi **WSL** (Windows Subsystem for Linux).  
J’ai installé **Ubuntu 24.04** sous WSL à l’aide de la commande suivante :

Procédure d’installation wsl sur Windows :

```powershell
    wsl --list ou wsl -l                        affiche la liste des distributions
                                                    installées sur la machine
    wsl --list --online                         affiche la liste des distributions disponibles
    wsl --install -d Ubuntu-24.04               crée et lance une machine virtuelle
                                                    avec Ubuntu 24.04 LTS
    wsl --update                                met WSL à jour
    wsl --status                                affiche l'état de WSL
    wsl --version                               affiche la version de WSL

    wsl --user moied

```

![Diagramme de Gantt du projet](./media/istallationUbuntu.png)



### 1.2. Mise à jour de la machine virtuelle

Après ouverture de mon shell Ubuntu, j’ai mis à jour le système :

```bash
sudo apt update
sudo apt upgrade -y
```



## 2. Installation du serveur LAMP

### 2.1. Installation des paquets

J’ai installé Apache, PHP, MariaDB et phpMyAdmin :

```bash
sudo apt install apache2 php-fpm mariadb-server mariadb-client -y
sudo apt install phpmyadmin -y
```
Activation de l'extension et de la configuration Apache pour PHP-fpm, en version 8.3 de PHP
```bash
    sudo a2enmod proxy_fcgi setenvif
    sudo a2enconf php8.3-fpm
    sudo systemctl reload apache2
```

Durant l’installation de phpMyAdmin, j’ai bien sélectionné **Apache2** comme serveur web avec la barre space.


### 2.2. Configuration de MariaDB

J’ai créé un utilisateur administrateur avec les commandes :

```bash
sudo mysql -e "GRANT ALL PRIVILEGES ON *.* TO 'mariadb'@'localhost' IDENTIFIED BY 'mariadb*1' WITH GRANT OPTION;"
sudo mysql -e "FLUSH PRIVILEGES;"
```
puis j'ai créé un nouvel utilisateur pour mon projet avec les commandes :

```bash
sudo mysql -e "GRANT ALL PRIVILEGES ON centre_loisirs.* TO 'projetran'@'localhost' IDENTIFIED BY 'moeid6624';"
sudo mysql -e "FLUSH PRIVILEGES;"

```
---

## 3. Vérification de l’installation

### 3.1. Vérification Apache

Dans un navigateur, j’ai tapé l’adresse IP de ma VM WSL :

```
http://localhost
```

La page par défaut d’Apache s’est affichée.

---

### 3.2. Vérification PhpMyAdmin

Ensuite, j’ai testé :

```
http://localhost/phpmyadmin
```

J’ai pu me connecter avec les deux utilisateurs `mariadb` et `projetran` avec le mot de passe choisi et l’interface de gestion des bases de données était bien accessible.

---



## 4. Droits sur le dossier web

Pour pouvoir modifier les fichiers dans `/var/www/html`, j’ai appliqué :

```bash
sudo chown -R root:adm /var/www/html
sudo chmod 2775 /var/www/html
sudo chmod 664 /var/www/html/*
```

J’ai ensuite ajouté un fichier `index.php` avec le contenu suivant :

```php
<?php
phpinfo();
?>
```

En rechargeant la page `http://localhost/index.php`, j’ai bien obtenu la page d’information PHP.

## 5. Configuration spécifique :

J’ai configuré un hôte virtuel pour mon projet.
Le fichier est situé dans (`/etc/apache2/sites-available/projetran.conf`) et il contient :

```apache
<VirtualHost *:80>
    ServerName projetran
    DocumentRoot /var/www/projetran/public
    <Directory /var/www/projetran/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Puis j'ai aussi configuré le fichier hosts

```bash
C:\Windows\System32\drivers\etc\hosts
172.21.115.64 projetran `Contenu ajouté dans le fichier hosts`
```
et pour activer le site j'ai lancé les commandes suivate :

```bash
sudo a2ensite projetran.conf
sudo systemctl reload apache2
```




## 6. L'architecture des répertoires du projet :

J'utiliserai cette architecture des répertoires pour mon projet.

```bash
monProjet/
├── app/                        # Code applicatif (MVC)
│   ├── Controllers/            # Contrôleurs
│   │   ├── HomeController.php
│   │   └── UserController.php
│   ├── Models/                 # Modèles
│   │   ├── User.php
│   │   └── Product.php
│   ├── Views/                  # Vues
│   │   ├── home/
│   │   │   └── index.php
│   │   └── user/
│   │       └── profile.php
│   └── Core/                   # Classes centrales / framework maison
│       ├── Router.php
│       └── Database.php
│
├── public/                     # Dossier web accessible
│   ├── index.php               # Point d’entrée
│   ├── assets/                 # Fichiers statiques
│   │   ├── css/
│   │   │   
│   │   ├── js/
│   │   │   
│   │   └── images/
│   └── .htaccess               # Réécriture d’URL
│
│
├── config/                     # Fichiers de configuration
│   ├── config.php
│   └── database.php
│
├── docs/                       # Documentation complète
│   ├── projet/                 # Gestion de projet
│   │   
│   ├── technique/              # Guide développeur
│   │   
│   │   
│   └── utilisateur/            # Guide utilisateur      
│       
├── tests/                      # Tests unitaires / fonctionnels
│   └── UserTest.php
└──
```

## 7. Conventions de nommage pour les commits :

Pour garder un historique clair, j’utilise les conventions suivantes :

* `feat:` ajout d’une nouvelle fonctionnalité
* `fix:` correction d’un bug
* `docs:` modification de la documentation
* `style:` changements de style (indentation, espaces, etc.)
* `refactor:` réécriture du code sans nouvelle fonctionnalité
* `test:` ajout ou modification de tests
* `chore:` tâches de maintenance


