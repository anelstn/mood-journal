# Mood Journal with RBAC 

This project is a secure digital mood journal built with Laravel 12 and Role-Based Access Control (RBAC).

## Project Goal

Implement a mood diary application where access to data and actions depends on user role:

- `user`
- `premium`
- `moderator` (psychologist role)
- `admin` (system management role)

RBAC was implemented using `spatie/laravel-permission`.

## Main Features

- User authentication (register/login/logout)
- Mood entries CRUD for owners
- Entry privacy levels:
  - `private` (only owner)
  - `psychologist` (owner + moderator)
  - `public` (visible to other users)
- Private dialogue between user and moderator for `psychologist` entries
- Premium analytics section for premium users
- Admin system summary without access to private texts

## RBAC Matrix

### `user`
- Can create, edit, delete own entries
- Can view own entries and public entries
- Can participate in psychologist dialogue on own psychologist-marked entries
- Can delete own messages in dialogue

### `premium`
- All `user` permissions
- Can access premium analytics

### `moderator`
- Can view entries marked as `psychologist`
- Can respond in dialogue
- Can delete own moderator messages
- Cannot edit or delete user mood entries

### `admin`
- System-level permissions:
  - manage users
  - manage roles
  - view system logs
  - manage settings
- Can view public entries only
- Can see aggregated statistics only (no private mood text access)

## Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL
- Spatie Laravel Permission
- Blade + Bootstrap (UI)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set database credentials in `.env`, then run:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Demo Accounts

All seeded demo accounts use password: `password`

- `user@example.com`
- `premium@example.com`
- `moderator@example.com`
- `admin@example.com`

## Important Files

- `database/seeders/RolePermissionSeeder.php` — roles and permissions setup
- `database/seeders/DatabaseSeeder.php` — demo users and sample public entries
- `app/Policies/MoodEntryPolicy.php` — access rules to mood entries
- `app/Http/Controllers/MoodEntryController.php` — mood CRUD + dialogue logic
- `app/Http/Controllers/PageController.php` — auth and admin summary
- `routes/web.php` — protected routes
