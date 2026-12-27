# Changelog

This file records every update to the Gym System.
Versions follow `MAJOR.MINOR.PATCH`. Each release has a matching Git tag.

## [Unreleased]

## [1.4.0] - 2026-12-27

The system is online: https://gym-system.lucas-alamino2009.workers.dev

### Added
- Cloudflare deployment (option B): `Dockerfile` (PHP 8.2 + Apache), `docker/php.ini`, a Worker (`src/index.ts`, `wrangler.jsonc`) that runs the site in a Cloudflare Container, and step-by-step instructions in `docs/deploy-cloudflare.md`.
- GitHub Action (`.github/workflows/deploy.yml`) that builds and deploys to Cloudflare on every push to `main`, so Docker isn't needed on your PC.
- `database/gym_postgres.sql`: the database converted to Postgres for Supabase (test class "aaaaa" removed, stray line breaks in two routines cleaned up).

### Changed
- The database login is read from environment settings (`DB_DRIVER`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`), with the local MAMP values as defaults. The app works with both MySQL and Postgres.
- Removed MySQL-only backtick quoting from two queries.
- Deploy workflow uses `actions/checkout@v5` and `actions/setup-node@v5` (GitHub is retiring the Node 20 versions).
- README: live demo link, how the site is hosted, v1.4.0 in the version table.
- README updated for v1.3.0: design features, new files (`functions/layout.php`, `js/site.js`), project structure, run command and a version table.

## [1.3.0] - 2026-12-13

Design refresh: a dark and bold, more professional look.

### Added
- `docs/hosting-options.md`: options for putting the system online with Cloudflare and Supabase (decision pending).
- Shared page layout (`functions/layout.php`): one header, footer and page-title band for every page, instead of a copy in each file.
- New home page: large photo section with "Join from $9.95/week" and "View timetable" buttons, a highlights strip (24/7, $9.95, free classes, free parking), a "Why Bull Power" section, class preview cards and a call-to-action band.
- Footer with opening hours, location, parking and quick links.
- Sticky header with a ☰ menu on phones (`js/site.js`).
- Dashboard tiles with icons and live counts; staff and members see their own classes and routines.
- Success and error messages shown on the page after every action (for example "User added."), instead of plain-text error pages.

### Changed
- New visual identity: Oswald headings and Inter body text (Google Fonts), colours taken from the logo (red and blue) on charcoal.
- Every page rebuilt with the new layout; admin tables are now one clean table with Edit and Delete buttons and role badges.
- All forms have visible labels, focus highlights, hints, and Cancel/Save buttons. A failed login goes back to the login form with a clear message.
- Link pages: a "New link" form next to the list of current links.
- Equipment photos have captions and better alt text.
- The 1.6 MB `equip.png` photo is now `equip1.jpg` (94 KB); the header uses a cropped logo (`logo-header.png`).

### Fixed
- Name is now **Bull Power Gym** everywhere (the home page said "Power Bull Gym").
- Spelling: "Equipament(s)" → "Equipment", "LOGOUT SECCESSFULL" → "You've been logged out", "Contact US!" → "Contact us", "Gold Coast having" and other typos.
- Fonts that were never loaded ("Russo One", "cinzel"), which made most text fall back to Times New Roman.

## [1.2.0] - 2026-12-13

Mobile-friendly release: the site now works on phones, tablets and desktops (tested from 320px to 1920px wide).

### Changed
- Rewrote `css/style.css` mobile-first with the same colours, fonts and look. Fixed screen-percentage sizes were replaced with fluid widths, maximum widths and `clamp()` text sizes.
- Navigation wraps into tappable buttons on small screens instead of one long column.
- Admin tables (users, classes, routines) turn into labelled cards on phones.
- Dashboard and equipment cards use a grid: 1 column on phones, 2 on tablets, 3 on desktop. On desktop the link pages show their panels side by side.
- Forms use the full width on phones, with 16px text so iPhones don't zoom in, and larger tap targets.

### Fixed
- Content was silently cut off on small screens (`overflow-x: hidden` on every element): headings like "Dashboard", the login button and the home text were clipped.
- Input text was pushed out of view by a 12rem left padding.
- DELETE buttons showed a box around them (they picked up the global form style).
- The edit-user password hint no longer gets cut off.

## [1.1.0] - 2026-12-13

Security and bug-fix release after a full code review.

### Security
- **Access control:** admin pages and actions now require login. Staff can only manage routines and links, and clients only see their dashboard. Before this, anyone could open every admin page and change data without logging in.
- **XSS:** all data printed on pages is now escaped.
- **CSRF:** every form and DELETE button now has a security token, and deletes only work as POST requests (no more plain delete links).
- Password hashes are no longer shown on the user list or edit form. The plain password is no longer kept in the session.
- Login now starts a new session ID (prevents session fixation) and checks the password correctly with `password_verify`.
- Removed the debug output (`showMem`) that printed session data on the time-table page.
- Time-table uploads only accept real images (JPG, PNG, GIF, WEBP, max 5 MB), saved under a random file name.

### Fixed
- Editing a user saved the password unhashed, so that user could no longer log in. Passwords are now hashed, and leaving the field blank keeps the current one.
- Edit forms (users, classes, routines) are now pre-filled with the current values instead of saving empty fields.
- The position dropdown on the edit-user page printed broken HTML. It now preselects the user's position.
- Time-table upload never sent the file (the form had no `enctype`). Upload now works.
- Deleting a user, class or routine now also removes its links. 13 leftover links from earlier deletes were cleaned out of the database.
- The `client` demo account had an empty password and could not log in. It now uses `password`.
- New users must have a username and password, and usernames must be unique.
- Admins cannot delete their own account while logged in.
- The page no longer crashes if the database is unreachable; it shows a clear message instead.
- Removed the leftover debug `echo` when linking users to classes or routines.
- Logging in no longer resubmits the form when the dashboard is refreshed.
- Action pages now use real HTTP redirects instead of JavaScript `onload` redirects.
- The routine delete redirected to `admin_editroutine.php` (wrong case), which breaks on Linux servers.

### Changed
- Database lookups use one query per item (`JOIN`/`WHERE id`) instead of loading whole tables.
- `database/gym.sql` updated with the cleaned data.

## [1.0.0] - 2026-12-13

This is the first version in Git.

### Added
- Public pages: Home, About, Equipment, Time-Table, Contact
- Login with hashed passwords and three roles: admin, staff, client
- Role-based dashboard
- Admin management of users, classes, routines and time-table images (add / edit / delete)
- Linking users to classes and routines
- `database/gym.sql`: database export with demo accounts
- README and this changelog
