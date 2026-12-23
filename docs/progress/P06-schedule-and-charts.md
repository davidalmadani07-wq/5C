# P06 - Field Schedule and Dashboard Charts

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p06-schedule-and-charts |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | Field availability per date and venue | `ScheduleController`, `resources/views/schedule/index.blade.php` |
| J2 | Book from an empty slot (form filled in automatically) | `BookingController::create` |
| J3 | Admin charts: booking value per month, most booked fields | `DashboardController`, `resources/views/dashboard-charts.blade.php` |
| J4 | Feature tests | `tests/Feature/ScheduleTest.php`, `tests/Feature/DashboardTest.php` |

## Business Rules

- The schedule shows 08:00 to 23:00, and becomes wider if a booking is outside those hours.
- An hour is taken if a booking uses any part of it. Cancelled bookings do not count.
- Customers see only "Terisi" or "Milik Anda". The name of another customer is visible to admins only.
- Customers cannot book a time that has passed. Admins can, to record walk-in customers.
- The charts cover six months, from four months ago to next month, by playing date and without cancelled bookings.
- The application timezone is now `Asia/Makassar` (WITA).

## How to Verify

```
php artisan serve
php artisan test
```

Open the Jadwal menu, choose a date, and click Pesan on an empty hour. Log in as admin to see the charts on the dashboard.

No new package or migration is needed. The charts use HTML and CSS only.

## Screenshots

| | |
|---|---|
| ![Booking from schedule](../screenshots/p06-01-booking-dari-jadwal.png) | ![Customer schedule](../screenshots/p06-02-jadwal-pelanggan.png) |
| ![Dashboard charts](../screenshots/p06-03-dashboard-grafik.png) | ![Admin schedule](../screenshots/p06-04-jadwal-admin.png) |
