# Third-party reference documents

Other people's documents, kept in `docs/downloaded/` and never committed. Fetch them with:

```
powershell -ExecutionPolicy Bypass -File docs\download.ps1
```

Paths below are relative to `docs/downloaded/`. Gathered 2026-10-19.

## Where to look for what

| Question | Go to |
|---|---|
| PHP formatting and naming (our base for `php.md`) | `php-fig/psr-1.md`, `psr-12.md`; `per-coding-style.md` is PSR-12's successor |
| JS, HTML, CSS style (our base for `javascript.md`, `html.md`) | `mdn/javascript-style.md`, `html-style.md`, `css-style.md` |
| JWT format, claims (`sub`, `exp`), validation rules | `rfc/rfc7519.txt` (JWT), `rfc7515.txt` (JWS signatures), `rfc8725.txt` (JWT best practices) |
| JWT pitfalls: alg confusion, token storage, revocation | `owasp/jwt.md` |
| base64url encoding used in tokens | `rfc/rfc4648.txt` section 5 |
| Cookie attributes (`HttpOnly`, `Secure`, `Path`, expiry) | `rfc/rfc6265.txt`; PHP side in `php/setcookie.html` |
| `SameSite` and CSRF | `owasp/csrf-prevention.md` |
| Password rules, hashing (bcrypt / argon2) | `owasp/password-storage.md`, `authentication.md`; `php/password-hash.html`, `password-verify.html` |
| Login, logout, session timeouts, auto logout (D3) | `owasp/session-management.md`, `authentication.md` |
| Constant-time token compare, HMAC, random ids | `php/hash-equals.html`, `hash-hmac.html`, `random-bytes.html` |
| HTTP methods and status codes for the API | `rfc/rfc9110.txt` sections 9 (methods) and 15 (status codes) |
| Escaping output, `textContent` vs `innerHTML` | `owasp/xss-prevention.md` |
| Prepared statements | `owasp/query-parameterization.md`; `php/pdo-prepared-statements.html` |
| Server-side validation | `owasp/input-validation.md` |
| What to show users vs log on errors | `owasp/error-handling.md`, `logging.md` |
| `php.ini` hardening for production (v0.7) | `owasp/php-configuration.md` |
| One database per organization (F8, F9) | `owasp/multi-tenant-security.md` |
| PDO with SQLite: DSN, connecting | `php/pdo-construct.html`, `pdo-sqlite.html` |
| SQLite types, dates, `user_version`, `foreign_keys`, WAL | `sqlite/datatype3.html`, `lang_datefunc.html`, `pragma.html`, `foreignkeys.html`, `wal.html` |
| Is SQLite enough for a hosted site? | `sqlite/whentouse.html` |
| Timestamps as UTC ISO 8601 text | `rfc/rfc3339.txt`; `sqlite/lang_datefunc.html` |
| Config file reading | `php/parse-ini-file.html` |
| `declare(strict_types=1)` and type declarations | `php/type-declarations.html` |
| Dev server (`php -S`, `-t public`, router scripts) | `php/built-in-web-server.html` |
| What the classless stylesheet styles out of the box | `simple-css/demo.html` (open in a browser); upstream `simple.css` to compare with ours (C11) |

## Files

### php-fig/
- `psr-1.md` Basic coding standard · `psr-12.md` Extended coding style · `per-coding-style.md` PER Coding Style (current successor to PSR-12)

### mdn/
- `javascript-style.md`, `html-style.md`, `css-style.md` MDN code style guidelines (Markdown source from mdn/content)

### owasp/ (OWASP Cheat Sheet Series, Markdown source)
- `password-storage.md` · `authentication.md` · `session-management.md` · `jwt.md`
- `csrf-prevention.md` · `xss-prevention.md` · `query-parameterization.md` · `input-validation.md`
- `error-handling.md` · `logging.md` · `php-configuration.md` · `multi-tenant-security.md`

### rfc/
- `rfc7519` JWT · `rfc7515` JWS · `rfc8725` JWT best current practices · `rfc4648` base64 / base64url
- `rfc6265` HTTP cookies · `rfc9110` HTTP semantics · `rfc3339` date and time format

### sqlite/ (pages from sqlite.org)
- `datatype3` types and affinity · `lang_datefunc` date and time functions · `lang_createtable` · `lang_upsert`
- `foreignkeys` · `pragma` (`user_version`, `foreign_keys`, `journal_mode`) · `wal` · `whentouse`

### php/ (pages from the PHP manual)
- PDO: `pdo-construct`, `pdo-sqlite`, `pdo-prepared-statements`
- Security: `password-hash`, `password-verify`, `hash-equals`, `hash-hmac`, `random-bytes`, `setcookie`
- Language and runtime: `type-declarations`, `parse-ini-file`, `built-in-web-server`

### simple-css/
- `demo.html` the upstream demo page · `simple.css` current upstream version · `LICENSE` (MIT; keep with the vendored copy)
