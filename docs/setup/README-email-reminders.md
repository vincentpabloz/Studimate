# Email reminders setup

1. Install the mailer (project root):
       composer require phpmailer/phpmailer
2. Copy the new .env keys from `.env.example` into your real `.env` (APP_URL + SMTP_*).
3. Run the migration once:
       php database/migrations/migrate_email_reminders.php
   (Fresh installs can use `database/schema.sql` instead.)
4. Test without sending:
       php cron/send_reminders.php --dry-run
   Then for real:
       php cron/send_reminders.php
5. Schedule it daily. It sends a heads-up the day before a review and again on its due date, without repeating for overdue reviews.
   - XAMPP/Windows Task Scheduler: Program `C:\xampp\php\php.exe`,
     Arguments `C:\xampp\htdocs\studimate-main\cron\send_reminders.php`,
     Start in `C:\xampp\htdocs\studimate-main`, trigger daily at 12:00 AM (midnight).
     The task must run while the Windows user is signed in; enable "Start the task as soon as possible after a scheduled start is missed".
   - Linux cron: `0 0 * * * php /var/www/studimate/cron/send_reminders.php`

Files: database/migrations/migrate_email_reminders.php, includes/mail_helpers.php,
cron/send_reminders.php, unsubscribe.php, config/env.php, database/schema.sql.
