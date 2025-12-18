# Gestion des Étudiants - Application Laravel 10

Application web complète de gestion des étudiants développée avec Laravel 10, permettant la gestion CRUD des étudiants avec authentification sécurisée et support multilingue (Français/Anglais).


##  Fonctionnalités

-  **Authentification sécurisée** avec sessions Laravel
-  **CRUD complet** des étudiants (Créer, Lire, Modifier, Supprimer)
-  **Recherche avancée** par nom, prénom, email ou téléphone
-  **Système multilingue** (Français/Anglais) avec persistance par cookies
-  **Interface responsive** adaptée mobile, tablette et desktop
-  **Pagination** automatique des résultats
-  **Validation des données** côté serveur
-  **Messages flash** de succès/erreur
-  **Design moderne** avec dégradés et animations CSS

##  Sécurité

- Protection CSRF sur tous les formulaires
- Mots de passe hashés avec bcrypt
- Requêtes SQL préparées 
- Validation stricte des entrées utilisateur
- Échappement automatique des sorties (Blade)
- Middleware d'authentification

##  Prérequis

Avant d'installer l'application, assurez-vous d'avoir :

- **PHP** 8.1 ou supérieur
- **Composer** (gestionnaire de dépendances PHP)
- **MySQL** 5.7+ ou MariaDB 10.3+
- **Apache** ou **Nginx** (serveur web)
- **Git**

### Vérifier les versions installées
```bash
php -v
composer -V
mysql --version
```

##  Installation

### 1. Cloner le dépôt
```bash
git clone https://github.com/M-Mampionontsoa/gestion_etudiants.git
cd gestion_etudiants
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Configurer l'environnement
```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé de l'application
php artisan key:generate
```

### 4. Configurer la base de données

**Créer la base de données MySQL :**
```bash
mysql -u root -p
```
```sql
CREATE DATABASE gestion_etudiants CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Modifier le fichier `.env` :**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_etudiants
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 5. Exécuter les migrations et seeders
```bash
# Créer les tables
php artisan migrate

# Insérer les données de test
php artisan db:seed
```

### 6. Démarrer le serveur
```bash
php artisan serve
```

L'application sera accessible à l'adresse : **http://localhost:8000**

##  Identifiants par défaut

- **Nom d'utilisateur** : `admin`
- **Mot de passe** : `admin123`

> **Important** : Changez ces identifiants en production !


##  Structure du projet

```
gestion_etudiants/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           # Gestion de l'authentification
│   │   │   ├── StudentController.php        # CRUD des étudiants
│   │   │   └── LanguageController.php       # Changement de langue
│   │   │
│   │   ├── Middleware/
│   │   │   └── SetLocale.php                # Middleware pour la langue
│   │   │
│   │   └── Kernel.php                       # Configuration des middlewares
│   │
│   └── Models/
│       ├── User.php                         # Model utilisateur
│       └── Student.php                      # Model étudiant
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php       # Migration users
│   │   └── 2024_01_01_000002_create_students_table.php    # Migration students
│   │
│   └── seeders/
│       └── DatabaseSeeder.php               # Données de test
│
├── lang/
│   ├── fr/
│   │   └── messages.php                     # Traductions françaises
│   │
│   └── en/
│       └── messages.php                     # Traductions anglaises
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                # Layout principal
│       │
│       ├── auth/
│       │   └── login.blade.php              # Page de connexion
│       │
│       └── students/
│           ├── index.blade.php              # Liste des étudiants
│           ├── create.blade.php             # Formulaire d'ajout
│           └── edit.blade.php               # Formulaire de modification
│
├── routes/
│   └── web.php                              # Routes de l'application
│



##  Structure de la base de données

### Table `users`
| Colonne | Type | Description |
|---------|------|-------------|
| id | BIGINT | Clé primaire |
| username | VARCHAR(50) | Nom d'utilisateur unique |
| email | VARCHAR(100) | Email unique |
| password | VARCHAR(255) | Mot de passe hashé |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

### Table `students`
| Colonne | Type | Description |
|---------|------|-------------|
| id | BIGINT | Clé primaire |
| first_name | VARCHAR(50) | Prénom |
| last_name | VARCHAR(50) | Nom |
| email | VARCHAR(100) | Email unique |
| phone | VARCHAR(20) | Téléphone (optionnel) |
| birth_date | DATE | Date de naissance (optionnel) |
| address | TEXT | Adresse (optionnel) |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

##  Changer de langue

Cliquez sur les boutons **FR** ou **EN** en haut à droite de l'interface. La préférence de langue est sauvegardée dans un cookie pour 30 jours.

## Commandes utiles
```bash
# Vider les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Lister toutes les routes
php artisan route:list

# Créer un nouvel utilisateur (via Tinker)
php artisan tinker
>>> $user = new App\Models\User();
>>> $user->username = 'nouveau_user';
>>> $user->email = 'user@example.com';
>>> $user->password = Hash::make('password123');
>>> $user->save();
```

##  Captures d'écran

### Page de connexion
Interface de connexion sécurisée avec choix de langue.

### Liste des étudiants
Tableau paginé avec recherche et actions CRUD.

### Formulaire d'ajout/modification
Formulaire responsive avec validation en temps réel.


##  Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## Auteur

Votre Nom - [Mario MAMPIONONTSOA](mariomampionontsoa30@gmail.com)

Lien du projet : [https://github.com/M-Mampionontsoa/gestion_etudiants](https://github.com/M-Mampionontsoa/gestion_etudiants)


