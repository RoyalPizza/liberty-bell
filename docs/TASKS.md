# Tasks

Liberty Bell is a time tracking website (see `design.md`). Work is grouped into versions v0.1 to v0.7 under **Features**. Code follows the [web standards](https://github.com/RoyalPizza/dev-standards/tree/main/web); the current code predates them, and the **Chores** move it over.

Each task has a permanent ID: a group letter and a number, like `B3`. New tasks take the next number in their group. IDs are never reused or renumbered when tasks move or finish.

| Letter | Group | Next |
| --- | --- | --- |
| `B` | Bugs | B8 |
| `S` | Security | S9 |
| `D` | Decisions | D5 |
| `F` | Features | F22 |
| `C` | Chores (repo, structure, standards) | C12 |

## Next

Suggested order:

1. **C1 to C6**: move to the standard layout, config, and the `lib/` modules. Most bugs and security tasks are fixed for free by doing this (the db module fixes B4, the api module fixes B5, config fixes S1 and S2).
2. **B1 to B3**: registration and login are broken or misleading until these are fixed.
3. **D1 to D3**: decide before building more pages.
4. Finish **v0.1**, then **v0.2**.

Working notes:

- Run with `cd src && sudo php -S localhost:8000`, then open `/api/_setup.php` once to create the database. After C1 and C2 this becomes `php -S localhost:8000 -t public` with no `sudo`.
- Reference docs (PSR, MDN, OWASP, RFCs, SQLite, PHP manual) are listed in `downloaded.md`. Fetch them with `powershell -ExecutionPolicy Bypass -File docs\download.ps1`.

## Bugs

- [ ] B1 **Registration never logs the user in.** `register.php` builds tokens from `$dbUUID`, which is never set (it should be `$uuid`). The user is created, then the response is "Failed to login".
- [ ] B2 **Login and register redirect to `/Home.html`.** The file is `home.html`. Works on Windows, 404s on Linux.
- [ ] B3 **Wrong messages in `login.js`.** It was copied from `register.js`: a failed login says "Register failed.", and it has a duplicate-email branch that can't happen on login.
- [ ] B4 **Database errors are never caught.** Only `_setup.php` calls `enableExceptions(true)`. Elsewhere `SQLite3` returns `false` instead of throwing, so every `catch` is dead and failures turn into PHP warnings or wrong results.
- [ ] B5 **Errors return HTTP 200.** Every API failure is `200` with `{error}` or `{invalid}`; `whoami.php` returns `401` with an empty body that `home.js` then tries to parse as JSON.
- [ ] B6 **Users are logged out once the access token expires.** The access cookie expires with the token, so after 60 seconds idle it is gone, `verifyAccess` sees it as invalid, and clears both cookies. The refresh token is only used in the last 10 seconds before expiry. It should issue a new access token whenever the access token is missing or expired and the refresh token is valid.
- [ ] B7 **`refresh.php` is broken.** Unfinished code that reads the wrong cookie, uses a different token format, and sends an HTML comment before the JSON.

## Security

- [ ] S1 **Signing secret is hard-coded** (`'your-secret-key'` in `_auth.php` and `refresh.php`). Move it to `config.ini`; refuse to start without one.
- [ ] S2 **Access token lifetime is a 60-second test value.** Move both lifetimes to `config.ini`; default access to 15 minutes.
- [ ] S3 **Token signatures compared with `!==`.** Use `hash_equals`.
- [ ] S4 **Passwords are trimmed** before hashing and verifying (server and client). Never change a password.
- [ ] S5 **Setup and include files are reachable by URL.** `/api/_setup.php` and `/api/auth/_auth.php` are in the web root, and `index.html` links to setup. Fixed by C1.
- [ ] S6 **Database error text is sent to the client** (`'Database Error: ' . $e->getMessage()`). Log it; return a generic message.
- [ ] S7 **Cookies have no `SameSite`.** Set `SameSite=Lax` via the `setcookie` options array.
- [ ] S8 **Endpoints don't check the HTTP method.** `login.php` and `register.php` accept `GET`; logout is a plain form `POST` with no `Content-Type` check.

## Decisions

- [ ] D1 **Public pages.** One landing page with pricing and sign-up, or separate pricing and feature pages with a navbar? Outline the public pages.
- [x] D2 **Authentication method.** Email + password, with stateless JWT access and refresh tokens. See `design.md`.
- [ ] D3 **Auto logout.** Do we need client-side auto logout? Without it, client code is much simpler.
- [ ] D4 **Product name and icon.** "Liberty Bell" is a working name.

## Features

### v0.1: base + account creation
The goal of this version is a basic landing page and account creation. Logging in with the new account comes in v0.2.

- [ ] F1 Convert `index.html` to a landing page (per D1).
- [ ] F2 Navigation and placeholder pages for the public pages (per D1).
- [x] F3 Account creation page (`register.html`).
- [ ] F4 Account creation creates the organization's database (today `_setup.php` is run by hand).
- [ ] F5 Logout from the home page: `home.js` `logout()` is an empty stub; the page uses a form post instead. Pick one.

### v0.2: authentication
The goal of this version is to move login and authentication onto the new account system and its per-account databases.

- [ ] F6 Client-side token refresh (see B6).
- [ ] F7 Client-side auto logout (per D3).
- [ ] F8 Account number in the token.
- [ ] F9 Open the account's SQLite database from the token's account number.

### v0.3: administration
The goal of this version is the admin pages for employees and other settings.

- [ ] F10 Create, edit, and disable employees.
- [ ] F11 Roles (admin, employee) enforced by the API.
- [ ] F12 Billing codes and customers.

### v0.4: time entry
The goal of this version is the page where employees log in and log time.

- [ ] F13 Time entry page: add, edit, and delete own entries.
- [ ] F14 Auto-lock entries older than the configured number of days.

### v0.5: UI polish
The goal of this version is to make the UI nicer.

- [ ] F15 Product name and icon (per D4).
- [ ] F16 Shared header and navigation on every logged-in page.
- [ ] F17 Errors shown in the page instead of `alert()`.

### v0.6: reporting
The goal of this version is the reporting system.

- [ ] F18 Reports by employee, billing code, customer, and date range.
- [ ] F19 CSV export.

### v0.7: cloud hosting testing
The goal of this version is to host the project on a free cloud host for testing.

- [ ] F20 Pick a host that runs PHP with SQLite and persistent disk.
- [ ] F21 Production config: HTTPS, `display_errors=0`, logs, backups of `data/`.

## Chores

- [ ] C1 **Standard layout.** `src/` becomes `public/` (pages, `css/`, `js/`, `api/`) plus `lib/`, `config/`, `data/`. `simple.css` moves to `public/css/vendor/`.
- [ ] C2 **Config file.** `config/config.ini` (secret, token lifetimes, data path) and a committed `config.example.ini`. Data defaults to `data/`, so no more `sudo` and no OS-specific paths in `_global.php`.
- [ ] C3 **`lib/db.php`** on PDO with exceptions on, and schema files in `lib/schema/` applied by `PRAGMA user_version`. Replaces `_setup.php`.
- [ ] C4 **`lib/api.php`**: method check, JSON input, `apiRespond` / `apiRespondError` with real status codes, one exception handler.
- [ ] C5 **`lib/log.php`**, writing to `data/logs/`. Replace `error_log`.
- [ ] C6 **PHP standard pass**: `declare(strict_types=1)`, types on every function, `const` instead of `define`, `__DIR__` includes, no closing `?>`, module-prefixed names (`authBuildToken`), and merge the duplicated access/refresh token functions.
- [ ] C7 **JS standard pass**: shared `common.js` (validation, `apiPost`), `defer` scripts in `<head>`, `lang` and viewport meta on every page.
- [ ] C8 **Remove `src/archive/nginx.conf`.**
- [x] C9 **`.gitignore`** for `data/`, `config/config.ini`, and `docs/downloaded/`.
- [ ] C10 **`CLAUDE.md`** pointing at the web standards and this file.
- [ ] C11 **Update `simple.css`.** Our copy is an old version and differs a lot from upstream (`docs/downloaded/simple-css/simple.css`). Add its MIT `LICENSE` next to it when it moves to `css/vendor/`.
