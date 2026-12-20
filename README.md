# Studimate

Studimate is a PHP study application. The PHP pages stay at the project root so existing URLs
continue to work.

## Project structure

- `assets/` contains static files only: CSS, JavaScript, images, and fonts.
- `classes/` contains application PHP classes and is included in Composer's classmap.
- `config/` contains application configuration.
- `cron/` contains scheduled command-line jobs.
- `database/schema.sql` creates the initial database; `database/migrations/` contains upgrades
  and database maintenance scripts.
- `docs/` contains setup and feature guides.
- `includes/` contains shared PHP helpers and page templates.
- `modules/` contains application pages and handlers.
- `tests/` contains PHP test scripts.
- `uploads/` stores uploaded documents and is blocked from direct web access.
- `vendor/` contains Composer dependencies.

See [docs/README.md](docs/README.md) for the documentation index.

## Setup with XAMPP

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Create the database by importing `database/schema.sql` in phpMyAdmin. For an existing
   database, run `php database/migrations/migrate_profile_setup.php` and
   `php database/migrations/migrate_account_activity_streak.php` from the project root. If quiz
   retake columns are not already installed, run
   `php database/migrations/migrate_quiz_retake.php` first, then run
   `php database/migrations/migrate_quiz_retake_day_based.php`. Apply any other needed scripts
   in `database/migrations/`. For existing databases, run
   `php database/migrations/migrate_feedback.php` to add feedback,
   `php database/migrations/migrate_user_courses.php` to add board-exam course fields, and
   `php database/migrations/migrate_admin_analytics.php` to add content-reuse analytics tables.
   Run `php database/migrations/run_migrations.php --migration=migrate_user_history_archive.php`
   to add History tracking and subject/lesson archive support to an existing database.
   For existing microlearning tables, run
   `php database/migrations/migrate_microlearning.php` to remove duplicate lesson units and
   enforce one saved set per lesson version. For older databases with non-incrementing subject,
   lesson, or lesson-support IDs, run
   `php database/migrations/repair_subject_lesson_ids.php` once. For older databases whose user,
   quiz, review, recommendation, microlearning, activity, evaluation, or study-tool tables lack
   primary keys, AUTO_INCREMENT, or unique/foreign keys, run
   `php database/migrations/repair_remaining_ids.php` once.
3. Check the local database settings in `config/db.php`.
4. Copy `.env.example` to `.env` and set the API or email values needed for your installation.
   Keep `.env` private; do not commit it.
5. From `C:\xampp\htdocs\studimate-main`, run `composer install`.
6. Make sure PHP can write to `uploads/`. Uploaded files are served through authenticated
   application routes; do not remove its access-denial rules.
7. Open `http://localhost/studimate-main/` in your browser.

## Database migration and backup

Before upgrading an existing database, create a backup:

```powershell
C:\xampp\php\php.exe database\backup_database.php
```

The backup is written to `backups/`. Set `MYSQLDUMP_BINARY` if `mysqldump` is outside the
default XAMPP locations.

Preview recommended upgrades without changing the database:

```powershell
C:\xampp\php\php.exe database\migrations\run_migrations.php --dry-run
```

Run one recommended migration:

```powershell
C:\xampp\php\php.exe database\migrations\run_migrations.php --migration=migrate_feedback.php
```

Run the recommended upgrade set:

```powershell
C:\xampp\php\php.exe database\migrations\run_migrations.php
```

Repair scripts are intentionally excluded. Run those only after a backup and only when the
documented database repair condition applies.

New student accounts see a profile setup prompt in the dashboard greeting banner. Completing
the nickname, age, school, and course fields unlocks the rest of the student pages.
Choose a coordinated pastel color palette in Profile → Appearance; the selection is saved in
the current browser and works with either light or dark mode.

To run the email reminder job manually:

```powershell
C:\xampp\php\php.exe C:\xampp\htdocs\studimate-main\cron\send_reminders.php --dry-run
```

Remove `--dry-run` when you intend to send messages. Schedule the command with Windows Task
Scheduler if reminders should run automatically; see
[email reminder setup](docs/setup/README-email-reminders.md) for the daily task configuration.

## Tests

Run the PHP test scripts from the project root with `C:\xampp\php\php.exe tests\<test-file>.php`.
Feature-specific notes are available in [docs/README.md](docs/README.md).
