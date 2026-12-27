# Gym System — Bull Power Gym

A PHP + MySQL website and management system for a fictional gym, **Bull Power Gym** (Gold Coast).
Visitors can browse the gym's information, and logged-in users get a dashboard based on their role:
**admin**, **staff** (trainer) or **client**.

**Live demo:** https://gym-system.lucas-alamino2009.workers.dev (log in with the demo accounts below).
The first visit after a quiet spell takes a few seconds while the server wakes up.

## Features

**Public pages**
- Home, About, Equipment, Timetable and Contact pages
- Home page with a hero banner, gym stats, a "why us" section, class cards and a call to action
- Timetable page with the weekly timetable image and details for each class (Fitblast, Zumba, HIIT, Yoga)

**Login and roles**
- Login with username, password and position (admin / staff / client)
- Passwords are stored hashed (`password_hash` / `password_verify`)
- A session keeps the user logged in across pages; there is a logout link
- Every management page checks the user's role on the server, so visitors cannot open it and staff and clients only reach what they are allowed to
- Forms are protected with CSRF tokens, and all output is escaped against XSS

**Admin dashboard**
- Users: add, edit, delete
- Classes: add, edit, delete
- Routines: add, edit, delete
- Time-table images: add, edit, delete
- Link users to classes and routines, or remove those links

**Staff dashboard**
- Add, edit and delete routines
- Link clients to classes and routines
- See their own classes and routines

**Client dashboard**
- See the classes and routines linked to them

**Design**
- Dark, bold look in the gym's red and blue, with Oswald headings and Inter body text
- The same header, menu and footer on every page
- Dashboard tiles with live counts, clean admin tables, and success or error messages after every action
- Works on any screen, from small phones (320 px) to large desktops: the menu folds into a ☰ button and tables turn into cards on phones

## Tech stack

- PHP 8.2 (with the PDO MySQL extension)
- MySQL 5.7 (from MAMP)
- HTML, CSS and a small amount of plain JavaScript (the mobile menu), with no frameworks
- Google Fonts: Oswald and Inter

## Project structure

```
index.php                Home page
pages/                   Public pages, login/logout, dashboard and admin_* pages
functions/functions.php  Database connection, security helpers and all database functions
functions/layout.php     Shared page layout: header, menu, page banner, messages, footer, icons
css/style.css            All styles (mobile-first)
js/site.js               Mobile menu button
images/                  Site images
database/gym.sql         Database export (tables + demo data)
docs/                    Project notes, such as the hosting options
```

## Running it locally (Windows + MAMP)

1. **Start MySQL.** Open MAMP and start the servers, or start MySQL only.
2. **Import the database.** In phpMyAdmin (or the MySQL command line), import `database/gym.sql`.
   It creates the `gym` database.
3. **Create the database user** the app connects with (see `functions/functions.php`):
   ```sql
   CREATE USER 'mri'@'localhost' IDENTIFIED BY 'password';
   GRANT ALL PRIVILEGES ON gym.* TO 'mri'@'localhost';
   ```
4. **Start the site.** In PowerShell, from the project folder, run:
   ```powershell
   C:\MAMP\bin\php\php8.2.14\php.exe -n -d extension_dir=C:\MAMP\bin\php\php8.2.14\ext -d extension=pdo_mysql -d extension=mbstring -d extension=openssl -S localhost:8000
   ```
   Then open <http://localhost:8000>.

   You can also copy the project into `C:\MAMP\htdocs` and open it through MAMP's Apache.

## Demo accounts

These accounts are in `database/gym.sql`. They are for local testing only.

| Username   | Password   | Position |
|------------|------------|----------|
| `admin2`   | `admin`    | admin    |
| `trainer1` | `password` | staff    |
| `client`   | `password` | client   |

On the login page, choose the position that matches the account.

## Putting it online

The live site runs the PHP code in a Cloudflare Container, with the database on Supabase (Postgres).
Every push to `main` deploys automatically through GitHub Actions.
Setup and details: [docs/deploy-cloudflare.md](docs/deploy-cloudflare.md). The options that were compared: [docs/hosting-options.md](docs/hosting-options.md).

## Update history

Every change to the system is recorded in [CHANGELOG.md](CHANGELOG.md), and each release is tagged in Git and published on the [Releases page](https://github.com/LuCaS4217/gym-system/releases).

| Version | What changed |
|---------|--------------|
| v1.4.0  | Online: Cloudflare Containers + Supabase Postgres, automatic deploys from GitHub |
| v1.3.0  | Design refresh: dark, bold professional look, shared layout, dashboard tiles, success and error messages |
| v1.2.0  | Mobile-friendly on every screen size |
| v1.1.0  | Security and bug fixes: role checks on every page, hashed passwords, CSRF and XSS protection |
| v1.0.0  | First version on GitHub |
