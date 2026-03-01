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

## Comptes par Défaut

**Admin**: admin@ensias.ma / password

**Enseignants** (tous: password):
- marie.dupont@ensias.ma
- jean.martin@ensias.ma
- sophie.bernard@ensias.ma
- pierre.leroy@ensias.ma
- isabelle.morel@ensias.ma
- thomas.girard@ensias.ma

**Étudiants**: 20 comptes créés avec mot de passe: password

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

## License
MIT License

