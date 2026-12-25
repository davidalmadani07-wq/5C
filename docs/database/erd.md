## 1. Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o| PROFILES : "has one"
    USERS ||--o{ TEAMS : "owns"
    USERS ||--o{ BOOKINGS : "makes"
    VENUES ||--o{ FIELDS : "has"
    FIELDS ||--o{ BOOKINGS : "booked in"
    BOOKINGS ||--o{ PAYMENTS : "paid by"
    USERS |o--o{ PAYMENTS : "verifies"
    FIELDS ||--o{ FACILITY_FIELD : "equipped via"
    FACILITIES ||--o{ FACILITY_FIELD : "provided via"
    TEAMS ||--o{ PLAYERS : "has"
    TEAMS ||--o{ TEAM_TOURNAMENT : "joins via"
    TOURNAMENTS ||--o{ TEAM_TOURNAMENT : "hosts via"
    TOURNAMENTS ||--o{ TOURNAMENT_MATCHES : "schedules"
    TEAMS ||--o{ TOURNAMENT_MATCHES : "plays home or away"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string level
    }
    PROFILES {
        bigint id PK
        bigint user_id FK "unique"
        string phone
        string address
        string avatar
    }
    VENUES {
        bigint id PK
        string name
        string city
        string address
        string phone
        text description
    }
    FIELDS {
        bigint id PK
        bigint venue_id FK
        string name
        string type
        decimal price_per_hour
        boolean is_active
    }
    FACILITIES {
        bigint id PK
        string name UK
        string icon
    }
    FACILITY_FIELD {
        bigint id PK
        bigint field_id FK
        bigint facility_id FK
    }
    TEAMS {
        bigint id PK
        bigint user_id FK
        string name
        string logo
    }
    PLAYERS {
        bigint id PK
        bigint team_id FK
        string name
        tinyint jersey_number
        string position
    }
    TOURNAMENTS {
        bigint id PK
        string name
        date start_date
        date end_date
        int registration_fee
        string status
    }
    TOURNAMENT_MATCHES {
        bigint id PK
        bigint tournament_id FK
        bigint home_team_id FK
        bigint away_team_id FK
        int round
        date match_date
        int home_score "nullable"
        int away_score "nullable"
    }
    TEAM_TOURNAMENT {
        bigint id PK
        bigint team_id FK
        bigint tournament_id FK
        timestamp registered_at
        string status
        smallint final_rank
    }
    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint field_id FK
        date booking_date
        time start_time
        time end_time
        int total_price
        string status
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        int amount
        string proof_path
        string status
        string note "nullable"
        bigint verified_by FK "nullable"
        timestamp verified_at "nullable"
    }
```

## 2. Relationship Summary

| Type | Relationship | Eloquent |
|---|---|---|
| One-to-One | `User` and `Profile` | `hasOne` / `belongsTo` |
| One-to-Many | `Venue` to `Field` | `hasMany` / `belongsTo` |
| One-to-Many | `User` to `Team` | `hasMany` / `belongsTo` |
| One-to-Many | `Team` to `Player` | `hasMany` / `belongsTo` |
| One-to-Many | `User` to `Booking` | `hasMany` / `belongsTo` |
| One-to-Many | `Field` to `Booking` | `hasMany` / `belongsTo` |
| Many-to-Many | `Field` and `Facility` (pivot `facility_field`) | `belongsToMany` |
| Many-to-Many + pivot data | `Team` and `Tournament` (pivot `team_tournament`, columns `registered_at`, `status`, `final_rank`) | `belongsToMany` + `withPivot` |
| Has-Many-Through | `Venue` to `Booking` through `Field` | `hasManyThrough` |
| Has-Many-Through | `User` to `Player` through `Team` | `hasManyThrough` |

## 3. Design Notes

- **Unique constraints:** `profiles.user_id`, `facilities.name`, and (`team_tournament.team_id`, `team_tournament.tournament_id`) so a team joins a tournament only once.
- **Cascade rules:** deleting a user cascades to their profile, teams, and bookings. Deleting a venue is refused by `VenueController` while fields still exist.