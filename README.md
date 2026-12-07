# Drive - Application Web de Stockage de Fichiers (Branche `no_sql`)

> **Statut du projet :** En cours de développement — Branche `no_sql`  
> Projet réalisé dans le cadre de ma formation de **Développeur Web & Web Mobile** (ADRAR Pôle Numérique) afin de valider et mettre en pratique mes compétences.

---

## Présentation du Projet

L'objectif de ce projet est de concevoir une application web responsive de stockage et d'organisation de fichiers en ligne (type Drive). L'application permet aux utilisateurs d'importer, gérer, consulter et organiser leurs documents et dossiers de manière simple et intuitive.

Cette branche **`no_sql`** expérimente et intègre une source de données **MongoDB** (`lab_files.files`) via une route dédiée **`/nosql`**, en s'appuyant sur l'architecture MVC existante et un rendu côté serveur indépendant de la base SQL.

---

## Fonctionnalités Clés

- **Authentification & Gestion d'accès :** Inscription, connexion sécurisée et gestion du profil utilisateur.
- **Gestion de Fichiers (CRUD) :** Importation (*upload*), consultation, téléchargement (*download*) et suppression de documents (PDF, images, etc.).
- **Affichage NoSQL (`/nosql`) :** Lecture et affichage des documents stockés dans MongoDB (`lab_files.files`) via un rendu serveur MVC dédié, sans dépendance à MySQL (`PDO`) ni endpoint JSON intermédiaire.
- **Organisation en Dossiers :** Création d'une arborescence personnalisée avec dossiers et sous-dossiers.
- **Interface 100% Responsive :** Ergonomie optimisée pour Mobile, Tablette et Desktop.
- **Gestion des Quotas (À venir) :** Suivi de l'espace de stockage utilisé par l'utilisateur.

---

## Stack Technique & Compétences

### Front-End (En cours)
- **HTML5 :** Structuration sémantique des pages.
- **CSS3 :** Design moderne, Flexbox, CSS Grid et Media Queries pour le responsive design.
- **JavaScript :** Dynamisation de l'interface, manipulation du DOM et gestion des interactions utilisateur.

### Back-End & Base de Données (En cours)
- **PHP 8.3 (Architecture MVC) :** Logique serveur, orientation objet, routage, rendu côté serveur et séparation des responsabilités.
- **Composer :** Gestion des dépendances et autoloading PSR-4 avec des namespaces simplifiés.
- **SQL / MySQL :** Conception de la base de données relationnelle pour la gestion des utilisateurs, des métadonnées des fichiers et de l'arborescence des dossiers.
- **NoSQL / MongoDB :** Stockage documentaire (`lab_files.files`) via l'extension PHP `mongodb` et la bibliothèque `mongodb/mongodb` (`MongoDB\Client`, `MongoDB\Collection`).

---

## Architecture & Conception

Afin de garantir une démarche de développement rigoureuse, la phase de conception a débuté par la modélisation des besoins utilisateurs. 

- **Diagramme de cas d'utilisation UML :** Disponible dans le dossier `docs/use_case/` pour illustrer les fonctionnalités et parcours utilisateurs.
- **MCD / MLD :** Modélisation de la base de données disponible dans `docs/mcd_mld/`.

Sur la branche `no_sql`, la route `/nosql` suit le flux MVC suivant :
1. `public/index.php` dirige la route `/nosql` vers `ControllerHomeNoSQL` sans appel à `Utils::connect()`.
2. `Utils::connectNoSQL()` retourne la collection MongoDB ciblée (`lab_files.files` par défaut).
3. `ModelFileNoSQL::findAllNoSQL()` récupère les documents et les formate (`id`, `name`, `url`).
4. `ControllerHomeNoSQL::render()` passe les données à `ViewHomeNoSQL` via `setData()` et appelle `displayAll()`.

---

## Structure du projet

```text
arcance/
├── App/                        # Code source applicatif (MVC)
│   ├── Controller/             # Contrôleurs de l'application (dont ControllerHomeNoSQL)
│   ├── Model/                  # Modèles et gestion des données (dont ModelFileNoSQL)
│   ├── Utils/                  # Classes utilitaires et helpers (Utils::connect / Utils::connectNoSQL)
│   └── View/                   # Composants et vues d'affichage (dont ViewHomeNoSQL)
├── database/                   # Scripts et dumps de la base de données
│   └── db.sql
├── docs/                       # Documentation et schémas de conception
│   ├── mcd_mld/                # Modèles conceptuels et logiques des données
│   └── use_case/               # Diagrammes de cas d'utilisation
├── public/                     # Racine web publique
│   ├── assets/                 # Ressources statiques
│   │   ├── img/                # Images
│   │   ├── scripts/            # Fichiers JavaScript
│   │   └── styles/             # Feuilles de style CSS
│   └── index.php               # Point d'entrée unique et routage de l'application
├── vendor/                     # Dépendances gérées par Composer (ignoré par Git)
├── .gitignore                  # Fichiers et dossiers ignorés par Git
├── .htaccess                   # Configuration de la réécriture d'URL Apache
├── composer.json               # Configuration Composer et autoloading PSR-4
├── env.php                     # Variables d'environnement (ignoré par Git)
└── README.md                   # Documentation du projet


Installation & Lancement en local
Prérequis
PHP >= 8.3 avec l'extension mongodb (ext-mongodb) activée dans php.ini.

Composer installé sur la machine.

MongoDB Community Server installé et démarré en local (mongodb://127.0.0.1:27017).

Étapes d'installation
Cloner le dépôt et basculer sur la branche no_sql :

Bash
git clone <URL_DE_TON_DEPOT>
cd arcance
git checkout no_sql
Installer les dépendances Composer (dont mongodb/mongodb) :

Bash
composer install
(Si mongodb/mongodb n'est pas encore installé : composer require mongodb/mongodb.)

Vérifier l'activation de l'extension PHP mongodb :

Bash
php -m | grep mongodb
Si mongodb n'apparaît pas, ajouter extension=mongodb dans le fichier php.ini correspondant, puis redémarrer le terminal ou le serveur.

Démarrer MongoDB et préparer la base lab_files / collection files :

Vérifier que MongoDB est actif sur mongodb://127.0.0.1:27017.

Créer la base lab_files et insérer des documents dans la collection files (via mongosh ou MongoDB Compass) :

JavaScript
use lab_files

db.files.insertMany([
  { name: "Document_1.pdf", url: "./assets/files/doc1.pdf" },
  { name: "Document_2.pdf", url: "./assets/files/doc2.pdf" }
])
Démarrer le serveur local PHP :

Bash
php -S 127.0.0.1:8000 -t public
Accéder à la page NoSQL :
Ouvrir le navigateur sur http://127.0.0.1:8000/nosql.
