# Design Document

## Overview

This design covers two parallel workstreams that ship together: completing the CodeIgniter 4 integration and eliminating CSS/PHP redundancies (Requirements 1–3), and adding the Fund Request module (Requirements 4–9). Both share the same application shell, database connection layer, and design system.

**Key decisions:**
- The existing `database.php` is preserved entirely. CI4 controllers call it via `loadDaluyanDb()` in `BaseController` — no rewrite of business logic.
- `brand.css` becomes the single source of truth for all reusable component classes. Each view carries only genuinely page-specific styles in its own `<style>` block.
- The fund request feature follows the DTN pattern already established in the codebase: a `daluyan_*` function in `database.php`, a CI4 API method in `Api.php`, a review view extending `layouts/dashboard`, and email via PHP `mail()` with retry on failure.
- File uploads are stored server-side in `writable/uploads/fund-requests/` with a randomised filename; the original name and MIME type are stored in the database row.
- PDF export uses an HTML print view — no external PDF library dependency. This matches the no-library constraint in Requirement 8.3.

---

## Architecture

```mermaid
graph TD
    Browser -->|HTTP| PublicIndex["public/index.php<br>(CI4 front controller)"]
    PublicIndex --> Router["app/Config/Routes.php"]
    Router -->|filter: auth| Dashboard["Dashboard controller"]
    Router -->|filter: executive| Executive["Executive controller"]
    Router --> Home["Home controller"]
    Router --> Auth["Auth controller"]
    Router --> Api["Api controller"]
    Dashboard --> ViewMyDashboard["views/pages/my_dashboard.php"]
    Executive --> LayoutDashboard["views/layouts/dashboard.php"]
    LayoutDashboard --> ExecutiveViews["views/executive/*.php"]
    Home --> LayoutMain["views/layouts/main.php"]
    Api --> DatabasePhp["database.php<br>(all business logic)"]
    Executive --> DatabasePhp
    Dashboard --> DatabasePhp
    Auth --> DatabasePhp
    DatabasePhp --> MySQL["MySQL — daluyan_uim"]
    MySQL --> FundRequests["fund_requests table"]
    MySQL --> ExistingTables["users, dtn_requests,<br>attendance_records, ..."]
```

**Request lifecycle (production):**
1. Apache rewrites all requests to `public/index.php` via the root `.htaccess` → `public/.htaccess`.
2. CI4 router matches the URI, applies filters (`auth`, `executive`, `csrf`), and dispatches to a controller.
3. The controller calls `loadDaluyanDb()` once per process, then calls the appropriate `daluyan_*` function.
4. Views extend a layout and define their `content` section; the layout links `brand.css` and injects the shared shell.

**Dev server:**
```
php -S 127.0.0.1:8080 -t public
```

---

## Components and Interfaces

### 1. public/index.php — CI4 front controller

Standard CI4 bootstrap. Sets `FCPATH`, loads `vendor/autoload.php`, defines environment constants, and calls `$app->run()`. Path constants are adjusted to point one level up from `public/`.

### 2. app/Config/App.php

Extends `CodeIgniter\Config\App`. Reads `CI_BASE_URL` from `getenv()`, defaults to `http://localhost:8080/`. Sets `$appTimezone = 'Asia/Manila'`.

### 3. app/Config/Database.php

Extends `CodeIgniter\Database\Config`. The `$default` group reads from env vars:

| Config key | Env var |
|---|---|
| `hostname` | `DALUYAN_DB_HOST` → default `127.0.0.1` |
| `username` | `DALUYAN_DB_USER` |
| `password` | `DALUYAN_DB_PASSWORD` |
| `database` | `DALUYAN_DB_NAME` → default `daluyan_uim` |
| `port` | `3306` |
| `DBDriver` | `MySQLi` |
| `charset` | `utf8mb4` |

### 4. app/Config/Session.php

`$driver = FileHandler`, `$cookieName = 'daluyan_session'`, `$expiration = 0` (browser session), `$savePath = WRITEPATH . 'session'`.

### 5. app/Config/Security.php

`$csrfProtection = 'session'`, `$tokenName = 'csrf_token'`, `$headerName = 'X-CSRF-Token'`, `$redirect = false`.

### 6. app/Config/Filters.php

Registers `auth` → `AuthFilter`, `executive` → `ExecutiveFilter`. Global `before`: CSRF on all routes except `api/login`.

### 7. Filters

**AuthFilter** — checks `session()->get('user')`; redirects to `/login` if absent.

**ExecutiveFilter** — checks user role is `adviser` or `executive`; redirects to `/my-dashboard` otherwise.

### 8. BaseController

`loadDaluyanDb()` — `require_once ROOTPATH . 'database.php'` guarded by a static flag. Called in `initController()` for `Api`, or on-demand in page controllers.

`currentUser()` — returns `session()->get('user') ?: null`.

### 9. Controllers

| Controller | Methods | Notes |
|---|---|---|
| `Home` | `index`, `councilServices`, `mechanismTools` | `mechanismTools` renders `pages/mechanism_tools` view |
| `Auth` | `loginPage`, `login`, `logout` | login POST calls `daluyan_find_user_by_email` / `password_verify` |
| `Dashboard` | `index` | Renders `pages/my_dashboard`, passes `$user` and `$csrfToken` |
| `Executive` | `dashboard`, `dtn`, `approvals`, `attendance`, `events`, `reports`, `committees`, `leave`, `records`, `tools`, **`fundRequests`**, **`fundRequestExport`** | Each calls `dashboardView()` helper |
| `Api` | All existing actions + **`fundRequest`**, **`fundRequestReview`**, **`fundRequestNotify`**, **`fundRequestFile`** | Thin wrappers delegating to `database.php` |

### 10. app/Config/Routes.php — additions

```php
// Fund request API
$routes->post('api/fund-request',        'Api::fundRequest');
$routes->post('api/fund-request-review', 'Api::fundRequestReview');
$routes->post('api/fund-request-notify', 'Api::fundRequestNotify');
$routes->get('api/fund-request-file/(:num)', 'Api::fundRequestFile/$1');

// Fund request executive pages
// (inside the existing executive group with executive filter)
$routes->get('executive/fund-requests',          'Executive::fundRequests');
$routes->get('executive/fund-requests/(:num)',   'Executive::fundRequestExport/$1');
```

---

## Views

### Layout: app/Views/layouts/dashboard.php ✅ (exists)

Already complete. The sidebar `$navigation` array and `$attendancePages` are built in this layout. The Fund Request sidebar entry is added here by extending the `$navigation` array with:

```php
['fund-requests', 'executive/fund-requests', 'Fund requests', 'fa-sack-dollar', 'sidebar-fund-count'],
```

inserted after the `leave` entry.

### Layout: app/Views/layouts/main.php ✅ (exists)

Already complete. Used by home, login, council services, and mechanism tools pages.

### Missing executive views to create

| View file | Page key | Description |
|---|---|---|
| `executive/leave.php` | `leave` | Leave request register — ported from `executive-leave.php` |
| `executive/records.php` | `records` | Activity register — ported from `executive-records.php` |
| `executive/tools.php` | `tools` | Mechanism tool kit — ported from `executive-tools.php` |
| `executive/attendance.php` | `attendance` | Attendance tracker — ported from `executive-attendance.php`, loads `executive-attendance.js` |
| `executive/attendance_reports.php` | `reports` | Reports & export — ported from `executive-attendance-reports.php` |
| `executive/events.php` | `events` | Event list — ported from `executive-events.php` |
| `executive/committees.php` | `committees` | Committee roster — ported from `executive-committees.php`, loads `executive-committees.js` |
| **`executive/fund_requests.php`** | `fund-requests` | **New** — Fund Request review queue |
| **`executive/fund_request_export.php`** | — | **New** — Print/PDF export view |

### Missing page views to create

| View file | Description |
|---|---|
| `pages/home.php` | DALUYAN-UIM.php content (leadership, directory sections) |
| `pages/login.php` | login.html content |
| `pages/my_dashboard.php` | my-dashboard.php content |
| `pages/council_services.php` | council-services.php content |
| `pages/mechanism_tools.php` | mechanism-tools.html adapted as PHP view, with Fund Request tool card added |

### Fund Request view: executive/fund_requests.php

Extends `layouts/dashboard`. Sections:
- **Hero**: "Fund requests" heading with eyebrow "Financial review"
- **Stats bar** (4 tiles): total requests, pending, released, rejected
- **Filter bar**: search input + status select
- **Table**: code, event name, project head, position, amount, submitted date, status, actions
- **Review controls** (pending rows only): optional remarks textarea, Release button, Reject button, download resolution link, inline e-sign preview button
- **Retry email buttons**: shown when `confirmationSentAt`, `releaseSentAt`, or `rejectionSentAt` is null for the relevant status
- **Export button**: links to `executive/fund-requests/{id}` (print view)

### Fund Request export view: executive/fund_request_export.php

Standalone HTML (does not extend the dashboard layout). Includes:
- DALUYAN SSC-UIM header with brand colours
- All request fields in a styled summary card
- `@media print` CSS to hide everything except the card, trigger `window.print()` on load
- A "Print / Save as PDF" button

### Mechanism tools view: pages/mechanism_tools.php

Adapts `mechanism-tools.html` as a CI4 view. Adds a **Fund Request** tool card in the tool grid with:
- Icon: `fa-sack-dollar`, colour: `brandAmber`
- Title: "Fund request"
- Description: "Submit a formal funding request with resolution, total amount, and event details for CommFIMA review."
- Action link: opens an in-page modal (or inline `<section>`) with the submission form

### Fund Request form (embedded in mechanism_tools.php)

Fields rendered in a `<form id="fund-request-form">`:

| Field | Type | Required | Constraint |
|---|---|---|---|
| Submitter email | Display-only `<p>` | auto | From session |
| Event name | `<input type="text">` | No | max 100 chars |
| Complete event name | `<input type="text">` | No | max 300 chars |
| Project head name | `<input type="text">` | No | max 200 chars |
| Position | `<input type="text">` | No | max 100 chars |
| Total amount (PHP) | `<input type="number" step="0.01">` | Yes | > 0, max 15 digits |
| Resolution PDF | `<input type="file" accept=".pdf">` | Yes | max 100 MB |
| E-signature | `<input type="file" accept="image/*,.pdf">` | No | max 10 MB |
| Privacy consent | `<input type="checkbox">` | Yes | |

Privacy notice text: *"Submitting this form automatically records the name, email address, and profile information associated with your logged-in account."*

On success: shows the assigned request code in a styled success banner. On error: shows the error message without clearing form values. Uses `multipart/form-data` POST to `api/fund-request`.

---

## Data Models

### fund_requests table

```sql
CREATE TABLE fund_requests (
  id                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_code           VARCHAR(40)     NOT NULL UNIQUE,
  requester_id           INT UNSIGNED    NOT NULL,
  requester_email        VARCHAR(254)    NOT NULL,
  event_name             VARCHAR(100)    NULL,
  complete_event_name    VARCHAR(300)    NULL,
  project_head_name      VARCHAR(200)    NULL,
  project_head_position  VARCHAR(100)    NULL,
  total_amount           DECIMAL(15,2)   NOT NULL,
  resolution_path        VARCHAR(500)    NOT NULL,
  resolution_original    VARCHAR(260)    NOT NULL,
  esign_path             VARCHAR(500)    NULL,
  esign_original         VARCHAR(260)    NULL,
  status                 ENUM('pending','released','rejected') NOT NULL DEFAULT 'pending',
  remarks                TEXT            NULL,
  reviewed_by            INT UNSIGNED    NULL,
  reviewed_at            DATETIME        NULL,
  confirmation_sent_at   DATETIME        NULL,
  release_sent_at        DATETIME        NULL,
  rejection_sent_at      DATETIME        NULL,
  created_at             DATETIME        NOT NULL DEFAULT UTC_TIMESTAMP(),
  updated_at             DATETIME        NOT NULL DEFAULT UTC_TIMESTAMP() ON UPDATE UTC_TIMESTAMP(),
  CONSTRAINT fk_fr_requester FOREIGN KEY (requester_id) REFERENCES users(id),
  CONSTRAINT fk_fr_reviewer  FOREIGN KEY (reviewed_by)  REFERENCES users(id),
  INDEX idx_fr_status         (status),
  INDEX idx_fr_requester_date (requester_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Request code format

`SSC-FRQ-{YYYYMMDD}-{XXXX}` where XXXX is a zero-padded counter per calendar day, generated atomically:

```sql
INSERT IGNORE INTO fund_request_sequences (seq_date, next_number)
VALUES (:today, 1);
SELECT next_number FROM fund_request_sequences WHERE seq_date = :today FOR UPDATE;
UPDATE fund_request_sequences SET next_number = :next WHERE seq_date = :today;
-- code = 'SSC-FRQ-' + date + '-' + LPAD(number, 4, '0')
```

### fund_request_sequences table

```sql
CREATE TABLE fund_request_sequences (
  seq_date    DATE         NOT NULL PRIMARY KEY,
  next_number INT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB;
```

---

## API Endpoints

### POST api/fund-request

Accepts `multipart/form-data`. Requires auth (`dtn.submit_self` permission or any active authenticated user).

Validation steps:
1. `total_amount` — numeric, > 0, ≤ 999999999999999.99
2. `resolution` file — present, MIME `application/pdf`, size ≤ 100 MB
3. `esign` file (if present) — MIME in `[image/jpeg, image/png, image/gif, image/webp, application/pdf]`, size ≤ 10 MB
4. Text fields — trim and enforce max lengths

On pass: saves files to `writable/uploads/fund-requests/{uuid}.{ext}`, inserts DB row, returns `{code, id, createdAt}`.

### POST api/fund-request-review

JSON body: `{id, decision, remarks}`. Requires executive/adviser role.

Steps:
1. Load row, assert `status === 'pending'`
2. If `decision === 'reject'`, assert `remarks !== ''`
3. Update `status`, `reviewed_by`, `reviewed_at`, `remarks`
4. Attempt email notification; return `{notificationSent: bool}`

### POST api/fund-request-notify

JSON body: `{id, type}` where `type` ∈ `['confirmation','release','rejection']`. Retry action.

### GET api/fund-request-file/(:num)

Streams the resolution PDF or e-sign file. Requires executive/adviser role. Parameter: `?file=resolution|esign`.

---

## brand.css Consolidation

The following classes exist in inline `<style>` blocks across `executive-dashboard-layout.php`, `my-dashboard.php`, and other root PHP files but are **not yet** in `brand.css`. They are appended to `brand.css` as part of this work and removed from inline blocks in all views:

| Class(es) | Currently duplicated in |
|---|---|
| `.panel`, `.panel-head` | dashboard-layout, my-dashboard |
| `.stats`, `.stat`, `.stat-icon`, `.stat-label`, `.stat-value`, `.subtle` | dashboard-layout, my-dashboard |
| `.hero`, `.eyebrow`, `.eyebrow::before`, `.grad-brand`, `.muted`, `.period-control` | dashboard-layout, my-dashboard, DALUYAN-UIM |
| `.field`, `.field:focus`, `.field option` | dashboard-layout, my-dashboard |
| `.status-tag`, `.status-tag.is-pending`, `.status-tag.is-complete`, `.status-tag.is-approved` | dashboard-layout, my-dashboard |
| `.data-bar`, `.data-bar > span` | dashboard-layout |
| `.action-button`, `.action-button:hover`, `.action-button.is-warm`, `.action-button:disabled` | dashboard-layout, executive-tools |
| `.table-shell`, `table`, `th`, `td`, `tbody tr:hover`, `.empty-state` | dashboard-layout, my-dashboard |
| `.stack` | dashboard-layout, my-dashboard |

The dashboard layout view (`layouts/dashboard.php`) already has a slim `<style>` block with only page-specific styles (chart styles, `.dashboard-surface` gradient, `body` reset). After consolidation it retains only:
- `.dashboard-surface` radial gradient
- Chart-specific classes (`.executive-attendance-chart-*`)
- Base `body`, `a`, `button`, `select`, `input` resets not covered by brand.css

---

## File Upload Handling

```
writable/
  uploads/
    fund-requests/
      resolutions/     ← resolution PDFs, named {uuid}.pdf
      esignatures/     ← e-sign files, named {uuid}.{ext}
```

Upload function `daluyan_save_fund_request_file(array $file, string $subfolder): string`:
- Validates MIME against an allowlist
- Generates `bin2hex(random_bytes(16))` as the stored filename
- Moves the temp file with `move_uploaded_file()`
- Returns the relative path from `WRITEPATH`

File serve function `daluyan_stream_fund_request_file(int $requestId, string $fileType, array $user)`:
- Checks user has reviewer access
- Reads path from DB row
- Sets `Content-Type`, `Content-Disposition: inline` (e-sign) or `attachment` (resolution)
- Streams via `readfile()`

---

## Error Handling

| Scenario | Handling |
|---|---|
| File upload too large | PHP `upload_max_filesize` check + explicit size check; return 422 with message |
| Invalid MIME type | MIME checked against allowlist; return 422 |
| Duplicate request code (race) | `INSERT IGNORE` + `SELECT FOR UPDATE` on sequence table; retried once |
| Review of already-reviewed request | DB `WHERE status = 'pending'` guard + 422 DomainException |
| Email send failure | Decision saved; `notification_sent_at` stays null; retry button shown in review UI |
| Missing `writable/uploads/` directory | Created in migration step; `chmod 0775` noted in README |
| Unauthenticated file download | `fundRequestFile` checks session before streaming; returns 401 |
| Non-PDF resolution upload | Validated server-side; client-side `accept=".pdf"` as UX hint only |

---

## Testing Strategy

The business logic lives in procedural `database.php` functions, which are not unit-testable in isolation without a database connection. The recommended test approach is:

- **Integration tests** against a test database: seed a user, call `daluyan_create_fund_request()`, assert the returned code format and DB row state.
- **Route smoke tests**: use CI4's built-in test client to assert each route returns the expected HTTP status for authenticated and unauthenticated requests.
- **Manual browser tests** for the file upload flow (resolution and e-sign), the review queue, and the print export.
- **Email tests**: set `DALUYAN_MAIL_FROM` to a local `mail()` trap and assert `confirmation_sent_at` is set after submission.

Property-based testing is not applicable here: the dominant behaviors are side-effectful (file I/O, DB inserts, email) and do not have input→output algebraic properties worth generating. Example-based integration tests cover the correctness needs.

---

## Correctness Properties

Property-based testing is omitted for this feature. The state transitions (`pending → released`, `pending → rejected`) are enforced by the `WHERE status = 'pending'` guard in the update query and are better verified by targeted integration tests with a known initial state. The file validation rules (MIME, size) are deterministic checks with no non-obvious edge-case distributions that random generation would surface beyond the known boundary values already specified in the requirements.
