# Application de Gestion du Parc Informatique du Programme GENIE

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-10.10-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-00758F?logo=mysql)

## 📋 Table des matières

- [Contexte et Description](#contexte-et-description)
- [Problématique](#problématique)
- [Objectifs](#objectifs)
- [Fonctionnalités Principales](#fonctionnalités-principales)
- [Technologies Utilisées](#technologies-utilisées)
- [Architecture du Système](#architecture-du-système)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Configuration](#configuration)
- [Exécution du Projet](#exécution-du-projet)
- [Utilisation et Guide Utilisateur](#utilisation-et-guide-utilisateur)
- [Structure de la Base de Données](#structure-de-la-base-de-données)
- [Architecture des Fichiers](#architecture-des-fichiers)
- [Améliorations Futures](#améliorations-futures)
- [Auteurs](#auteurs)

---

## 🎯 Contexte et Description

Ce projet est une **application web de gestion du parc informatique** destinée aux établissements scolaires du programme GENIE, basée au **Laboratoire Provincial d'Innovation et de Production de Ressources Numériques** de la Direction Provinciale de l'Éducation (DPEEP) de Safi.

### Contexte d'Entreprise

L'application a été développée dans le cadre d'un stage d'initiation en informatique décisionnelle et science des données (2023-2024). Elle répond aux besoins de gestion centralisée des ressources informatiques au niveau provincial :

- **Suivre et gérer les équipements informatiques** des établissements scolaires
- **Maintenir un inventaire** des connexions Internet
- **Assurer la traçabilité** des ressources matérielles
- **Faciliter la prise de décision** par des statistiques en temps réel

---

## ⚠️ Problématique

Avant ce projet, le Laboratoire Provincial rencontrait plusieurs défis :

1. **Absence de système centralisé** pour gérer le parc informatique des établissements
2. **Suivi manuel des ressources** → travail fastidieux et sujet à des erreurs
3. **Manque de traçabilité** des connexions Internet
4. **Difficulté à générer des rapports** sur l'état des équipements
5. **Absence de visibilité** sur la répartition des ressources par établissement

---

## 🎓 Objectifs

Le projet vise à :

✅ **Gérer facilement les ressources matérielles** avec des fonctions de recherche, modification et suppression  
✅ **Centraliser les données** dans une base de données robuste MySQL  
✅ **Suivre l'état et la disponibilité** des équipements informatiques  
✅ **Tracer les connexions Internet** (types et opérateurs)  
✅ **Générer des statistiques et des graphiques** pour une meilleure prise de décision  
✅ **Distinguer les rôles** (Administrateurs / Utilisateurs normaux)  

---

## 🚀 Fonctionnalités Principales

### 👤 Authentification et Gestion des Utilisateurs
- **Connexion/Inscription** sécurisée avec email et mot de passe
- **Deux rôles** : Administrateurs et Utilisateurs ordinaires
- **Gestion des utilisateurs** (admin uniquement)
- **Authentification Laravel** avec Sanctum

### 🏫 Gestion des Établissements
- **Liste des établissements** avec filtres et recherche
- **Ajouter/Modifier/Supprimer** des établissements (admin)
- **Import/Export** en fichier Excel
- **Visualisation** des ressources par établissement
- **Statistiques** : nombre d'élèves, classes, cycles, types

### 💻 Gestion des Matériels Informatiques
- **Inventaire complet** des équipements (VMM, SMM, routeurs, etc.)
- **Suivi du type** (Valise multimédia, Salle multimédia, etc.)
- **État des matériels** (Fonctionnel, En panne, etc.)
- **Date de réception** et description
- **Import/Export** depuis/vers Excel
- **Édition et suppression** (admin)

### 🌐 Gestion des Connexions Internet
- **Liste des connexions** Internet par établissement
- **Types de connexion** : ADSL, Fibre optique, 4G, Satellite
- **Opérateurs** : Orange, Maroc Telecom, Inwi, etc.
- **État** du service
- **Import/Export** Excel
- **Édition et suppression** (admin)

### 📊 Tableau de Bord (Dashboard)
- **Bienvenue personnalisée** pour chaque utilisateur
- **Cartes statistiques** :
  - Nombre total d'établissements
  - Nombre d'utilisateurs
  - Nombre de ressources VMM (Valise Multimédia)
  - Nombre de ressources SMM (Salle Multimédia)
- **Liste interactive** des établissements avec compteurs
- **Graphique circulaire dynamique** : répartition des ressources
- **Visualisation claire** de l'état du système

### 📈 Rapports et Statistiques
- **Export des données** en Excel (tous les utilisateurs)
- **Graphiques dynamiques** avec Chart.js
- **Statistiques par établissement**
- **Répartition des ressources** visualisée

---

## 🛠️ Technologies Utilisées

### Backend
- **Framework** : Laravel 10.10
- **Langage** : PHP 8.1+
- **ORM** : Eloquent
- **Authentification** : Laravel Sanctum
- **Export/Import** : Maatwebsite Excel 3.1

### Frontend
- **HTML5** : Structure
- **CSS3** : Styling
- **JavaScript** : Interactivité
- **Bootstrap 5** : Framework CSS réactif
- **Chart.js** : Graphiques dynamiques

### Base de Données
- **SGBD** : MySQL 8.0
- **Gestion** : HeidiSQL
- **Migrations** : Laravel Migrations

### Outils de Développement
- **Serveur local** : XAMPP (Apache, MySQL, PHP)
- **Éditeur** : Visual Studio Code
- **Terminal** : Cmder (Windows) / Bash (Linux)
- **Modélisation** : Merise (MCD/MLD)
- **Versioning** : Git

### Dépendances Principales
```
laravel/framework: ^10.10
laravel/sanctum: ^3.2
maatwebsite/excel: ^3.1
nesbot/carbon: ^2.71
phpoffice/phpspreadsheet: *
guzzlehttp/guzzle: ^7.2
```

---

## 🏛️ Architecture du Système

### Pattern Architectural : MVC (Modèle-Vue-Contrôleur)

```
┌─────────────────────────────────────────────────────────────────┐
│                     UTILISATEUR (Interface)                     │
└────────────┬────────────────────────────────────────┬───────────┘
             │                                        │
        ┌────▼────────────────────────────────────────▼────┐
        │              COUCHE PRÉSENTATION (Blade)         │
        │     Vue (HTML/CSS/JavaScript/Bootstrap)          │
        └────┬─────────────────────────────────────────────┘
             │ Requêtes HTTP
        ┌────▼──────────────────────────────────────────┐
        │         COUCHE MÉTIER (Controllers)           │
        │  • DashboardController                        │
        │  • EtablissementController                    │
        │  • MaterielController                         │
        │  • InternetController                         │
        │  • UsersController                            │
        └────┬───────────────────────────────────────┬──┘
             │                                       │
        ┌────▼─────────────────────────────────────▼─┐
        │      COUCHE DONNÉES (Models Eloquent)      │
        │  • Etablissement                           │
        │  • Materiel                                │
        │  • Internet                                │
        │  • User                                    │
        └────┬────────────────────────────────────┬──┘
             │                                    │
        ┌────▼────────────────────────────────────▼─┐
        │    Base de Données MySQL (Tables)         │
        │  • etablissements                        │
        │  • materiels                             │
        │  • internets                             │
        │  • users                                 │
        └──────────────────────────────────────────┘
```

### Flux de Requête

1. **Utilisateur** interagit avec l'interface web (Blade/Bootstrap)
2. **Routeur Laravel** (routes/web.php) dirige vers le contrôleur approprié
3. **Middleware** vérifie l'authentification et l'autorisation (is_admin)
4. **Contrôleur** traite la requête, appelle les modèles
5. **Modèle Eloquent** interagit avec la base de données MySQL
6. **Vue Blade** reçoit les données et affiche le résultat

### Sécurité et Autorisations

- ✅ Authentification obligatoire pour accéder à l'application
- ✅ Middleware `is_admin` pour les opérations sensibles (CRUD)
- ✅ Validation des données à la réception
- ✅ Protection CSRF intégrée (Laravel)

---

## 📦 Prérequis

### Système
- **OS** : Windows, Linux ou macOS
- **RAM** : 4 GB minimum (8 GB recommandé)
- **Espace disque** : 500 MB

### Logiciels Obligatoires
- **PHP** : 8.1 ou supérieur
- **MySQL** : 5.7 ou supérieur (8.0 recommandé)
- **Composer** : Dernier version
- **Node.js** : 14+ (optionnel, pour npm)
- **Git** : Pour le contrôle de version

### Installation Rapide (Windows avec XAMPP)
```bash
# 1. Télécharger XAMPP depuis https://www.apachefriends.org
# 2. Installer et lancer XAMPP
# 3. Activer Apache et MySQL depuis le panneau de contrôle
```

---

## 🔧 Installation

### Étape 1 : Cloner le Projet

```bash
# Cloner le dépôt
git clone https://github.com/votre-utilisateur/genie-parc-informatique.git
cd genie-parc-informatique
```

### Étape 2 : Installer les Dépendances PHP

```bash
# Installer les dépendances Composer
composer install

# Si vous n'avez pas Composer, le télécharger depuis:
# https://getcomposer.org/download/
```

### Étape 3 : Installer les Dépendances JavaScript (Optionnel)

```bash
# Pour les assets front-end
npm install
npm run build
```

### Étape 4 : Créer le Fichier `.env`

```bash
# Copier le fichier .env.example
cp .env.example .env

# Générer la clé de l'application
php artisan key:generate
```

### Étape 5 : Créer la Base de Données

```bash
# Ouvrir MySQL (via XAMPP Control Panel)
# Ouvrir phpMyAdmin : http://localhost/phpmyadmin

# Créer une nouvelle base de données :
# Nom : myprojet
# Collation : utf8mb4_unicode_ci

# OU via ligne de commande MySQL:
mysql -u root -p
CREATE DATABASE myprojet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Étape 6 : Configurer la Connexion à la Base de Données

Éditer le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myprojet
DB_USERNAME=root
DB_PASSWORD=
```

### Étape 7 : Exécuter les Migrations

```bash
# Créer les tables dans la base de données
php artisan migrate

# Si vous voulez aussi insérer des données de test :
php artisan migrate --seed
```

### Étape 8 : Générer la Clé de Liaison (Optionnel)

```bash
php artisan storage:link
```

---

## ⚙️ Configuration

### Variables d'Environnement (.env)

Les paramètres essentiels :

```env
APP_NAME="Gestion Parc Informatique GENIE"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myprojet
DB_USERNAME=root
DB_PASSWORD=

# Session
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Cache
CACHE_DRIVER=file

# Mail (si besoin)
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
```

### Créer un Utilisateur Admin (Optionnel)

```bash
# Via Tinker (shell interactive Laravel)
php artisan tinker
```

```php
// Dans Tinker:
$user = new App\Models\User();
$user->name = "Admin User";
$user->email = "admin@example.com";
$user->password = Hash::make("password");
$user->role = "admin";
$user->save();
exit;
```

---

## 🚀 Exécution du Projet

### Démarrer le Serveur Local

```bash
# Lancer le serveur Laravel (sur le port 8000)
php artisan serve

# OU sur un port spécifique
php artisan serve --port=8001

# Accéder à l'application
# Ouvrir le navigateur : http://localhost:8000
```

### Démarrer XAMPP (Alternative)

```bash
# Windows
# 1. Ouvrir XAMPP Control Panel
# 2. Cliquer "Start" sur Apache et MySQL
# 3. Placer le projet dans C:/xampp/htdocs/genie-parc-informatique
# 4. Accéder via http://localhost/genie-parc-informatique/public
```

### Démarrer en Mode Production

```bash
# Compiler les assets
npm run build

# Optimiser le chargement
php artisan optimize

# Mettre APP_DEBUG=false dans .env
```

---

## 💡 Utilisation et Guide Utilisateur

### 1️⃣ Connexion à l'Application

1. Accéder à : `http://localhost:8000`
2. Entrer les identifiants de connexion
3. Cliquer sur **"Se connecter"**

**Compte de Test :**
- Email : `admin@example.com`
- Mot de passe : `password`

### 2️⃣ Tableau de Bord (Dashboard)

Après connexion, vous verrez :
- **Message de bienvenue** personnalisé
- **Cartes statistiques** : Établissements, Utilisateurs, VMM, SMM
- **Liste des établissements** avec compteurs
- **Graphique circulaire** de répartition des ressources

### 3️⃣ Gestion des Établissements

#### 📖 Consulter la Liste
- Menu latéral → **Établissements**
- Filtrer par nom ou GRESA
- Voir les détails (nombre d'élèves, classes, etc.)

#### ➕ Ajouter un Établissement (Admin)
- Cliquer **"Ajouter Établissement"**
- Remplir les champs requis
- Cliquer **"Ajouter"**

#### 📥 Importer depuis Excel (Admin)
- Cliquer **"Import les données"**
- Sélectionner le fichier Excel
- Vérifier les colonnes : gresa, nom, commune, cycle, type, etc.

#### 📤 Exporter en Excel
- Cliquer **"Export les données"**
- Le fichier se télécharge automatiquement

#### ✏️ Modifier (Admin)
- Cliquer l'icône **crayon** en face de l'établissement
- Modifier les informations
- Cliquer **"Mettre à jour"**

#### 🗑️ Supprimer (Admin)
- Cliquer l'icône **corbeille** rouge
- Confirmer la suppression

### 4️⃣ Gestion des Matériels Informatiques

Même processus que les établissements :
- **Voir la liste** des matériels
- **Ajouter** (Admin) : Type, Description, État, Établissement
- **Importer/Exporter** en Excel
- **Modifier** les informations
- **Supprimer** les enregistrements

**Types de matériels :**
- VMM (Valise Multimédia)
- SMM (Salle Multimédia)
- Routeurs WiFi
- PC Portables, Bureautiques, etc.

### 5️⃣ Gestion des Connexions Internet

- **Consulter** la liste des connexions par établissement
- **Ajouter** (Admin) : Type, Opérateur, État
- **Types** : ADSL, Fibre optique, 4G, Satellite
- **Opérateurs** : Orange, Maroc Telecom, Inwi, Maroc Telecom
- **Importer/Exporter** en Excel

### 6️⃣ Gestion des Utilisateurs (Admin)

- Menu → **Utilisateurs**
- Voir la liste : nom, email, rôle, date création
- **Modifier** les rôles (Admin/Utilisateur)
- **Supprimer** des utilisateurs

### 7️⃣ Aperçu d'un Établissement

Cliquer sur un établissement pour voir :
- **Informations** détaillées
- **Matériels** associés (liste complète)
- **Connexions Internet** disponibles
- **Message d'alerte** si pas d'Internet

---

## 📊 Structure de la Base de Données

### Schéma E-R (Entité-Relation)

```
┌──────────────────┐          ┌──────────────────┐
│    Users         │          │  Etablissements  │
├──────────────────┤          ├──────────────────┤
│ id (PK)          │◄─────────│ id (PK)          │
│ name             │ 1:N      │ nom              │
│ email            │          │ commune          │
│ password         │          │ milieu           │
│ role             │          │ cycle            │
│ created_at       │          │ type             │
└──────────────────┘          │ nb_eleves        │
         ▲                    │ nb_classes       │
         │                    └────────┬─────────┘
         │                            │ 1:N
         │                    ┌───────▼──────────┐
         │                    │  Materiels       │
         │                    ├──────────────────┤
         │                    │ id (PK)          │
         │                    │ type             │
         │                    │ description      │
         │                    │ etat             │
         │                    │ date_reception   │
         │                    │ etablissement_id │
         │                    └──────────────────┘
         │
         └────────────────────┐
                              │ 1:N
                    ┌─────────▼──────────┐
                    │  Internets         │
                    ├──────────────────┤
                    │ id (PK)          │
                    │ type             │
                    │ operateur        │
                    │ etat             │
                    │ etablissement_id  │
                    └──────────────────┘
```

### Tables Principales

#### 1. `users`
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### 2. `etablissements`
```sql
CREATE TABLE etablissements (
    id VARCHAR(15) PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    commune VARCHAR(50) NOT NULL,
    milieu VARCHAR(20),
    cycle VARCHAR(20),
    type VARCHAR(30),
    ref_type VARCHAR(15),
    nb_eleves INT,
    nb_classes INT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### 3. `materiels`
```sql
CREATE TABLE materiels (
    id INT PRIMARY KEY,
    type VARCHAR(30) NOT NULL,
    description TEXT,
    etat VARCHAR(30),
    date_reception DATE,
    etablissement_id VARCHAR(15) NOT NULL,
    FOREIGN KEY (etablissement_id) REFERENCES etablissements(id),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### 4. `internets`
```sql
CREATE TABLE internets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(30) NOT NULL,
    operateur VARCHAR(30),
    etat VARCHAR(30),
    etablissement_id VARCHAR(15) NOT NULL,
    FOREIGN KEY (etablissement_id) REFERENCES etablissements(id),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## 📁 Architecture des Fichiers

```
genie-parc-informatique/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── EtablissementController.php
│   │   │   ├── MaterielController.php
│   │   │   ├── InternetController.php
│   │   │   ├── UsersController.php
│   │   │   └── Auth/
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   └── IsAdmin.php
│   │   └── Kernel.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Etablissement.php
│   │   ├── Materiel.php
│   │   └── Internet.php
│   │
│   ├── Exports/
│   │   ├── EtablissementsExport.php
│   │   ├── MaterielsExport.php
│   │   └── InternetsExport.php
│   │
│   └── Imports/
│       ├── EtablissementsImport.php
│       ├── MaterielsImport.php
│       └── InternetsImport.php
│
├── database/
│   ├── migrations/
│   │   ├── 2023_06_25_232933_create_etablissements_table.php
│   │   ├── 2023_07_10_214235_create_materiels_table.php
│   │   ├── 2023_07_10_214249_create_internets_table.php
│   │   └── 2023_07_12_173018_create_users_table.php
│   └── seeders/
│
├── routes/
│   ├── web.php           # Routes principale
│   └── auth.php
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── etablissements/
│   │   ├── materiels/
│   │   ├── internets/
│   │   └── users/
│   ├── css/
│   └── js/
│
├── public/
│   ├── index.php
│   ├── assets/
│   └── storage/
│
├── config/
│   ├── app.php
│   ├── database.php
│   └── excel.php
│
├── .env                  # Variables d'environnement
├── .env.example
├── composer.json
├── package.json
├── artisan              # CLI Laravel
├── README.md            # Ce fichier
└── vite.config.js
```

---

## 🔮 Améliorations Futures

### Court Terme (Prochaines versions)
- 🔐 **Authentification 2FA** (Authentification à deux facteurs)
- 📱 **Responsive Design** amélioré pour mobile
- 🔔 **Notifications** en temps réel pour les alertes
- 📧 **Emails** automatiques pour les changements critiques
- 🔍 **Recherche avancée** avec filtres multiples

### Moyen Terme
- 📈 **Dashboards personnalisables** par rôle
- 📊 **Rapports PDF** générables
- 🗂️ **Gestion des projets** liés aux établissements
- 👥 **Gestion des équipes** et délégation de responsabilités
- 🔄 **Historique des modifications** (Audit log)

### Long Terme
- 📱 **Application Mobile** (iOS/Android)
- ☁️ **Intégration Cloud** pour la synchronisation
- 🤖 **IA pour la prédiction** des besoins en équipements
- 🔗 **Intégration avec systèmes éducatifs** existants
- 📡 **API REST publique** pour tierces applications

---

## 🛠️ Dépannage Courant

### Erreur : "Base de données introuvable"
```bash
# Vérifier la connexion MySQL
# Vérifier les paramètres .env (DB_HOST, DB_PORT, DB_DATABASE)
php artisan migrate
```

### Erreur : "No migrations have been run"
```bash
php artisan migrate
php artisan migrate:status  # Pour vérifier l'état
```

### Erreur : "Class not found"
```bash
# Réinstaller les autoloaders
composer dump-autoload
```

### Port 8000 déjà utilisé
```bash
# Utiliser un port différent
php artisan serve --port=8001
```

### Permission refusée sur storage/
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache

# Windows : Donner les droits via les propriétés
```

---

## 📚 Documentation Supplémentaire

- **Laravel Documentation** : https://laravel.com/docs
- **Bootstrap 5** : https://getbootstrap.com/docs
- **Chart.js** : https://www.chartjs.org/docs
- **Maatwebsite Excel** : https://docs.laravel-excel.com
- **Eloquent ORM** : https://laravel.com/docs/eloquent

---

## 📄 Licence

Ce projet est sous licence **MIT**. Voir le fichier LICENSE pour plus de détails.

---

## 👨‍💼 Auteurs

### Réalisé par
- **Boudans Salah Eddine** - Étudiant en Informatique Décisionnelle et Science des Données

### Encadrant
- **El Garrai Abdessamad** - Responsable du Laboratoire Provincial d'Innovation et de Production de Ressources Numériques

### Organisation
- **Laboratoire Provincial d'Innovation et de Production de Ressources Numériques**
- **Direction Provinciale de l'Éducation (DPEEP) de Safi**
- **École Supérieure de Technologie - Essaouira**

### Année Académique
2023-2024

---

## 📧 Contact et Support

Pour toute question ou suggestion concernant ce projet :

- **Email** : boudans.salah@example.com
- **GitHub** : [Votre profil GitHub]
- **Issues** : Ouvrir une issue sur le dépôt

---

## 🙏 Remerciements

Un sincère remerciement à :
- **El Garrai Abdessamad** pour l'encadrement et le soutien
- **El Hattab Mohammed** pour l'accueil au sein du laboratoire
- **L'équipe du Laboratoire Provincial** pour leur collaboration
- **La famille et amis** pour le soutien moral

---

**Dernière mise à jour** : Juin 2026  
**Version** : 1.0.0  
**Statut** : Production

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
