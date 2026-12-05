# Requirements Document

## Introduction

DALUYAN SSC-UIM currently runs as a flat PHP application. This feature delivers two things together: (1) completes the CodeIgniter 4 integration and eliminates CSS/PHP redundancies so the project is deployment-ready, and (2) adds a Fund Request module to the Mechanism Tools workspace so project heads can formally submit fund requests that CommFIMA reviews, with full audit history visible to executives.

The Fund Request form is based on the official SSC Google Form: project heads submit a resolution PDF, total amount in Philippine Pesos, event details, project head name, position, and an optional e-signature. CommFIMA reviews each request and releases or rejects it; the submitter and executives are notified by email.

## Glossary

| Term | Definition |
|---|---|
| **System** | DALUYAN SSC-UIM application |
| **CI4** | CodeIgniter 4 framework integrated into the project |
| **Project Head** | An authenticated SSC officer who leads an event or project and submits fund requests |
| **CommFIMA** | The Finance Management Committee; the designated reviewer for fund requests |
| **Higher Executives** | Officers holding the President, VPIA, or VPEA role |
| **Fund Request** | A formal funding request submitted via the DALUYAN mechanism tool, including a resolution PDF, total amount, and event details |
| **Resolution PDF** | A signed resolution document uploaded as a PDF file (up to 100 MB) as part of a fund request |
| **E-signature** | An optional uploaded image or PDF file (max 10 MB) representing the project head's signature |
| **Review Queue** | The list of pending fund requests shown to CommFIMA officers in the executive dashboard |
| **brand.css** | The shared stylesheet that defines all reusable UI tokens and component classes |
| **Executive Dashboard** | The restricted workspace accessible to advisers and executives |
| **Mechanism Tools** | The page at `/mechanism-tools` or `executive-tools.php` where officers access operational tools |
| **public/** | The CI4 web root directory, the entry point for production deployment |
| **writable/** | The CI4 writable directory for session, cache, logs, and uploaded files |

## Requirements

### Requirement 1: CI4 Application Bootstrap

**User Story:** As a system administrator, I want the DALUYAN application to boot through CodeIgniter 4 so I can deploy it on a standard PHP host with clean URLs, centralized configuration, and framework-managed session and security.

#### Acceptance Criteria

1.1 THE System SHALL provide a `public/index.php` file that bootstraps CI4 and serves as the production web root entry point.

1.2 THE System SHALL provide a `public/.htaccess` file containing CI4 rewrite rules that route all requests through `public/index.php`.

1.3 THE System SHALL provide a root `.htaccess` that redirects all requests to `public/` and blocks direct access to `app/`, `vendor/`, `writable/`, `data/`, `.env`, and all sensitive file types.

1.4 THE System SHALL read database connection values (`hostname`, `username`, `password`, `database`, `port`) from environment variables (`DALUYAN_DB_HOST`, `DALUYAN_DB_USER`, `DALUYAN_DB_PASSWORD`, `DALUYAN_DB_NAME`) via `app/Config/Database.php`.

1.5 THE System SHALL read the application base URL from the `CI_BASE_URL` environment variable via `app/Config/App.php`, falling back to `http://localhost:8080/`.

1.6 THE System SHALL store session data in `writable/session/` using CI4's file-based session handler with a cookie named `daluyan_session`.

1.7 THE System SHALL enforce CSRF protection on all POST routes through CI4's built-in CSRF filter, using the `X-CSRF-Token` request header and the session storage strategy.

1.8 THE System SHALL define an `auth` filter (`app/Filters/AuthFilter.php`) that redirects unauthenticated requests to `/login`.

1.9 THE System SHALL define an `executive` filter (`app/Filters/ExecutiveFilter.php`) that redirects non-executive, non-adviser roles to `/my-dashboard`.

1.10 WHEN `vendor/codeigniter4/framework` is installed, THE System SHALL allow `php spark list` to execute without errors from the project root.

---

### Requirement 2: CI4 Route and Controller Coverage

**User Story:** As a developer, I want every existing page and API endpoint mapped to a CI4 controller and route so the application can run entirely through the CI4 front controller without breaking any existing URLs.

#### Acceptance Criteria

2.1 THE System SHALL define CI4 routes in `app/Config/Routes.php` for every existing page: `/` (home/directory), `/login`, `/council-services`, `/my-dashboard`, `/mechanism-tools`, and all `/executive/*` paths.

2.2 THE System SHALL define CI4 API routes under the `/api/` prefix matching every existing `api.php` action: `session`, `workspace`, `directory`, `dashboard`, `dtn-requests`, `committees`, `login`, `logout`, `attendance-review`, `dtn-review`, `dtn-notify`, `event-save`, `dtn`, `duty`, `leave`, `import-dtn`, `import-duty`, and `import-leave`.

2.3 THE System SHALL apply the `auth` filter to the `/my-dashboard` route and all `/executive/*` routes.

2.4 THE System SHALL apply the `executive` filter to all `/executive/*` routes.

2.5 THE System SHALL provide a `BaseController` that exposes `currentUser()` and `requireUser()` helpers reading from the CI4 session.

2.6 WHEN a request is made to any `/api/*` route, THE System SHALL require `database.php` to access the existing data layer and return responses as `application/json`.

2.7 IF a user's role is `adviser` or `executive` and they visit `/`, THE System SHALL redirect them to `/executive/dashboard`.

2.8 IF a user's role is `officer` and they visit `/`, THE System SHALL redirect them to `/my-dashboard`.

---

### Requirement 3: CSS and HTML Redundancy Elimination

**User Story:** As a developer, I want all shared CSS tokens and component classes defined once in `brand.css` so that adding a new page requires no style duplication and the visual design stays consistent everywhere.

#### Acceptance Criteria

3.1 THE System SHALL define the following component classes in `brand.css` and remove their duplicate definitions from all inline `<style>` blocks: `.panel`, `.panel-head`, `.stats`, `.stat`, `.stat-icon`, `.stat-label`, `.stat-value`, `.hero`, `.eyebrow`, `.grad-brand`, `.muted`, `.subtle`, `.period-control`, `.field`, `.status-tag` (all variants), `.data-bar`, `.action-button` (all variants), `.table-shell`, `table`, `th`, `td`, `.empty-state`, and `.stack`.

3.2 THE System SHALL keep dashboard layout classes (`.dashboard-app`, `.dashboard-topline`, `.dashboard-layout`, `.dashboard-sidebar` and sub-classes, `.dashboard-workspace`, `.dashboard-header`, `.dashboard-content`, `.dashboard-mobile-toggle`, `.dashboard-overlay`) only in `brand.css` and remove them from any inline `<style>` blocks in view files.

3.3 THE System SHALL place the canonical `brand.css` at `public/assets/css/brand.css` and reference it from all views using `base_url('assets/css/brand.css')`.

3.4 THE System SHALL move `executive-attendance.js` and `executive-committees.js` to `public/assets/js/` and reference them using `base_url('assets/js/')`.

3.5 WHILE a view file renders, THE System SHALL not define any CSS class that is already defined in `brand.css`; each view's inline `<style>` block SHALL contain only page-specific styles not present in the shared sheet.

3.6 THE System SHALL provide a shared dashboard layout view (`app/Views/layouts/dashboard.php`) that renders the topline bar, sidebar, header, and writable content slot using CI4's `renderSection` / `defSection` pattern, eliminating the `executive_dashboard_page_start()` / `executive_dashboard_page_end()` PHP function pair.

3.7 THE System SHALL provide a shared public layout view (`app/Views/layouts/main.php`) with the common `<head>` block (Poppins font, Font Awesome, `brand.css`, Tailwind CDN, body base styles, and ambient background) used by the home, login, and council services pages.

---

### Requirement 4: Fund Request Submission

**User Story:** As a project head, I want to submit a formal fund request through the Mechanism Tools page so I can document the resolution, total amount, and event details in the DALUYAN system.

#### Acceptance Criteria

4.1 THE System SHALL display a Fund Request submission form inside the Mechanism Tools page (accessible via the `tools` tab in the executive tool kit or as a direct mechanism tool for all authenticated users).

4.2 THE System SHALL require the following fields before accepting a fund request submission: resolution PDF file (required, max 100 MB, PDF only) and total amount in Philippine Pesos (required, positive numeric, max 15 digits).

4.3 THE System SHALL accept the following optional fields on the fund request form: event name/acronym (max 100 characters), complete event name (max 300 characters), project head full name (max 200 characters), position/committee title (max 100 characters), and e-signature file (optional, max 10 MB, image or PDF).

4.4 WHEN a fund request is submitted, THE System SHALL record the submitter's authenticated email address automatically without displaying an editable email field.

4.5 THE System SHALL validate that the uploaded resolution file is a PDF and does not exceed 100 MB before saving it to `writable/uploads/fund-requests/`.

4.6 THE System SHALL validate that the uploaded e-signature file, if present, is an image (JPEG, PNG, GIF, WebP) or PDF and does not exceed 10 MB before saving it.

4.7 WHEN a fund request passes validation, THE System SHALL insert a record into the `fund_requests` table with status `pending`, assign a unique request code in the format `SSC-FRQ-{YYYYMMDD}-{XXXX}` (where XXXX is a zero-padded sequential counter per calendar day), and return the request code to the submitter.

4.8 WHEN a fund request is successfully submitted, THE System SHALL display the assigned request code on screen so the project head can record it.

4.9 IF any required field is missing or any file fails validation, THE System SHALL return a descriptive error message without discarding the other form values.

4.10 THE System SHALL display a privacy notice on the fund request form stating that the submitter's name, email, and profile information are recorded upon submission, consistent with the official SSC form.

---

### Requirement 5: Fund Request Review

**User Story:** As a CommFIMA officer or head, I want to review pending fund requests in the executive dashboard so I can release (approve) or reject each request with remarks.

#### Acceptance Criteria

5.1 THE System SHALL add a "Fund Requests" entry to the executive dashboard sidebar navigation, visible to all executives and advisers.

5.2 THE System SHALL display a Fund Request review page at `/executive/fund-requests` listing all requests ordered by status (pending first) then by submission date descending.

5.3 WHILE viewing the review queue, THE System SHALL show each request's code, event name, project head name, position, total amount, submission date, and current status.

5.4 THE System SHALL allow CommFIMA officers, CommFIMA heads, executives, and advisers to release or reject a pending fund request.

5.5 WHEN a reviewer releases a fund request, THE System SHALL update its status to `released`, record the reviewer's ID and timestamp, and require no mandatory remarks (remarks are optional on release).

5.6 WHEN a reviewer rejects a fund request, THE System SHALL update its status to `rejected`, record the reviewer's ID and timestamp, and require a non-empty reason in the remarks field before saving.

5.7 THE System SHALL prevent reviewing a fund request that has already been released or rejected; attempting to do so SHALL return an error.

5.8 THE System SHALL allow a reviewer to download the resolution PDF attached to any fund request directly from the review page.

5.9 THE System SHALL allow a reviewer to view the e-signature file (if uploaded) inline on the review page.

---

### Requirement 6: Fund Request Dashboard Visibility

**User Story:** As an executive, I want fund requests visible in the executive dashboard overview and recent records so I have a complete picture of council financial activity.

#### Acceptance Criteria

6.1 THE System SHALL include a "Fund requests" card in the executive dashboard review queue panel showing the count of pending fund requests.

6.2 THE System SHALL include fund request entries in the Recent Records page, showing type "Fund request", the request code and project title as reference, total amount as the detail, and status.

6.3 THE System SHALL update the sidebar count badge for Fund Requests to reflect the current number of pending requests on every dashboard page load.

6.4 WHILE loading the executive dashboard stats API, THE System SHALL include `fundRequests` (pending count) and `pendingFundRequests` (full pending list) in the dashboard stats payload.

---

### Requirement 7: Fund Request Email Notifications

**User Story:** As a project head or CommFIMA reviewer, I want to receive email notifications at key moments so I know the status of a fund request without checking the dashboard.

#### Acceptance Criteria

7.1 WHEN a fund request is submitted successfully, THE System SHALL attempt to send a confirmation email to the submitter's university email containing the request code, event name, total amount, and submission timestamp.

7.2 WHEN a fund request is released, THE System SHALL attempt to send a release notification email to the submitter containing the request code, event name, total amount, reviewer remarks (if any), and release timestamp.

7.3 WHEN a fund request is rejected, THE System SHALL attempt to send a rejection notification email to the submitter containing the request code, event name, reason for rejection, and rejection timestamp.

7.4 IF an email notification fails to send, THE System SHALL record the failure, keep the request decision intact, and expose a "Retry email" action on the review page.

7.5 THE System SHALL track `confirmation_sent_at`, `release_sent_at`, and `rejection_sent_at` timestamps on each fund request record to prevent duplicate notifications.

---

### Requirement 8: Fund Request PDF Export

**User Story:** As a CommFIMA officer or executive, I want to export a fund request as a formatted PDF so I can include it in physical or digital reports.

#### Acceptance Criteria

8.1 THE System SHALL provide an export action on each fund request in the review page that generates a downloadable PDF summary of the request.

8.2 THE System SHALL include in the exported PDF: the DALUYAN SSC-UIM header, request code, submission date, submitter email, event name, complete event name, project head name, position, total amount, resolution file reference, and current status with reviewer remarks.

8.3 WHERE a PDF generation library is not available, THE System SHALL fall back to a printable HTML page that includes the same fields and a print-triggered CSS stylesheet.

8.4 THE System SHALL restrict the PDF export action to CommFIMA officers, CommFIMA heads, executives, and advisers.

---

### Requirement 9: Fund Request Database Schema

**User Story:** As a system administrator, I want a well-structured database table for fund requests so the data can be queried, backed up, and migrated without ambiguity.

#### Acceptance Criteria

9.1 THE System SHALL create a `fund_requests` table with the following columns: `id` (auto-increment PK), `request_code` (unique varchar), `requester_id` (FK to `users.id`), `requester_email` (varchar), `event_name` (varchar, nullable), `complete_event_name` (varchar, nullable), `project_head_name` (varchar, nullable), `project_head_position` (varchar, nullable), `total_amount` (decimal 15,2), `resolution_path` (varchar — stored path), `esign_path` (varchar, nullable), `status` (enum: `pending`, `released`, `rejected`), `remarks` (text, nullable), `reviewed_by` (FK to `users.id`, nullable), `reviewed_at` (datetime, nullable), `confirmation_sent_at` (datetime, nullable), `release_sent_at` (datetime, nullable), `rejection_sent_at` (datetime, nullable), `created_at` (datetime), `updated_at` (datetime).

9.2 THE System SHALL provide a SQL migration file at `migrations/fund-requests.sql` containing the `CREATE TABLE` statement for `fund_requests`.

9.3 THE System SHALL provide a CI4 migration class at `app/Database/Migrations/{timestamp}_CreateFundRequestsTable.php` as the canonical migration for new installations.

9.4 THE System SHALL add an index on `fund_requests.status` and a composite index on `(requester_id, created_at)` to support the common query patterns.
