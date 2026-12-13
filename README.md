# Gym System — Power Bull Gym

A PHP + MySQL website and management system for a fictional gym, **Power Bull Gym** (Gold Coast).
Visitors can browse the gym's information, and logged-in users get a dashboard based on their role:
**admin**, **staff** (trainer) or **client**.

## Features

**Public pages**
- Home, About, Equipment, Time-Table and Contact pages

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

## Tech stack

- PHP 8.2 (with the PDO MySQL extension)
- MySQL 5.7 (from MAMP)
- HTML and CSS, with no frameworks

## Project structure

```
index.php              Home page
pages/                 Public pages, login/logout, dashboard and admin_* actions
functions/functions.php  Database connection and all database functions
css/style.css          Styles
images/                Site images
database/gym.sql       Database export (tables + demo data)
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
   C:\MAMP\bin\php\php8.2.14\php.exe -n -d extension_dir=C:\MAMP\bin\php\php8.2.14\ext -d extension=pdo_mysql -d extension=mbstring -S localhost:8000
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

The options for hosting with Cloudflare and Supabase, with costs, are compared in [docs/hosting-options.md](docs/hosting-options.md).

## Update history

Every change to the system is recorded in [CHANGELOG.md](CHANGELOG.md), and each release is tagged in Git (`v1.0.0`, `v1.1.0`, …).
