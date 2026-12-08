# Bloomsfield Montessori Basic Schools — PHP + MySQL system

This is a local/source-code delivery only. **Nothing has been deployed, hosted or published.**

## Included modules

- Role-based login: administrator, teacher, parent and student
- Admin dashboard and account creation
- Student records and class management
- Staff/teacher accounts
- Subject management
- Attendance register
- Examination results with publish/draft visibility
- Assignments
- Fee invoices and balance view
- Admin payment recording with invoice balance updates
- School announcements
- Parent/student views limited to their linked student record

## Requirements

- PHP 8.1+ (8.2+ recommended)
- MySQL 8.0+ or MariaDB 10.5+
- PHP extensions: `pdo`, `pdo_mysql`
- Apache or another PHP-capable web server

## Local setup (XAMPP)

1. Extract the ZIP into `C:\xampp\htdocs\bloomsfield` (or your local web root).
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Copy `config/config.php` to `config/local.php`.
5. Edit `config/local.php` with your database host, database name, username and password.
6. Open a terminal in the project folder and run:
   `php scripts/create_admin.php`
7. Enter the first administrator's name, email and a strong password (at least 12 characters).
8. Delete `scripts/create_admin.php` after the first administrator is created.
9. Visit `http://localhost/bloomsfield/public/login.php`.

For hosting panels, create a MySQL database and database user in the panel, import `database/schema.sql`, then set those credentials in `config/local.php`. Point the web document root to the project's `public` directory where possible. If the panel cannot set a document root, ask the host how to keep `config`, `database` and `scripts` outside public web access. Do not leave SQL dumps or setup scripts publicly downloadable.

## Important first setup sequence

1. Create classes in **Classes**.
2. Create subjects in **Subjects**.
3. Create teacher, parent and student login accounts in **User accounts**.
4. Add student profiles in **Students**.
5. Link each student to the parent's account when adding the student.
6. Link the student's login account and parent account directly when adding/editing the student record (create the accounts first in User accounts).
7. Teachers can mark attendance, enter results and publish assignments.
8. Admins can create fee invoices and announcements.

## Security notes

- Passwords are stored using PHP `password_hash()` and checked with `password_verify()`.
- SQL queries use PDO prepared statements for user-supplied values.
- Forms use CSRF tokens; sessions use HTTP-only cookies and session ID regeneration on login.
- Output is escaped before HTML display.
- Role checks are enforced on protected pages.
- Use HTTPS in production, strong unique passwords, least-privilege database credentials and regular backups.
- Do not use default/shared passwords. Do not share administrator credentials.
- Have a qualified developer perform a security review before real student data is entered.

## Current limitations / next development work

- This is a starter school management system, not a certified production SIS.
- Fee invoices can be created and administrators can record cash/bank/manual payments. The invoice balance updates transactionally. No payment gateway is connected.
- No payment gateway is connected; never mark a payment as received solely from a browser redirect.
- Student account linking is a one-time administrative database operation and should be turned into a safer admin workflow before rollout.
- A parent account currently displays the first linked child. Multi-child switching should be added if parents can have more than one child.
- No email/SMS notifications, file uploads, timetable editor, report-card PDF export, assignment submissions, password reset email flow or audit log UI yet.
- Contact details, term dates, school fees, policies and school branding need to be confirmed by the school.
- Public site photos/content may remain as demo assets and should be replaced with school-approved material.

## File map

- `public/` — web entry points and assets
- `app/` — database, authentication, CSRF and layout helpers
- `config/` — application configuration
- `database/schema.sql` — MySQL database schema
- `scripts/` — first-admin setup and payment recording handler
