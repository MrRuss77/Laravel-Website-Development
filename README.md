# Rakta Setu

A blood donation and emergency blood request system, built with Laravel, MySQL, Blade and Tailwind CSS.

## Requirements

- PHP 8.3 or newer, and Composer
- Node.js and npm
- MySQL (for example from XAMPP)

## Setup

1. Start MySQL.
2. Create an empty database named `rakta_setu`.
3. Run these commands in the project folder:

```sh
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

If your MySQL user has a password, set `DB_PASSWORD` in `.env` before migrating.

## Admin account

Nobody can register as an admin. To create one, set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`, then run:

```sh
php artisan db:seed
```

Run it again after changing `ADMIN_PASSWORD` to update the password.

## Roles

| Role | How to get it | Dashboard |
| --- | --- | --- |
| Donor | Registration page | `/donor/dashboard` |
| Seeker | Registration page | `/seeker/dashboard` |
| Admin | Seeder or database only | `/admin/dashboard` |

The `role` middleware (`app/Http/Middleware/EnsureUserHasRole.php`) protects each dashboard.

## Folder structure

| Folder | Purpose |
| --- | --- |
| `app/Models` | Models: one class per table, with its relationships |
| `app/Enums` | The allowed values for role, blood group, urgency and status |
| `app/Http/Controllers` | Controllers |
| `app/Http/Requests` | Form validation rules and error messages |
| `app/Http/Middleware` | The role check |
| `resources/views` | Views (Blade templates) |
| `routes/web.php` | Page routes |
| `database/migrations` | Table definitions |
| `tests/Feature` | Automated tests |

## Database

- A user has one donor profile (`donor_profiles.user_id`, unique).
- A user has many blood requests (`blood_requests.user_id`).
- Deleting a user also deletes their profile and requests.

## Tests

```sh
php artisan test
```

The tests use a temporary in-memory database, so they never change `rakta_setu`.
