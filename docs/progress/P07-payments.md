# P07 - Booking Payments

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p07-payments |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | `payments` table and relationships to bookings and users | `create_payments_table` migration, `Payment` model, `docs/database/erd.md` |
| J2 | Customers upload proof of transfer | `PaymentController::store`, `resources/views/payments/show.blade.php` |
| J3 | Admins accept or reject payments | `PaymentController::update`, `resources/views/payments/index.blade.php` |
| J4 | Feature tests | `tests/Feature/PaymentTest.php` |

## Flow

1. A customer books a field and opens Bayar on the booking list.
2. The customer uploads proof of transfer (JPG, PNG, or PDF, up to 2 MB).
3. An admin checks the proof, then accepts it or rejects it with a reason.
4. If accepted, the booking becomes confirmed. If rejected, the customer can upload again.

## Business Rules

- A booking has at most one payment that is waiting or accepted. Rejected payments stay in the history.
- Proof files are stored in private storage. Only the booking owner and admins can open them.
- A payment cannot be accepted if the booking is cancelled or finished, or if its total has changed.
- A customer cannot cancel a booking while its payment is being checked.
- A booking with payment history cannot be deleted.

## How to Verify

```
php artisan migrate
php artisan serve
php artisan test
```

The bank account shown to customers is an example. Set `PAYMENT_BANK`, `PAYMENT_ACCOUNT_NUMBER`, and `PAYMENT_ACCOUNT_NAME` in `.env` to change it.

## Screenshots

| | |
|---|---|
| ![Booking list](../screenshots/p07-01-daftar-booking.png) | ![Upload proof](../screenshots/p07-02-kirim-bukti.png) |
| ![Payment list](../screenshots/p07-03-daftar-pembayaran.png) | ![Admin check](../screenshots/p07-04-verifikasi-admin.png) |
| ![Payment history](../screenshots/p07-05-riwayat-lunas.png) | |
