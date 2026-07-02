# Student Performance Analytics Portal

A Laravel 11 application for tracking and analyzing student performance across
attendance, assignments, and exams, with role-based dashboards, automated alerts,
downloadable report cards, and visual charts.

Built deliberately with **no third-party packages beyond Laravel itself** — the role
system is hand-rolled (no spatie/permission), charts use Chart.js from a CDN (no
Node/Vite build step), and report cards are a print-friendly view plus CSV export
(no PDF library). This keeps `composer install` small and the clone-and-run path short.

## Features

- **Role-based access (4 roles).** Admin, teacher, student, and parent — each with a
  distinct dashboard and enforced data isolation. A student sees only their own data;
  a parent sees only their linked children; staff see the cohorts they manage.
- **Attendance.** Staff mark a class roster per day (present / absent / late). Students
  and parents get a read-only history plus a computed attendance rate.
- **Assignments.** Teachers create assignments and grade submissions; students submit
  their work. Overdue-but-unsubmitted items are escalated to "missing" by a scheduled command.
- **Exam analysis.** Per-exam breakdown: average, high, low, pass rate, and student ranking.
- **Automated notifications.** Scheduled console commands raise alerts for low attendance,
  missing assignments, and upcoming exams. Notifications are stored in the database and
  (optionally) mailed; the default mailer writes to the log so nothing external is required.
- **Report cards.** A printable per-student report card (attendance + assignment + exam
  timeline with a Chart.js trend line) and a CSV download.

## Tech stack

- PHP 8.2+
- Laravel 11
- MySQL (default) or SQLite (zero-setup option)
- Chart.js 4 via CDN — no build tooling

## Requirements

- PHP >= 8.2 with the usual Laravel extensions (`pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, plus `pdo_sqlite` or `pdo_mysql`)
- Composer
- MySQL 5.7+ / MariaDB (only if you use the MySQL path)

## Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Create your environment file and app key
cp .env.example .env
php artisan key:generate
```

### Option A — SQLite (fastest, zero DB config)

Edit `.env`: set `DB_CONNECTION=sqlite` and comment out the `DB_HOST` / `DB_PORT` /
`DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` lines. Then:

```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

### Option B — MySQL

Create a database (default name `student_analytics`) and set the `DB_*` values in `.env`. Then:

```bash
php artisan migrate --seed
php artisan serve
```

Visit http://localhost:8000 and log in with one of the demo accounts below.

## Demo credentials

All seeded accounts use the password **`password`**.

| Role    | Email                 | Notes                                            |
|---------|-----------------------|--------------------------------------------------|
| Admin   | `admin@school.test`   | Full access to all cohorts                        |
| Teacher | `teacher@school.test` | Marks attendance, grades assignments, runs exams |
| Student | `student@school.test` | "Sam Student" — has a full performance history    |
| Parent  | `parent@school.test`  | "Pat Parent" — linked to two children            |

Additional student logins `student1@school.test` … `student5@school.test` (same password)
exist for populating class rosters. The demo data is seeded with a fixed random seed, so
one student is intentionally below the attendance threshold and some assignments are left
missing — this is what makes the alert commands produce visible output.

## Automated alerts

The alerts are plain Artisan commands so you can run them on demand:

```bash
php artisan alerts:low-attendance --threshold=75
php artisan alerts:missing-assignments
php artisan alerts:upcoming-exams --days=7
```

They are also registered in `routes/console.php` on a daily schedule. To run the scheduler
locally:

```bash
php artisan schedule:work
```

Alerts are written to the `notifications` table (visible in-app under **Alerts**) and sent
via the configured mailer. With the default `MAIL_MAILER=log`, mailed alerts land in
`storage/logs/laravel.log` rather than a real inbox.

## Running tests

```bash
php artisan test
```

Feature tests cover login/authentication and role-based route protection. They run against
an in-memory SQLite database (see `phpunit.xml`), so no database setup is needed for testing.

## Project structure

```
app/
  Console/Commands/     Scheduled alert commands (low attendance, missing work, upcoming exams)
  Http/Controllers/     Auth, dashboard, attendance, assignments, exams, reports, notifications
  Http/Middleware/      EnsureUserHasRole (hand-rolled RBAC guard, used as role:admin,teacher)
  Models/               Role, User, Student, SchoolClass, Subject, Attendance, Assignment,
                        AssignmentSubmission, Exam, ExamResult
  Notifications/        Database + mail notifications for the three alert types
database/
  migrations/           Schema for roles, users, school structure, attendance, assignments, exams
  seeders/              RoleSeeder, DatabaseSeeder (demo accounts), DemoDataSeeder (reproducible data)
resources/views/        Blade views per role and per module; Chart.js loaded from CDN
routes/
  web.php               All application routes, grouped by auth + role middleware
  console.php           Alert command schedule
```

## Access control notes

RBAC is intentionally simple and readable rather than package-driven:

- Each `User` belongs to a `Role`. Helper methods (`isAdmin()`, `isTeacher()`, etc.) and a
  `hasRole()` check live on the model.
- Routes that change data are guarded by the `role:` middleware
  (`EnsureUserHasRole`), e.g. only `admin` and `teacher` can post attendance or grade work.
- Read access is narrowed at the query level via `Student::scopeVisibleTo()`, so a student or
  parent cannot read another family's records even by guessing an ID.

## License

MIT — see [LICENSE](LICENSE).
