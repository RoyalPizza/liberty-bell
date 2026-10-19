# Liberty Bell
A simple time tracking website.

*Note: In vscode, use ctrl+shift+v to view this markdown. Or press the icon in the top right of vscode.*

Liberty Bell is built with plain PHP, SQLite, and vanilla HTML/JS/CSS. There is no framework and no build step. The project is early in development: account registration, login, and token based authentication work today. Time entry, administration, and reporting are planned (see [Roadmap](#roadmap)).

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
start-php.sh          starts the dev server and opens a browser
```

# Development Environment
These notes are for a linux debian/ubuntu environment.

## Install
To run this project, ensure that php & php-sqlite3 are installed.

```bash
sudo apt install php php-sqlite3
```

Recommended vscode extensions are listed in `.vscode/extensions.json` (PHP Intelephense, vscode-icons, and Taskpiea).

## Run
To run the project, start the php dev server, then go to localhost:8000 in your browser.
The project has to be run as sudo because it stores the db & logs in folders only root can access.

```bash
cd src
sudo php -S localhost:8000
```

Or use the helper script from inside `src`, which also opens a browser:

```bash
cd src
../start-php.sh
```

A "Run PHP Server" launch configuration is also available in `.vscode/launch.json`.

## First Time Setup
Before registering an account, the data folders and database have to exist. Open `http://localhost:8000` and click **setup** (or browse to `/api/_setup.php`). This creates the folders and the `users` table. It is safe to run more than once.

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

*Note: the token signing secret is currently hard coded in `_auth.php` and the access token timeout is set very low for testing. Do not deploy this as-is.*

# Roadmap
The full task list lives in `docs/TASKS.md`. At a high level:

- **v0.1** base + account creation
- **v0.2** authentication
- **v0.3** administration (employees, etc.)
- **v0.4** time entry
- **v0.5** ui polish
- **v0.6** reporting
- **v0.7** cloud hosting testing
