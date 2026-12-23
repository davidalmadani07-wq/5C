# P03 - UI and CRUD

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p03-ui-and-crud |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | AdminLTE 4 layout and dashboard | `resources/views/layouts/`, `resources/views/dashboard.blade.php` |
| J2 | CRUD for venues, fields, facilities, and bookings | `app/Http/Controllers/`, `routes/web.php` |
| J3 | Validation with Indonesian messages | `app/Http/Controllers/` |
| J4 | Search, filters, and pagination (5 rows per page) | `index` method of each controller |
| J5 | Feature tests | `tests/Feature/BookingTest.php`, `tests/Feature/MasterTest.php` |

## Business Rules

- Two bookings on the same field cannot overlap. Cancelled bookings free their slot.
- The total price is calculated from the field price and the duration. It is recalculated only when the field or time changes.
- New bookings cannot be in the past or on an inactive field.
- A venue with fields, or a field with bookings, cannot be deleted.

## How to Verify

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000. Run the tests with `php artisan test`.

## Screenshots

| | |
|---|---|
| ![Dashboard](../screenshots/01-dashboard.png) | ![Venue](../screenshots/02-venue.png) |
| ![Field form](../screenshots/03-lapangan-form.png) | ![Fields](../screenshots/04-lapangan.png) |
| ![Overlap rejected](../screenshots/05-booking-bentrok.png) | ![Bookings](../screenshots/06-booking.png) |
| ![Booking filter](../screenshots/07-booking-filter.png) | ![Delete confirmation](../screenshots/08-konfirmasi-hapus.png) |
| ![Facilities](../screenshots/09-fasilitas.png) | |

## Not Done Yet

- Pages for teams, players, and tournaments
- Login and access levels
- PDF reports
