# ENSIAS - Gestion des Étudiants

Système de gestion des étudiants pour l'École Nationale Supérieure d'Informatique et d'Analyse des Systèmes (ENSIAS).

## Technologies
- Laravel 12.x
- PHP 8.3
- Tailwind CSS
- MySQL

## Installation

```bash
# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate:fresh --seed

# Start server
php artisan serve
```

## Fonctionnalités
- Gestion des étudiants (CRUD, notes, classement)
- Gestion des enseignants et matières
- Authentification avec rôles (Admin, Enseignant, Étudiant)
- Tableaux de bord personnalisés par rôle
- Calcul automatique des moyennes
- Archivage/restauration d'étudiants

## Comptes de Test

**Administrateur**
- Email: admin@ensias.ma
- Mot de passe: password

**Enseignant**
- Email: marie.dupont@ensias.ma
- Mot de passe: password

**Étudiant**
- Email: ahmed.bennani@ensias.ma
- Mot de passe: password

*Note: 8 étudiants et 6 enseignants sont créés lors du seed. Tous utilisent le mot de passe: **password***

## Aperçu

### Page d'Accueil
![Page d'accueil](images/home.png)

### Tableaux de Bord

**Dashboard Administrateur**
![Dashboard Admin](images/dashboard-admin.png)

**Dashboard Enseignant**
![Dashboard Enseignant](images/dashboard-enseignant.png)

**Dashboard Étudiant**
![Dashboard Étudiant](images/dashboard-student.png)

### Gestion des Étudiants

**Liste des Étudiants**
![Index Étudiants](images/index-etudiants.png)

**Profil Étudiant**
![Profil Étudiant](images/profile-etudiant.png)

**Classement**
![Classement](images/classement.png)

### Gestion des Enseignants
![Index Enseignants](images/index-enseignants.png)

### Export PDF
![Export PDF](images/export-relever-pdf.png)

## Permissions par Rôle

**Admin**: Accès complet (étudiants, enseignants, classes, matières)

**Enseignant**: Gestion des étudiants dans leurs matières

**Étudiant**: Consultation de ses notes uniquement

## Création d'Utilisateurs

Lors de la création d'un étudiant/enseignant:
1. Remplir le formulaire avec email et mot de passe
2. Le système affiche: `Email: xxx | Mot de passe: xxx`
3. Communiquer ces identifiants à l'utilisateur

**Validation**: Email unique, mot de passe minimum 6 caractères

