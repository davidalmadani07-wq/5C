# P08 - Tournament Matches and Standings

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p08-matches-and-standings |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | Generate a round-robin match schedule | `TournamentMatchController::store`, `TournamentMatch` model |
| J2 | Record match dates and scores | `TournamentMatchController::update`, `resources/views/matches/index.blade.php` |
| J3 | Standings, and final ranks when the tournament is finished | `Tournament::klasemen`, `TournamentMatchController::finish` |
| J4 | Standings page for all users | `StandingController`, `resources/views/standings/index.blade.php` |
| J5 | Feature tests | `tests/Feature/TournamentMatchTest.php` |

## Business Rules

- Every accepted team meets each other team once, and plays at most once per round.
- Rounds are spread evenly between the start and end dates of the tournament.
- Creating the schedule closes registration. Teams cannot be removed or rejected while a schedule exists.
- A win gives 3 points and a draw gives 1. Ties are ordered by goal difference, then goals scored, then name.
- A schedule can be deleted only while no score is filled in.
- A tournament can be finished only when every match has a score. The standings are then saved as final ranks.

## How to Verify

```
php artisan migrate
php artisan serve
php artisan test
```

Log in as admin, open a tournament, click Jadwal dan Skor, then Buat Jadwal. Fill in the scores and click Selesaikan Turnamen. All users can see the result in the Klasemen menu.

## Screenshots

| | |
|---|---|
| ![Create schedule](../screenshots/p08-01-buat-jadwal.png) | ![Schedule and scores](../screenshots/p08-02-jadwal-dan-skor.png) |
| ![Final ranks](../screenshots/p08-03-peringkat-akhir.png) | ![Customer standings](../screenshots/p08-04-klasemen-pelanggan.png) |
