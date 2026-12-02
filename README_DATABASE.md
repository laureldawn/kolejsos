# KolejSOS – Database (Member 1)

Follows the approved Part A Final Relational Database Blueprint (Section 4): 9 tables.

## Files

| File | What it is | Where to use |
|---|---|---|
| `database/schema.sql` | Creates the 9 tables, PKs, FKs, RESTRICT/CASCADE rules | Local + hosting |
| `database/seed.sql` | Roles, statuses, priorities, categories, kolejs, first admin | Local + hosting (change admin password first) |
| `config/database.example.php` | Template for the PDO connection (`$pdo`) + `get_status_id()`, `get_role_id()`. Copy to `config/database.php` | Every PHP page that touches the DB |
| `database/dev_sample_data.sql` | 2 test students + 4 sample complaints with history | **Local only** |
| `database/dev_reset.sql` | Drops all tables to start clean | **Local only – never on hosting** |
| `database/test_constraints.sql` | 8 tests for FK, UNIQUE, ENUM, CASCADE + sample queries | Local only (screenshots for report) |

## Setup in XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` → **New** → name `kolejsos`, collation `utf8mb4_unicode_ci` → **Create**.
3. Click `kolejsos` → **Import** → `schema.sql` → **Import**.
4. Import `seed.sql`, then `dev_sample_data.sql`.
5. Copy `config/database.example.php` to `config/database.php` (same folder). `config/database.php` is in `.gitignore`, so it is never pushed. Do not rename the example file itself.

## Test logins (local only)

| Role | Email | Password |
|---|---|---|
| Admin | admin@kolejsos.test | Admin@KolejSOS1 |
| Student | ali.test@kolejsos.test | Student@123 |
| Student | siti.test@kolejsos.test | Student@123 |

## Rules for everyone

- Connect with `require_once __DIR__ . '/../config/database.php';` (adjust `../` to your folder depth).
- Always `prepare()` + `execute([...])`. Never put `$_POST`/`$_GET` inside the SQL string.
- Find statuses/roles by name: `get_status_id($pdo, 'Pending')`. Do not hard-code `1`.
- New complaint = INSERT into `complaints` **and** one row in `complaint_updates` ("Complaint submitted."). Use a transaction.
- Withdraw = UPDATE status to `Withdrawn` + history row. Do not DELETE.
- Categories: deactivate with `Category_is_active = 0`. DELETE fails once a category is used (RESTRICT).
- Deleting a complaint removes its image **rows** (CASCADE) but not the files. `unlink()` them in PHP.
- Column names are case-sensitive in PHP arrays: `$row['Complaint_title']`, not `$row['complaint_title']`.
