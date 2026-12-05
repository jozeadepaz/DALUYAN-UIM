# DALUYAN Setup and Deployment

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mysqli`, `intl`, `mbstring`, `fileinfo`, JSON, and sessions.
- Composer 2, an HTTPS-enabled Apache deployment with `mod_rewrite` and `mod_headers`, and writable `writable/` storage.
- MySQL 8+ or compatible MariaDB.
- Serve through PHP; database-backed features do not work when opening HTML files with `file://`.

## Database and local setup

Import [schema.sql](schema.sql) using phpMyAdmin or the MySQL CLI for a fresh database. It creates the database, tables, committees, roles, and permissions. If the database already exists, back it up and run the applicable SQL migrations rather than re-importing the schema. Existing installations must run [2026-12-05-ssc-directory-profile.sql](migrations/2026-12-05-ssc-directory-profile.sql) to add roster ordering and synchronize the 2026–2027 directory; installations created before the DTN workflow update must also run [2026-12-05-dtn-request-workflow.sql](migrations/2026-12-05-dtn-request-workflow.sql). The schedule table (`duty_events`) remains separate from individual activity records (`duty_event_logs`). Ensure the PHP configuration used by the web server enables `pdo_mysql`.

Create a dedicated database user with a unique password:

```sql
CREATE USER 'daluyan_app'@'localhost' IDENTIFIED BY '<set-a-unique-strong-password>';
GRANT SELECT, INSERT, UPDATE, DELETE ON daluyan_uim.* TO 'daluyan_app'@'localhost';
```

Copy `.env.example` to `.env` for local use and replace the credentials. Production should supply these values through its process environment or a protected environment file:

```powershell
$env:CI_ENVIRONMENT = 'development'
$env:CI_BASE_URL = 'http://localhost:8080/'
$env:DALUYAN_DSN = 'mysql:host=127.0.0.1;dbname=daluyan_uim;charset=utf8mb4'
$env:DALUYAN_DB_USER = 'daluyan_app'
$env:DALUYAN_DB_PASSWORD = 'Daluyan'
$env:DALUYAN_MAIL_FROM = 'no-reply@example.edu.ph'
php seed-database.php
php spark serve
```

Visit the URL printed by `spark serve`. The built-in PHP server is for local development only; deploy behind an HTTPS-enabled web server.
DTN confirmation, release, and rejection messages use PHP's `mail()` and require a working server mail transport plus a valid `DALUYAN_MAIL_FROM`. If email sending is not configured or fails, the request/review decision remains saved and the DTN review page exposes a retry action. The existing sign-in flow validates active, pre-provisioned university-domain accounts; Google Workspace OAuth is not currently integrated.

The seed command creates or updates the public roster fields and committee assignments from `data/seed.json` and can be safely rerun. Existing authorization roles, password hashes, and account-active states are preserved; newly created accounts are inactive and have no password. Only position, name, committee, and university email from the profile are included. Attendance, DTN, and leave records start empty.

## Accounts and access

Accounts use the roster’s `@g.batstate-u.edu.ph` addresses and remain inactive until provisioned. Set a pending account’s password in PowerShell without placing it in command history:

```powershell
$secure = Read-Host "Account password" -AsSecureString
$pointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
$env:DALUYAN_USER_PASSWORD = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($pointer)
php manage-user.php set-password "user@g.batstate-u.edu.ph"
Remove-Item Env:DALUYAN_USER_PASSWORD
[Runtime.InteropServices.Marshal]::ZeroFreeBSTR($pointer)
```

Passwords must be 12–72 bytes. Use `manage-user.php reset-password <email>` to reset an account, `manage-user.php add <email> <name> <adviser|executive>` to add an adviser or executive, or `manage-user.php add <email> <name> officer <committee>` to add an officer (`CommAIRS`, `CommCREL`, `CommFIMA`, `CommPROL`, or `Executives`). Use `manage-user.php disable <email>` to revoke access. Provisioning is CLI-only; password reset email and an admin UI are not available.

After login, members land on `my-dashboard.php`; advisers and executives land on `executive-dashboard.php`. The executive dashboard provides a concise overview and separate pages for DTN requests, attendance, committee rosters, event scheduling, attendance reports and CSV export, pending attendance approvals, leave of absence, recent records, and mechanism tools. Committee rosters show all directory-visible members, including inactive accounts, to advisers and executives; other dashboard records remain subject to the signed-in user's access scope. Events can be created or edited with a date and venue; existing event assignments are retained, and an event is marked active on its scheduled date. Attendance totals reflect checked-in and completed records:

- Members see their own attendance and DTN requests.
- Heads, co-heads, and executives see records for their assigned committee(s).
- The adviser sees all records.
- CommAIRS accounts can see all DTN requests and CommAIRS duty/leave records, and submit duty or leave requests for active CommAIRS members, including facilitating officers. DTN requests start pending; an adviser, executive, Secretary General, Deputy Secretary General, or CommAIRS Head can release or reject a request. A DTN is assigned only on release, and the requestor is emailed the assigned number and Secretariat remarks. Duty entries remain pending until an adviser or executive approves them from the executive dashboard; rejected entries are not added to attendance records.

The DTN request form requires privacy consent and validates the requestor classification, applicable position, document type, project title, and purpose. The confirmation email is sent after submission; notification failures are visible and can be retried from the review queue. These scopes are enforced by the API. Members submit only their own records; on-behalf actions are limited to the assigned committees. Login uses university-email validation, PHP sessions, and CSRF protection. Failed attempts are recorded, but login throttling is disabled. Council services and the dashboard require an active signed-in account; the landing page and directory are public to logged-out visitors, while signed-in users are redirected from the landing page to their dashboard.

## Deployment

The included `.htaccess` is an Apache 2.4 baseline: it disables directory listings, blocks sensitive files and paths, rejects `TRACE`, and adds security headers. Apache deployments need `mod_rewrite`, `mod_headers`, and suitable `AllowOverride` settings. Nginx and managed PHP hosts ignore `.htaccess`; configure and verify equivalent restrictions and headers there.

1. Run `composer install --no-dev --classmap-authoritative` during deployment. Set the web document root to `public/`; keep the project root, `app/`, `vendor/`, and `writable/` outside the web root. If the host requires a root document, the root `.htaccess` forwards requests into `public/` and denies sensitive directories.
2. Import the base schema, create the restricted database user, and configure `CI_ENVIRONMENT=production`, `CI_BASE_URL`, `DALUYAN_DSN`, `DALUYAN_DB_USER`, `DALUYAN_DB_PASSWORD`, and `DALUYAN_MAIL_FROM` as protected server environment values.
3. Run `php spark migrate` to create the fund request table and apply future CI4 migrations. Run `php seed-database.php` and provision accounts with `manage-user.php` from the project root on the server.
4. Ensure `writable/` is writable by the PHP worker. Fund request PDFs and signatures are stored there, outside the document root; retrieve them through the authenticated review route. Configure PHP `upload_max_filesize` to at least 100 MB and `post_max_size` above 110 MB. Require HTTPS, disable PHP error display, and enable server-side error logging. Configure PHP to recognize HTTPS so secure session cookies work.
5. On staging, verify protected-page redirects, role-specific record visibility, CommAIRS submission scopes and duty confirmation, CSRF rejection, and database backup/restore before accepting real records.

## Notes and validation

The sample Week 8 report data is demo-only and excluded from live totals. Live compliance is not calculated until attendance expectations are defined.

The current workspace has PHP 8.4.27 but no `pdo_mysql` extension or configured database, so database integration and authenticated flows must be tested against staging. The hosting provider is not yet selected. Attendance uses server timestamps.
