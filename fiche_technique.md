# Fiche Technique : Application PHP avec MongoDB

## Presentation du projet
Application web demontrant l'integration d'une base de donnees NoSQL (MongoDB) avec le langage PHP pur. Le projet gere principalement une entite liee au domaine scolaire, tel que les Etudiants.

## Stack Technologique
* Langage : PHP (version minimum 7.4)
* Base de donnees : MongoDB
* Gestionnaire de dependances : Composer
* Bibliotheques tierces :
  * `mongodb/mongodb` (^1.17) : Driver officiel MongoDB pour interagir avec la base de donnees via PHP.
  * `vlucas/phpdotenv` (^5.5) : Gestion des variables d'environnement.

## Architecture
Le projet suit le motif de conception MVC (Modele-Vue-Controleur) sans l'utilisation d'un framework standard, afin de comprendre les mecanismes de base.
* Modeles : Encapsulent la logique d'acces aux donnees specifique a MongoDB.
* Vues : Fichiers PHP et HTML pour l'interface utilisateur.
* Controleurs : Intermediaires traitant les requetes entrantes (par exemple `EtudiantController`).
* Routeur : Un routeur simple situe dans le controleur frontal (`index.php`).

## Structure des Dossiers
* `/public` : Point d'entree de l'application (`index.php`) et ressources web (fichiers statiques).
* `/src/Models` : Definition des modeles de donnees pour encapsuler les operations MongoDB.
* `/src/Controllers` : Logique applicative liant les modeles et les vues.
* `/src/Database` : Gestionnaire de la connexion a la base de donnees MongoDB.
* `/views` : Templates et pages HTML dynamisees par PHP.
* `/config` : Fichiers de configuration globaux.
* `/vendor` : Dependances techniques telechargees via Composer.

## Fonctionnalites Implementees
* Operations CRUD completes (Creer, Lire, Mettre a jour, Supprimer) sur des collections MongoDB.
* Routage des actions de l'utilisateur.
* Architecture securisee grace a la separation des identifiants dans un fichier d'environnement.
