# P05 - Login, Access Levels, and PDF Report

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p05-auth-and-reports |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | Login, logout, and change password | `AuthController`, `PasswordController` |
| J2 | Access levels: admin and pelanggan (customer) | `CekLevel` middleware, `routes/web.php` |
| J3 | User management for admins | `UserController` |
| J4 | Booking report in PDF | `ReportController`, `resources/views/reports/bookings.blade.php` |
| J5 | Feature tests | `tests/Feature/AuthTest.php`, `tests/Feature/ReportTest.php` |

## Access Levels

| Page | Admin | Pelanggan |
|---|---|---|
| Dashboard | All data | Own upcoming bookings |
| Booking | Create, edit, delete, set status | Create for self, cancel while pending |
| Venue, field, facility, team, player, tournament | Yes | No (403) |
| Users and reports | Yes | No (403) |

There is no registration page. Accounts are created by an admin.

## How to Verify

```
composer install
php artisan migrate
php artisan db:seed --class=UserSeeder
php artisan serve
php artisan test
```

Sample accounts are in `database/seeders/UserSeeder.php`. They are for local development only.

The PDF report does not use images, so it works without the PHP `gd` extension. `composer.json` sets `platform.ext-gd` so that `composer install` also works on computers without it.

## Screenshots

| | |
|---|---|
| ![Login](../screenshots/p05-01-login.png) | ![Users](../screenshots/p05-02-pengguna.png) |
| ![User validation](../screenshots/p05-03-pengguna-validasi.png) | ![Admin dashboard](../screenshots/p05-04-dashboard-admin.png) |
| ![Report form](../screenshots/p05-05-laporan.png) | ![Customer booking](../screenshots/p05-06-booking-pelanggan.png) |
| ![Access denied](../screenshots/p05-07-ditolak.png) | [Sample PDF report](../screenshots/p05-08-laporan-booking.pdf) |
