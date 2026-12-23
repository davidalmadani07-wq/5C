# P04 - Teams, Players, and Tournaments

| | |
|---|---|
| **Student** | M. David Almadani |
| **NPM** | 2410010487 |
| **Class** | TI 5C REG BJB |
| **Project** | Minisoccer (sports venue booking) |
| **Branch** | feature/p04-teams-and-tournaments |

## Job Status

| Job | Description | Evidence |
|---|---|---|
| J1 | CRUD for teams and players | `TeamController`, `PlayerController` |
| J2 | CRUD for tournaments | `TournamentController` |
| J3 | Team registration, status, and final rank (many-to-many with pivot data) | `TournamentTeamController`, `resources/views/tournaments/show.blade.php` |
| J4 | Feature tests | `tests/Feature/CompetitionTest.php` |

## Business Rules

- A jersey number is unique within a team.
- A team can register only once per tournament, and only while registration is open.
- Only approved teams can have a final rank, and each rank is used once per tournament.
- A team registered in a tournament, or a tournament with teams, cannot be deleted.

## How to Verify

```
php artisan migrate --seed
php artisan serve
php artisan test
```

Open a tournament from the Turnamen menu, register a team, approve it, and set its rank.

## Screenshots

| | |
|---|---|
| ![Dashboard](../screenshots/p04-01-dashboard.png) | ![Teams](../screenshots/p04-02-tim.png) |
| ![Player validation](../screenshots/p04-03-pemain-validasi.png) | ![Players](../screenshots/p04-04-pemain.png) |
| ![Tournaments](../screenshots/p04-05-turnamen.png) | ![Tournament teams](../screenshots/p04-06-peserta-turnamen.png) |

## Not Done Yet

- Login and access levels
- PDF reports
