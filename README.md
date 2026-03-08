# Guide d'Installation et de Demarrage

Ce guide vous permettra d'installer et de demarrer l'application PHP MVC avec MongoDB sur votre machine.

## 1. Pre-requis
Avant de commencer, voici la liste des elements que vous devez avoir installes sur votre machine :
* PHP (version 7.4 ou plus recente)
* L'extension locale "mongodb" pour PHP (a activer dans config/php.ini via `extension=mongodb`)
* Composer (le gestionnaire de dependances standard de l'ecosysteme PHP)
* Un serveur MongoDB local (depuis le site officiel MongoDB, version Community Server) ou une base distante telle que MongoDB Atlas.

## 2. Recuperer l'application
Assurez-vous de posseder l'integralite du projet, par exemple en clonant un depot ou en telechargeant une archive, puis extrayez-la de maniere a rendre les sources disponibles en parcours local. Le choix du repertoire importe peu si vous utilisez le serveur PHP integre (cf. Partie 5).

## 3. Installer les dependances (Packages)
Les dependances tierces utiles pour le deroulement du projet ne sont generalement pas incluses dans les fichiers de base, afin de limiter la taille des transferts. Vous devez ouvrir votre terminal ou invite de commande, vous diriger dans le dossier du projet, et lancer la commande d'installation :
```bash
composer install
```
Cela telechargera principalement le script officiel MongoDB (`mongodb/mongodb`) ainsi que `vlucas/phpdotenv`.

## 4. Configuration
1. Localisez le fichier de configuration de l'environnement `.env`
2. Editez ce fichier pour le configurer. Voici l'interieur attendu :
```env
APP_NAME=VotreApp
APP_ENV=development
APP_DEBUG=true

MONGODB_URI=votre_chaine_de_connexion_mongodb
MONGODB_DATABASE=nom_de_la_bdd
```
Renseignez votre `MONGODB_URI` avec la chaine de connexion correspondant a votre serveur de base de donnees (qu'il soit local ou distant). Identifiez egalement le nom precis de votre base de donnees au champ `MONGODB_DATABASE`.

## 5. Demarrage
Pour lancer rapidement l'application sans utiliser des plateformes d'hebergement complexes (Apache / nginx avec vhosts), servez-vous du serveur natif inclus dans l'environnement cli PHP.

Ouvrez un terminal, placez-vous a l'interieur du dossier principal du projet, et ordonnez a PHP de router les requetes sur le dossier statique `/public` :
```bash
php -S localhost:8000 -t public
```

Rendez-vous sur n'importe quel navigateur internet adresse aux coordonnees `http://localhost:8000`. L'application affiche alors la page d'accueil (habituellement, la methode index du controleur principal).

En cas de bogue, le fichier PHP de demarrage intercepte les exceptions pour les afficher explicitement lors du developpement (defini grace a `APP_DEBUG=true`). Dans le cas contraire, une page d'erreur generale sera emise pour proteger les details techniques.
