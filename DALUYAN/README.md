# DALUYAN Setup and Deployment

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mysqli`, `intl`, `mbstring`, `fileinfo`, JSON, and sessions.
- Composer 2, an HTTPS-enabled Apache deployment with `mod_rewrite` and `mod_headers`, and writable `writable/` storage.
- MySQL 8+ or compatible MariaDB.
- Serve through PHP; database-backed features do not work when opening HTML files with `file://`.

## Database and local setup

Import [schema.sql](schema.sql) using phpMyAdmin or the MySQL CLI for a fresh database. It creates the database, tables, committees, roles, and permissions. If the database already exists, back it up and run the missing SQL migrations rather than re-importing the schema. Apply the files in `migrations/` once, in filename order: the ones that add columns cannot be applied twice, while the data-only ones (directory alignment, oversight approvals, events permission) are written as upserts and can be re-run safely.

1. [2026-12-05-dtn-request-workflow.sql](migrations/2026-12-05-dtn-request-workflow.sql) — adds the DTN request workflow: request table, committee linkage, document types, and the permissions that gate submission and review.
2. [2026-12-05-ssc-directory-profile.sql](migrations/2026-12-05-ssc-directory-profile.sql) — adds roster ordering and synchronizes the 2026–2027 officer directory.
3. [2026-12-06-fund-requests.sql](migrations/2026-12-06-fund-requests.sql) — creates `fund_requests` (resolution PDF and e-signature file names, amount, project head, review decision, email delivery state) with its unique request code and status indexes.
4. [2026-12-06-leave-review.sql](migrations/2026-12-06-leave-review.sql) — records who decided a leave request, when, and why, so reviewed leave can be archived; adds the `leave.review` and `leave.review_committee` permissions.
5. [2026-12-06-oversight-approvals.sql](migrations/2026-12-06-oversight-approvals.sql) — keeps the permission matrix in step with the runtime rule that the adviser and higher executives approve council-wide.
6. [2026-12-06-align-officer-directory.sql](migrations/2026-12-06-align-officer-directory.sql) — restores the official committee titles, tag colours, and icons that the directory, activation tab, and DTN/leave pickers all read.
7. [2026-12-07-attendance-manage-events.sql](migrations/2026-12-07-attendance-manage-events.sql) — restores `attendance.manage_events` for the adviser, higher executives, and executive board officers; without it, creating, editing, or importing events is rejected.
8. [2026-12-07-ssc-directory-profile-sync.sql](migrations/2026-12-07-ssc-directory-profile-sync.sql) — carries the 2026–2027 directory corrections (officer 41 mailbox, canonical `profile-2026-27-*` keys, `Co-Head` label) and re-asserts the 74-officer roster.
9. [2026-12-08-account-password-view.sql](migrations/2026-12-08-account-password-view.sql) — adds `users.password_issued`, the sealed copy of the last password set from the Activation tab or the CLI, so the edit dialog can show the current credential. Running it without a key in `DALUYAN_PASSWORD_KEY` leaves the column empty and the dialog simply asks for a new password.

The schedule table (`duty_events`) remains separate from individual activity records (`duty_event_logs`). The two CI4 migrations in `app/Database/Migrations/` (`AddFundRequests`, `AddLeaveReview`) cover the same fund request and leave review changes for installations that deploy with `php spark migrate` instead of the SQL files; run one route or the other, not both. Ensure the PHP configuration used by the web server enables `pdo_mysql`. Excel templates are generated in the browser, so the server needs no zip extension.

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
$env:DALUYAN_DB_PASSWORD = 'DaluyanApp2026'
$env:DALUYAN_MAIL_FROM = 'no-reply@example.edu.ph'
$env:DALUYAN_PASSWORD_KEY = '<64 hex characters; php -r "echo bin2hex(random_bytes(32));">'
php seed-database.php
php spark serve
```

Visit the URL printed by `spark serve`. The built-in PHP server is for local development only; deploy behind an HTTPS-enabled web server.
DTN release and rejection messages use PHP's `mail()` and require a working server mail transport plus a valid `DALUYAN_MAIL_FROM`. If email sending is not configured or fails, the request/review decision remains saved and the archive exposes a retry action. The existing sign-in flow validates active, pre-provisioned university-domain accounts; Google Workspace OAuth is not currently integrated.

The seed command creates or updates the public roster fields and committee assignments from `data/seed.json` and can be safely rerun. Existing authorization roles, password hashes, and account-active states are preserved; newly created accounts are inactive and have no password. Only position, name, committee, and university email from the profile are included. Attendance, DTN, leave, and fund request records start empty.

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

Passwords must be 12–72 bytes. Use `manage-user.php reset-password <email>` to reset an account, `manage-user.php add <email> <name> <adviser|executive>` to add an adviser or executive, or `manage-user.php add <email> <name> officer <committee>` to add an officer (`CommAIRS`, `CommCREL`, `CommFIMA`, `CommPROL`, or `Executives`). Use `manage-user.php disable <email>` to revoke access. The same provisioning is available in the workspace: the adviser and higher executives add accounts, rewrite a profile, and set a new password from the Activation tab, so no password reset email is needed.

After login, members land on `my-dashboard`; advisers and executives land on `executive/dashboard`. The executive sidebar runs Dashboard, Document tracking number requests, Fund requests, Attendance (a group holding Events, Reports & export, Pending approvals, and Leave of absence), Activation, Recent records, and Archive. Fund requests is hidden from accounts that cannot review funds, so a CommFIMA-only reviewer sees that single entry. Both dashboards carry a Mechanism tools panel — Request DTN, Time in, Time out, File leave, and Submit fund request — and every mechanism form opens as a dialog on the page instead of sending the officer to a separate mechanism page; `?tool=dtn`, `?tool=duty`, `?tool=leave`, `?tool=fund`, and `?import=dtn` open the matching dialog directly, which is how Council services and the review queues link to them. Excel imports open the same way from the DTN tab, the attendance queues, and the dashboard's import row. The overview page reports the records logged in the selected period across attendance, DTN, and leave — totals, an activity trend, per-committee participation, and upcoming events — plus the pending actions and latest activity. The Activation tab lists every council account with its committee, role, and access status; the adviser and the higher executives can activate or inactivate an account with one button, add an account, or open a row's profile to correct the name, university email, role, position, or committee and to set a new password. The dialog opens on the account's current password, masked, so the eye toggle can reveal it for sharing and typing over it replaces it; an account whose credential predates the password view opens with an empty field until a new password is set. The role and email of the account making the change stay locked there, and other workspace users see the status read-only. Other dashboard records remain subject to the signed-in user's access scope. Events can be created, edited, or imported from a workbook with a date and venue; existing event assignments are retained, and an event is marked active on its scheduled date. Duty attendance is a two-button punch. Time in reads the events running at that moment: with one event running (or none, which is logged as normal duty at the SSC Office) the click records straight away, while simultaneous events ask the officer to tick the ones they are on. Time out first checks the clock state and closes the open shift in one click, reusing that shift's event name and venue, so an officer who has not timed in yet is told so instead of filing an entry. Both punches stay pending until an adviser or an executive approves them. Attendance totals reflect checked-in and completed records:

Both dashboards adapt to phone screens: at 900 px and below the sidebar becomes a drawer that scrolls its own list, the header folds its actions to icons, the workspace stops scrolling behind the open drawer, and dialogs scroll inside the screen. Heights follow the browser toolbar through dynamic viewport units, so an Android Chrome session keeps every queue and form reachable with a thumb.

Actions refresh the page once the server has saved them. Filing a DTN, duty punch, or leave request from the Mechanism tools panel, importing a workbook, releasing or rejecting a DTN, approving or rejecting attendance, saving or importing an event, and adding, editing, removing, or activating an account all reload the dashboard instead of patching the DOM, so queues, totals, and sidebar badges always match the stored state. The reload is a normal page load with the confirmation message shown in a status strip and the previous scroll position restored, and a failed action stays on the page with its error so nothing typed is lost.

- Members see their own attendance and DTN requests.
- Heads, co-heads, and executives see records for their assigned committee(s).
- The adviser sees all records.
- CommAIRS accounts can see all DTN requests and CommAIRS duty/leave records, and submit duty or leave requests for active CommAIRS members, including facilitating officers. DTN requests start pending; an adviser, executive, Secretary General, Deputy Secretary General, or CommAIRS Head can release or reject a request. A DTN is assigned only on release, and the requestor is emailed the assigned number and Secretariat remarks. Duty entries remain pending until an adviser or executive approves them from the executive dashboard; rejected entries are not added to attendance records.

The DTN request form requires privacy consent and validates the requestor classification, applicable position, document type, project title, and purpose. Filing a request does not send an email; only the release or rejection decision notifies the requestor, and a failed send can be retried from the archive. These scopes are enforced by the API. Members submit only their own records; on-behalf actions are limited to the assigned committees. Login uses university-email validation, PHP sessions, and CSRF protection. Failed attempts are recorded, but login throttling is disabled. Council services and the dashboard require an active signed-in account; the landing page and directory are public to logged-out visitors, while signed-in users are redirected from the landing page to their dashboard.

Fund requests are filed from the Mechanism tools panel: the dialog takes the event name, complete event name, project head name and position, the total amount, an approved resolution PDF (up to 100 MB), an e-signature (PNG, JPG, or WEBP up to 10 MB), and privacy consent. The signed-in university email is recorded automatically. Each submission gets an `SSC-FRQ-YYYYMMDD-XXXX` code and a confirmation email; files are stored in `writable/uploads/fund-requests/` and are only reachable through the authenticated review routes. The queue belongs to CommFIMA; the adviser, higher executives, and executive board officers (including the Finance and Deputy Finance Officers) can review it too. A request is either released or rejected, and rejection requires remarks. Every decision stores the reviewer, the timestamp, and the remarks, and emails the submitter — a failed send can be retried from the queue without touching the decision. Reviewed requests are not repeated in any queue.

Leave requests follow the same shape: `leave.review` decides council-wide and `leave.review_committee` decides inside the reviewer's own committees, with the reviewer, timestamp, and remarks stored on the decision.

## Archives

Once a DTN request, duty entry, leave request, or fund request is decided, it leaves the review queues and is filed in Archive with its reference, approver, decision timestamp, and remarks. The dashboard's latest activity panel is the only other place a decided record appears; its Approver column, which lists the approver and the decision time, is rendered only for advisers and higher executives.

## Excel imports

Every mechanism accepts a workbook that mirrors the same validation as its form: `.xlsx` or `.xls`, up to 5 MB, header row on the first worksheet, up to 100 data rows. The file is parsed in the browser and the whole import is validated before anything is saved, so a single bad cell rejects the file rather than half-filling the database. Imports resolve an account by email and only require that the account exists in the council database, so inactive accounts can still receive historical records. Download the matching template from the import dialog; copies live in `files/`:

- DTN requests — `requestorName`, `classification`, `position`, `requesterEmail`, `privacyConsent`, `documentType`, `projectTitle`, `purpose`. Imported requests enter the pending queue: no number is assigned and no requestor email is sent.
- Duty entries — `officerEmail`, `event`, `venue`, `action`, `approvalStatus`, `createdAt`. Approved rows are written into attendance records.
- Leave requests — `officerEmail`, `committee`, `startDate`, `endDate`, `reason`, `status`.
- Events — `eventName`, `eventDate`, `venue`. Re-importing an existing event refreshes its schedule instead of duplicating it.
- Fund requests — `submittedAt` (optional, defaults to the import time), `submitterEmail`, `totalAmount`, `eventName`, `completeEventName`, `projectHeadName`, `projectHeadPosition`, `resolutionFile`, `esignatureFile`. `resolutionFile` names a `.pdf` and `esignatureFile` a `.png`, `.jpg`, `.webp`, or signed `.pdf`; give bare file names only. Imported requests enter the review queue as pending, no notification email is sent, and a request already on file for the same submitter and event is skipped and reported.

Templates are [daluyan-dtn-import-template.xlsx](files/daluyan-dtn-import-template.xlsx), [daluyan-duty-import-template.xlsx](files/daluyan-duty-import-template.xlsx), [daluyan-leave-import-template.xlsx](files/daluyan-leave-import-template.xlsx), [daluyan-events-import-template.xlsx](files/daluyan-events-import-template.xlsx), and [daluyan-fund-requests-import-template.xlsx](files/daluyan-fund-requests-import-template.xlsx). [daluyan-fund-requests-2026-2027.xlsx](files/daluyan-fund-requests-2026-2027.xlsx) is the validated 2026–2027 fund request list already converted to the import format. Importing records only fills the database; place the corresponding files in `writable/uploads/fund-requests/` (or let officers upload them) so reviewer links resolve.

## Deployment

The included `.htaccess` is an Apache 2.4 baseline: it disables directory listings, blocks sensitive files and paths, rejects `TRACE`, and adds security headers. Apache deployments need `mod_rewrite`, `mod_headers`, and suitable `AllowOverride` settings. Nginx and managed PHP hosts ignore `.htaccess`; configure and verify equivalent restrictions and headers there.

1. Run `composer install --no-dev --classmap-authoritative` during deployment. Set the web document root to `public/`; keep the project root, `app/`, `vendor/`, and `writable/` outside the web root. If the host requires a root document, the root `.htaccess` forwards requests into `public/` and denies sensitive directories.
2. Import the base schema, create the restricted database user, and configure `CI_ENVIRONMENT=production`, `CI_BASE_URL`, `DALUYAN_DSN`, `DALUYAN_DB_USER`, `DALUYAN_DB_PASSWORD`, and `DALUYAN_MAIL_FROM` as protected server environment values.
3. Apply the migrations from `migrations/` in filename order, or run `php spark migrate` for the CI4 equivalents of the fund request and leave review changes. Run `php seed-database.php` and provision accounts with `manage-user.php` from the project root on the server.
4. Ensure `writable/` is writable by the PHP worker. Fund request PDFs and signatures are stored under `writable/uploads/fund-requests/`, outside the document root; retrieve them through the authenticated review route. The repository keeps `writable/session/` and the `writable/uploads/` folders with a `.gitkeep` marker, so a fresh clone or a download from GitHub already contains every path the app writes to, while the sessions, logs, debugbar traces, and uploaded files themselves stay untracked. Configure PHP `upload_max_filesize` to at least 100 MB and `post_max_size` above 110 MB. Require HTTPS, disable PHP error display, and enable server-side error logging. Configure PHP to recognize HTTPS so secure session cookies work.
5. On staging, verify protected-page redirects, role-specific record visibility, CommAIRS submission scopes and duty confirmation, the fund request queue and archive, CSRF rejection, and database backup/restore before accepting real records. Also confirm that a fund request whose attachments were imported but not yet copied into `writable/uploads/fund-requests/` reports a missing file instead of leaking a path.

## Notes and validation

This workspace runs PHP 8.5 (CLI, with `pdo_mysql`, `mysqli`, `intl`, `mbstring`, and `fileinfo`) against a local MySQL database, and the flows were exercised through `php spark serve --port 8080`. Deploy against staging before accepting real records. Attendance and review decisions use server timestamps. Fund request e-signatures are stored as uploaded; a signed PDF is served as a download rather than rendered inline.

Excel parsing runs in the browser and the pages load SheetJS from `cdn.sheetjs.com`. On a network that blocks that host, the worksheet is never read and both the import and template buttons report that Excel support is unavailable; the rest of each page keeps working.
