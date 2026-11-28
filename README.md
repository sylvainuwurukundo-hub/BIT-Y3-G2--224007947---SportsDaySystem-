# Online School Sports Day System

A responsive PHP/MySQL application built with the Day 1–Day 10 course technologies: HTML5, CSS3, vanilla JavaScript, PHP MVC-style organization, PDO, MySQL, sessions, prepared statements and a Fetch/JSON search endpoint.

## Agreed account workflow

- Students create their own accounts from **Student sign up**. Public registration always assigns the `student` role; the form never accepts a role value.
- Students and administrators use the same login page. After password verification, PHP reads the stored role and opens the appropriate dashboard.
- The initial administrator is created through the one-time `/index.php?page=setup` process. It is disabled as soon as an administrator account exists. It is not an open admin sign-up form.
- Students can browse schools/events after login, apply for races, and view registrations recorded under their username.
- Administrators manage schools, events, and all race registrations, including approval/rejection.

## Database preservation

The project uses the four assignment entities only: `users`, `schools`, `events`, and `registrations`.The SQL files are included for reference and for a fresh installation.
Relationship between tables:
.One school can organize many events (schools.school_id → events.school_id).
.One event can receive many registrations (events.event_id → registrations.event_id).
.Users store student and administrator accounts.

The supplied `registrations` table has no `user_id` column. To preserve the schema, a student's username is stored in `registrations.student_name` for applications submitted while logged in. This allows the application to display that student's records, but it is not a formal foreign-key relationship.

## XAMPP setup

1. Extract the project folder into `C:\xampp\htdocs\online-school-sports-day` (or another folder under `htdocs`).
2. Start Apache and MySQL in XAMPP.
3. Create a database with `sports_day_system` database-name. Confirm the database credentials in `config/config.php` match your XAMPP setup (default: host `127.0.0.1`, user `root`, empty password).
4. Open `http://localhost/online-school-sports-day/public/`.
5. Sign up the administrator account with **Login**. Students can use **Student sign up** from the login page.
6. If installing into a brand-new database only, import `database/schema.sql` and then `database/seed.sql`, and create the first administrator through the setup link.

## Main routes

- `?page=login` — shared student/admin login
- `?page=register` — student self-registration
- `?page=setup` — one-time initial administrator setup
- `?page=dashboard` — role-specific dashboard (login required)
- `?page=schools` — school directory (login required; admin manages records)
- `?page=events` — event directory (login required; admin manages records)
- `?page=registrations` — student applications or admin registration management
- `?page=api-events&q=...` — authenticated JSON event search

## Security and validation

- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Session ID is regenerated after login.
- All state-changing forms use CSRF tokens.
- Server-side role checks protect controller actions; hiding buttons is not the security boundary.
- SQL uses PDO prepared statements. Repeated named placeholders in search queries have been replaced with unique placeholder names for native prepares.
- Output is escaped through `htmlspecialchars()` via the `e()` helper.
- Student registration assigns the role on the server and does not trust a role submitted by the browser.

## Test plan

See `docs/TEST_PLAN.md`. Test using your database and sample records; do not reset it.

## Demo outline (2–3 minutes)

Show the login page, student self-registration, student login and race application, then administrator login and school/event/registration management. Demonstrate event search and explain the four-table relationships and the limitation that registrations do not have a `user_id` foreign key in the provided schema.

## Project Demonstration Video

The demonstration video for the Online School Sports Day System can be viewed using the link below:

[Watch the Project Demonstration Video]
(https://drive.google.com/file/d/1SjmgAG_pAEgaFygsclMMuiQVorMZz5H9/view?usp=drive_link)