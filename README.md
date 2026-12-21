# Liberty Bell
A simple time tracking website.

Liberty Bell is built with plain PHP, SQLite, and vanilla HTML/JS/CSS. There is no framework and no build step. The project is early in development: account creation, login, and token based authentication are in place, with known bugs listed under [Status](#status). Time entry, administration, and reporting are planned (see [Roadmap](#roadmap)).

## Screenshots
Login page:

![Login page](docs/screenshots/login.png)

Home page after logging in:

![Home page](docs/screenshots/home.png)

The pages are unstyled apart from [Simple.css](https://simplecss.org/). UI work is planned for v0.5.

## Status
What works today:

- Register an account (`register.html`).
- Log in (`login.html`) and see the home page with the logged in user's email.
- Log out.

Known problems (full list in [`docs/TASKS.md`](docs/TASKS.md)):

- Registration creates the user but then reports "Failed to login" (B1). Log in on the login page afterwards.
- Login and register redirect to `/Home.html` but the file is `home.html`. This works on Windows and 404s on Linux (B2).
- The access token lasts 60 seconds, and once it expires you are logged out (B6, S2).

## Security Note
This is not ready to deploy. In particular, the JWT signing secret in `src/api/auth/_auth.php` is a placeholder (`'your-secret-key'`, marked TODO in the code), and `src/api/auth/refresh.php` has the same hard coded value. Anyone who knows it can forge login tokens. Replace it with a real secret before any real deployment. The other open security tasks are in the Security section of `docs/TASKS.md`.

# Project Layout
```
src/
  index.html, login.html, register.html, home.html   pages
  login.js, register.js, home.js                     page scripts
  simple.css                                         stylesheet
  api/
    _global.php       shared constants (product name, routes, data/db/log paths)
    _setup.php        creates the data folders and the sqlite database
    auth/
      _auth.php       JWT building/parsing, cookies, input validation
      login.php       POST {email, password} -> sets auth cookies
      register.php    POST {email, password} -> creates user, sets auth cookies
      logout.php      clears auth cookies, redirects to login
      refresh.php     not implemented yet
    users/
      whoami.php      GET -> {email} of the logged in user (401 if not logged in)
  archive/            old config kept for reference (nginx)
docs/
  design.md           product overview, pages, authentication and database design
  TASKS.md            task list: bugs, security, decisions, features by version, chores
  downloaded.md       index of third-party reference docs (PSR, MDN, OWASP, RFCs, SQLite, PHP)
  download.ps1        fetches those docs into docs/downloaded/ (git-ignored)
  screenshots/        images used in this README
start-php.sh          starts the dev server and opens a browser
```

# Development Environment

## Install
You need PHP 8.1 or newer (the code uses enums) with the SQLite3 extension.

On Debian/Ubuntu:

```bash
sudo apt install php php-sqlite3
```

On Windows, install PHP from [windows.php.net](https://windows.php.net/download/) and enable `extension=sqlite3` in `php.ini`.

Recommended VS Code extensions are listed in `.vscode/extensions.json` (PHP Intelephense, vscode-icons, and Taskpiea).

## Run
Start the PHP dev server from inside `src`, then open http://localhost:8000 in your browser.

On Linux the server has to run as root, because the database and logs are stored in folders only root can write to (see [Data Locations](#data-locations)).

```bash
cd src
sudo php -S localhost:8000
```

On Windows, no `sudo` is needed:

```
cd src
php -S localhost:8000
```

Or use the helper script from inside `src`, which also opens a browser:

```bash
cd src
../start-php.sh
```

A "Run PHP Server" launch configuration is in `.vscode/launch.json`. Note that it starts the server in the repo root rather than in `src`.

## First Time Setup
Before registering an account, the data folders and database have to exist. Open http://localhost:8000 and click **setup** (or browse to `/api/_setup.php`). This creates the folders and the `users` table. It is safe to run more than once.

Then go to the register page, create an account (passwords are 12-128 characters with no spaces), and log in.

## Data Locations
Paths are defined in `src/api/_global.php` and depend on the OS.

| OS      | Data / Database                          | Logs                                  |
|---------|------------------------------------------|---------------------------------------|
| Linux   | `/var/lib/liberty-bell/db.sqlite`        | `/var/log/liberty-bell`               |
| macOS   | `/Users/Shared/liberty-bell/db.sqlite`   | `/Users/Shared/liberty-bell/logs`     |
| Windows | `C:\ProgramData\liberty-bell\db.sqlite`  | `C:\ProgramData\liberty-bell\logs`    |

To start over with a clean database, delete `db.sqlite` and run setup again.

# Authentication
Authentication is stateless and uses two JWTs (HS256) stored in HTTP-only cookies:

- **accessToken**: short lived. Checked on every protected API call.
- **refreshToken**: long lived (14 days). Used to issue a new access token when the current one is about to expire.

Passwords are hashed with bcrypt and must be 12-128 characters with no spaces. See `docs/design.md` for more on the design.

The signing secret is a hard coded placeholder and the access token timeout is set to 60 seconds for testing. See [Security Note](#security-note).

# Roadmap
The full task list lives in `docs/TASKS.md`. At a high level:

- **v0.1** base + account creation
- **v0.2** authentication
- **v0.3** administration (employees, etc.)
- **v0.4** time entry
- **v0.5** ui polish
- **v0.6** reporting
- **v0.7** cloud hosting testing
