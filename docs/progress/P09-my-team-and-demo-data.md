# P09 - My Team and Demo Data

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p09-my-team-and-demo-data |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | Customers manage their own teams and players | `MyTeamController`, `resources/views/my-teams` |
| J2 | Customers register a team for a tournament | `MyTeamController::register`, `MyTeamController::withdraw` |
| J3 | Realistic demo data for every page | `database/seeders` |
| J4 | Project README | `README.md` |
| J5 | Feature tests | `tests/Feature/MyTeamTest.php`, `tests/Feature/SeederTest.php` |

## Business Rules

- Customers can open and change only their own teams.
- A team needs at least 7 players to register, and only while registration is open.
- A registration waits for the admin. The customer can cancel it while it is waiting.
- A team registered for a tournament cannot be deleted.
- A team in an unfinished tournament cannot go below 7 players.

## Demo Data

`php artisan migrate --seed` creates 3 venues, 9 fields, 6 teams with 7 players each, 15 bookings without conflicts, payments, one finished tournament, and one open tournament. Venue addresses, phone numbers, and payment proofs are samples, not real data.

## How to Verify

```
php artisan migrate --seed
php artisan serve
php artisan test
```

Log in as the sample customer, open Tim Saya, and register Banua FC for Liga Intan. Then log in as admin and accept it from the tournament page.

## Screenshots

| | |
|---|---|
| ![Dashboard with demo data](../screenshots/p09-01-dashboard.png) | ![My teams](../screenshots/p09-02-tim-saya.png) |
| ![Manage team](../screenshots/p09-03-kelola-tim.png) | |
