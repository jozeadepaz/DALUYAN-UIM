<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * CI4 API controller.
 *
 * Routes preserve the existing API action contract under /api/*.
 * Business logic stays in database.php — this controller is a thin routing
 * wrapper that replicates the original request/response contract.
 */
class Api extends BaseController
{
    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->loadDaluyanDb();
        daluyan_session_start();

        // Security headers
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: same-origin');
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function json(array $data, int $status = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setContentType('application/json; charset=utf-8')
            ->setBody(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function jsonError(string $message, int $status): ResponseInterface
    {
        return $this->json(['error' => $message], $status);
    }

    /** Parse and return JSON request body, or return an error response on failure. */
    private function readJsonBody(int $maxBytes = 65536): array|ResponseInterface
    {
        $raw = $this->request->getBody() ?? '';
        if (strlen($raw) > $maxBytes) {
            return $this->jsonError('Request body is too large.', 413);
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $this->jsonError('Request body must be valid JSON.', 400);
        }

        return $decoded;
    }

    private function requiredString(array $body, string $key, int $maxLength): string|ResponseInterface
    {
        $value = $body[$key] ?? null;
        if (!is_string($value) || trim($value) === '') {
            return $this->jsonError("Field '{$key}' is required.", 422);
        }
        if (strlen($value) > $maxLength) {
            return $this->jsonError("Field '{$key}' is too long.", 422);
        }

        return $value;
    }

    private function verifyCsrf(): bool
    {
        $token = $this->request->getHeaderLine('X-CSRF-Token');
        return isset($_SESSION['csrf']) && hash_equals((string) $_SESSION['csrf'], $token);
    }

    // ── GET actions ─────────────────────────────────────────────────────────

    public function session(): ResponseInterface
    {
        $user = daluyan_current_user();
        return $this->json(['csrf' => $_SESSION['csrf'] ?? '', 'user' => $user]);
    }

    public function workspace(): ResponseInterface
    {
        $user = daluyan_current_user();
        if ($user === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        $days = filter_var($this->request->getGet('days') ?? 30, FILTER_VALIDATE_INT);
        return $this->json(['workspace' => daluyan_workspace_data($user, is_int($days) ? $days : 30)]);
    }

    public function directory(): ResponseInterface
    {
        return $this->json(['officers' => daluyan_get_directory()]);
    }

    public function dashboard(): ResponseInterface
    {
        $user = daluyan_current_user();
        if ($user === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        // Mirrors ExecutiveFilter: the dashboard is served to the oversight roles
        // and to the executives who hold an approval seat. Data is still narrowed
        // by daluyan_workspace_scope().
        if (!daluyan_is_executive_workspace_user($user)) {
            return $this->jsonError('You do not have permission to perform this action.', 403);
        }

        $days  = filter_var($this->request->getGet('days') ?? 7, FILTER_VALIDATE_INT);
        $event = $this->request->getGet('event') ?? '';
        if (!is_string($event)) {
            return $this->jsonError('Event filter must be a single event name.', 400);
        }
        $event = trim($event);
        if (strlen($event) > 200) {
            return $this->jsonError('Event filter is too long.', 400);
        }
        $includeTrackerData = $this->request->getGet('includeTrackerData') === '1';
        $stats = daluyan_dashboard_stats(
            is_int($days) ? $days : 7,
            $user,
            $event === '' ? null : $event,
            $includeTrackerData
        );
        return $this->json(['stats' => $stats]);
    }

    public function fundRequestsPending(): ResponseInterface
    {
        $user = daluyan_current_user();
        if ($user === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_can_review_fund_requests($user)) {
            return $this->jsonError('CommFIMA access is required.', 403);
        }
        $count = (int) daluyan_db()->query("SELECT COUNT(*) FROM fund_requests WHERE status = 'pending'")->fetchColumn();
        return $this->json(['count' => $count]);
    }

    public function dtnRequests(): ResponseInterface
    {
        $reviewer = daluyan_current_user();
        if ($reviewer === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_user_can_review_dtn($reviewer)) {
            return $this->jsonError('You do not have permission to review DTN requests.', 403);
        }
        // Only the pending queue is served here. Released and rejected requests
        // live in the Archive and the latest activity panel so a decision is never
        // listed twice in the review workspace.
        $statement = daluyan_db()->query(
            'SELECT d.id, d.request_code AS code, d.assigned_dtn AS assignedDtn,
                    d.subject, d.document_type AS documentType, d.project_title AS projectTitle,
                    d.purpose, d.requestor_name AS requestorName,
                    d.requestor_classification AS classification, d.requestor_position AS position,
                    COALESCE(d.committee_key, d.requestor_classification) AS committee,
                    d.requester_email AS requesterEmail, d.status, d.remarks,
                    d.release_sent_at AS releaseSentAt,
                    d.rejection_sent_at AS rejectionSentAt,
                    d.created_at AS createdAt
             FROM dtn_requests d
             WHERE d.status = \'pending\'
             ORDER BY d.created_at ASC, d.id ASC
             LIMIT 200'
        );
        $requests = $statement->fetchAll();
        $releasedCount = (int) daluyan_db()->query("SELECT COUNT(*) FROM dtn_requests WHERE status = 'released'")->fetchColumn();
        return $this->json(['requests' => $requests, 'releasedCount' => $releasedCount]);
    }

    public function committees(): ResponseInterface
    {
        try {
            daluyan_require_permission('reports.view_all');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }
        return $this->json(['committees' => daluyan_committee_directory()]);
    }

    public function accountDirectory(): ResponseInterface
    {
        $user = daluyan_current_user();
        if ($user === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        // The activation roster belongs to the oversight screen, so it is read
        // by the same accounts that may flip the switches, not by every
        // executive workspace account.
        if (!daluyan_can_manage_accounts($user)) {
            return $this->jsonError('You do not have permission to perform this action.', 403);
        }
        return $this->json([
            'accounts' => daluyan_account_directory(),
            'currentAccountId' => (int) $user['id'],
            'canManageAccounts' => daluyan_can_manage_accounts($user)
        ]);
    }

    // ── POST actions ─────────────────────────────────────────────────────────

    public function login(): ResponseInterface
    {
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $email    = strtolower((string) ($body['email'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        error_log('DALUYAN login attempt received.');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || !str_ends_with($email, '@g.batstate-u.edu.ph')
            || strlen($password) > 72) {
            error_log('DALUYAN login rejected: invalid university email format or password length.');
            return $this->jsonError('Email or password is incorrect.', 401);
        }

        $key  = hash('sha256', $email . '|' . (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        $user = daluyan_find_user_by_email($email);

        if ($user === null) {
            error_log('DALUYAN login rejected: account not found.');
        } elseif (empty($user['active'])) {
            error_log('DALUYAN login rejected: account inactive.');
        } elseif (!password_verify($password, (string) ($user['passwordHash'] ?? ''))) {
            error_log('DALUYAN login rejected: password verification failed.');
        }

        if ($user === null || empty($user['active']) || !password_verify($password, (string) ($user['passwordHash'] ?? ''))) {
            daluyan_record_login_attempt($key);
            return $this->jsonError('Email or password is incorrect.', 401);
        }

        error_log('DALUYAN login succeeded.');
        daluyan_clear_login_attempts($key);
        // The one moment the plaintext is available: record it so the
        // Activation tab can show this officer's current password back.
        daluyan_record_signed_in_password($user, $password);
        session_regenerate_id(true);
        $_SESSION['user'] = daluyan_safe_user($user);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $this->json(['user' => $_SESSION['user'], 'csrf' => $_SESSION['csrf']]);
    }

    public function logout(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        // Logging out only requires a signed-in account, not a privileged role;
        // every committee and council role must be able to end its own session.
        if (daluyan_current_user() === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Strict',
            ]);
        }
        session_destroy();
        return $this->json(['ok' => true]);
    }

    public function attendanceReview(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $reviewer = daluyan_current_user();
        if ($reviewer === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        // Advisers, higher executives, the Secretariat, and CommAIRS hold the
        // duty review seat; executives decide the committees they sit on. The
        // row scope is enforced again when the entry is loaded.
        if (!daluyan_can_review_attendance($reviewer)) {
            return $this->jsonError('You do not have permission to review attendance entries.', 403);
        }

        $requestId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $decision  = (string) ($body['decision'] ?? '');
        if (!is_int($requestId) || $requestId < 1 || !in_array($decision, ['approved', 'rejected'], true)) {
            return $this->jsonError('Attendance request or decision is invalid.', 422);
        }
        try {
            $result = daluyan_review_attendance_entry($reviewer, $requestId, $decision);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['request' => $result]);
    }

    public function dtnReview(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        // The release form may carry the document being released, so the action
        // accepts a multipart submission as well as the JSON payload the review
        // buttons posted before file attachments existed.
        $isMultipart = str_contains(strtolower($this->request->getHeaderLine('Content-Type')), 'multipart/form-data');
        if ($isMultipart) {
            $body = [
                'id' => $this->request->getPost('id'),
                'decision' => $this->request->getPost('decision'),
                'remarks' => $this->request->getPost('remarks'),
            ];
        } else {
            $body = $this->readJsonBody();
            if ($body instanceof ResponseInterface) {
                return $body;
            }
        }

        $reviewer = daluyan_current_user();
        if ($reviewer === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_user_can_review_dtn($reviewer)) {
            return $this->jsonError('You do not have permission to review DTN requests.', 403);
        }

        $requestId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $decision  = (string) ($body['decision'] ?? '');
        $remarks   = trim((string) ($body['remarks'] ?? ''));
        if (!is_int($requestId) || $requestId < 1 || !in_array($decision, ['release', 'reject'], true) || strlen($remarks) > 4000) {
            return $this->jsonError('DTN request review details are invalid.', 422);
        }

        // Only a release carries documents: a rejection has nothing to hand
        // back to the requestor, so any attached file is ignored there.
        $approvals = [];
        $approvalPaths = [];
        if ($isMultipart && $decision === 'release') {
            // The form posts approval[] so several documents can ride one
            // release; a single approval field is still accepted.
            $uploads = $this->request->getFileMultiple('approval');
            if ($uploads === null) {
                $single  = $this->request->getFile('approval');
                $uploads = $single === null ? [] : [$single];
            }
            $uploads = array_values(array_filter(
                $uploads,
                static fn ($file): bool => $file !== null && (int) $file->getSize() > 0
            ));
            if (count($uploads) > 5) {
                return $this->jsonError('Attach up to 5 approval documents.', 422);
            }
            $extensions = daluyan_dtn_approval_types();
            // Validate every file before anything is written: the whole request
            // also has to stay under post_max_size.
            $accepted  = [];
            $totalSize = 0;
            foreach ($uploads as $upload) {
                $size = (int) $upload->getSize();
                $mime = strtolower((string) $upload->getMimeType());
                if (!$upload->isValid() || $size > 10 * 1024 * 1024 || !isset($extensions[$mime])) {
                    return $this->jsonError('Attach each approval document as a PDF, PNG, or JPG up to 10 MB.', 422);
                }
                $totalSize += $size;
                $accepted[] = ['upload' => $upload, 'mime' => $mime, 'size' => $size];
            }
            if ($totalSize > 35 * 1024 * 1024) {
                return $this->jsonError('Keep the approval documents under 35 MB in total.', 422);
            }
            try {
                $directory = daluyan_dtn_approval_directory();
                foreach ($accepted as $entry) {
                    $originalName = mb_substr(trim((string) $entry['upload']->getClientName()), 0, 200);
                    $fileName = 'dtn-' . $requestId . '-' . bin2hex(random_bytes(8)) . '.' . $extensions[$entry['mime']];
                    $entry['upload']->move($directory, $fileName);
                    $approvalPaths[] = $directory . $fileName;
                    $approvals[] = [
                        'file' => $fileName,
                        'name' => $originalName !== '' ? $originalName : $fileName,
                        'mime' => $entry['mime'],
                        'size' => $entry['size']
                    ];
                }
            } catch (\Throwable $error) {
                $this->discardDtnApprovals($approvalPaths);
                log_message('error', 'DTN approval documents could not be stored: {message}', ['message' => $error->getMessage()]);
                return $this->jsonError('The approval documents could not be stored.', 500);
            }
        }

        try {
            $result                    = daluyan_review_dtn_request($reviewer, $requestId, $decision, $remarks, $approvals);
            $result['notificationSent'] = daluyan_send_dtn_notification(
                $requestId,
                $decision === 'release' ? 'release' : 'rejection'
            );
        } catch (\DomainException $error) {
            $this->discardDtnApprovals($approvalPaths);
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['request' => $result]);
    }

    /**
     * Removes the files staged for a release that turned out to be invalid, so
     * a rejected upload never leaves orphans in the approval folder.
     */
    private function discardDtnApprovals(array $paths): void
    {
        foreach ($paths as $path) {
            if (is_string($path) && is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function dtnNotify(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $reviewer = daluyan_current_user();
        if ($reviewer === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_user_can_review_dtn($reviewer)) {
            return $this->jsonError('You do not have permission to send DTN notifications.', 403);
        }

        $requestId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $type      = (string) ($body['type'] ?? '');
        if (!is_int($requestId) || $requestId < 1 || !in_array($type, ['release', 'rejection'], true)) {
            return $this->jsonError('DTN notification details are invalid.', 422);
        }
        try {
            $sent = daluyan_send_dtn_notification($requestId, $type);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['sent' => $sent]);
    }

    /**
     * Activate or inactivate one council account from the activation tab.
     *
     * The oversight gate is re-checked inside daluyan_set_account_active(), so
     * the flag the sign-in screen trusts is never written on the word of the
     * browser alone.
     */
    public function accountStatus(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $actor = daluyan_current_user();
        if ($actor === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_can_manage_accounts($actor)) {
            return $this->jsonError('Only the adviser and the higher executives may change account access.', 403);
        }

        $accountId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        if (!is_int($accountId) || $accountId < 1 || !array_key_exists('active', $body)) {
            return $this->jsonError('Account or status is invalid.', 422);
        }
        try {
            $account = daluyan_set_account_active($actor, $accountId, filter_var($body['active'], FILTER_VALIDATE_BOOLEAN));
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['account' => $account]);
    }

    public function accountCreate(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $actor = daluyan_current_user();
        if ($actor === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_can_manage_accounts($actor)) {
            return $this->jsonError('Only the adviser and the higher executives may add accounts.', 403);
        }
        try {
            $account = daluyan_create_account($actor, $body);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['account' => $account]);
    }

    public function accountUpdate(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $actor = daluyan_current_user();
        if ($actor === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_can_manage_accounts($actor)) {
            return $this->jsonError('Only the adviser and the higher executives may edit accounts.', 403);
        }

        $accountId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        if (!is_int($accountId) || $accountId < 1) {
            return $this->jsonError('Select a council account to edit.', 422);
        }
        try {
            $account = daluyan_update_account($actor, $accountId, $body);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['account' => $account]);
    }

    public function accountRemove(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $actor = daluyan_current_user();
        if ($actor === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        if (!daluyan_can_manage_accounts($actor)) {
            return $this->jsonError('Only the adviser and the higher executives may remove accounts.', 403);
        }

        $accountId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        if (!is_int($accountId) || $accountId < 1) {
            return $this->jsonError('Select a council account to remove.', 422);
        }
        try {
            $account = daluyan_remove_account($actor, $accountId);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['account' => $account]);
    }

    public function accountActivateAll(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        $actor = daluyan_current_user();
        if ($actor === null) {
            return $this->jsonError('Authentication required.', 401);
        }
        try {
            $result = daluyan_activate_all_accounts($actor);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 403);
        }

        return $this->json($result);
    }

    public function eventSave(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        try {
            $user = daluyan_require_permission('attendance.manage_events');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        $eventId = null;
        if (array_key_exists('id', $body) && $body['id'] !== null) {
            $validatedId = filter_var($body['id'], FILTER_VALIDATE_INT);
            if (!is_int($validatedId) || $validatedId < 1) {
                return $this->jsonError('Event identifier is invalid.', 422);
            }
            $eventId = $validatedId;
        }

        $eventName = $this->requiredString($body, 'name', 200);
        if ($eventName instanceof ResponseInterface) {
            return $eventName;
        }
        $eventDate = $this->requiredString($body, 'date', 10);
        if ($eventDate instanceof ResponseInterface) {
            return $eventDate;
        }
        $venue = $this->requiredString($body, 'venue', 200);
        if ($venue instanceof ResponseInterface) {
            return $venue;
        }

        // The schedule window is optional: an empty or missing value keeps the
        // event as an all-day schedule, which is what older events are.
        $startTime = $body['startTime'] ?? null;
        $endTime = $body['endTime'] ?? null;
        if (($startTime !== null && !is_string($startTime)) || ($endTime !== null && !is_string($endTime))) {
            return $this->jsonError('Event times are invalid.', 422);
        }

        try {
            $event = daluyan_save_duty_event($user, $eventId, $eventName, $eventDate, $venue, $startTime, $endTime);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['event' => $event], $eventId === null ? 201 : 200);
    }

    public function dtn(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        try {
            $user = daluyan_require_permission('dtn.submit_self');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        // Advisers, higher executives, and committee executives file requests on
        // behalf of the officers they oversee, so they still describe the
        // requestor by hand. Everyone else files for themselves, and the
        // requestor block then comes from their own directory record.
        $mayFileForOthers = daluyan_user_can($user, 'dtn.submit_any')
            || daluyan_user_can($user, 'dtn.submit_committee');
        if ($mayFileForOthers) {
            $requestorName  = $this->requiredString($body, 'requestorName', 200);
            if ($requestorName instanceof ResponseInterface) {
                return $requestorName;
            }
            // The form posts the seat alone: the register derives the
            // classification and the name layout here instead of trusting the
            // browser, and a governor files with no seat name.
            $position = is_string($body['position'] ?? null) ? trim($body['position']) : '';
            try {
                $classification = daluyan_dtn_position_classification($position);
            } catch (\DomainException $error) {
                return $this->jsonError($error->getMessage(), 422);
            }
        } else {
            $identity = daluyan_dtn_account_identity($user);
            $requestorName  = daluyan_register_name((string) $user['name']);
            $classification = $identity['classification'];
            $position       = $identity['position'];
            if ($classification === '') {
                return $this->jsonError('Your officer record has no DTN classification yet. Contact the Secretariat.', 422);
            }
        }
        // One tracking number may cover several documents. The form posts the
        // checked types as documentTypes[], while the older single documentType
        // field is still honoured so a saved payload keeps working.
        $documentTypes = $body['documentTypes'] ?? null;
        if ($documentTypes === null) {
            $single = $body['documentType'] ?? null;
            $documentTypes = is_string($single) ? [$single] : [];
        }
        if (!is_array($documentTypes) || $documentTypes === []) {
            return $this->jsonError('Select at least one document type.', 422);
        }
        $selectedTypes = [];
        foreach ($documentTypes as $documentType) {
            if (!is_string($documentType) || !in_array(trim($documentType), daluyan_dtn_document_types(), true)) {
                return $this->jsonError('The document type is invalid.', 422);
            }
            $documentType = trim($documentType);
            if (!in_array($documentType, $selectedTypes, true)) {
                $selectedTypes[] = $documentType;
            }
        }
        $projectTitle = $this->requiredString($body, 'projectTitle', 200);
        if ($projectTitle instanceof ResponseInterface) {
            return $projectTitle;
        }
        $purpose = $this->requiredString($body, 'purpose', 2000);
        if ($purpose instanceof ResponseInterface) {
            return $purpose;
        }

        if (($body['privacyConsent'] ?? null) !== true) {
            return $this->jsonError('Privacy consent is required before submitting this request.', 422);
        }

        if ($mayFileForOthers) {
            // The register owns the name layout: whatever order the Secretariat
            // types is converted to "Surname, Given Names" by
            // daluyan_register_name() before the row is written.
            $requestorName = daluyan_register_name($requestorName);
        }

        if (!filter_var((string) $user['email'], FILTER_VALIDATE_EMAIL)
            || !str_ends_with(strtolower((string) $user['email']), '@g.batstate-u.edu.ph')) {
            return $this->jsonError('The signed-in email is invalid.', 422);
        }

        try {
            $result = daluyan_create_dtn_request($user, compact('requestorName', 'classification', 'position', 'projectTitle', 'purpose') + ['documentTypes' => $selectedTypes]);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['request' => $result], 201);
    }

    public function duty(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        try {
            $user = daluyan_require_permission('attendance.submit_self');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        $officerEmail = strtolower($this->requiredString($body, 'officerEmail', 254) instanceof ResponseInterface
            ? ''
            : (string) ($body['officerEmail'] ?? ''));
        $officerEmailVal = $this->requiredString($body, 'officerEmail', 254);
        if ($officerEmailVal instanceof ResponseInterface) {
            return $officerEmailVal;
        }
        $officerEmail = strtolower($officerEmailVal);

        // Accounts that cannot log duty for anyone else always record their own
        // shift, whatever the form posts.
        $mayLogForOthers = daluyan_user_can($user, 'attendance.submit_any')
            || daluyan_user_can($user, 'attendance.submit_committee')
            || daluyan_user_has_assignment($user, 'CommAIRS');
        if (!$mayLogForOthers) {
            $officerEmail = strtolower((string) $user['email']);
        }

        $event = $this->requiredString($body, 'event', 200);
        if ($event instanceof ResponseInterface) {
            return $event;
        }
        $venue = $this->requiredString($body, 'venue', 200);
        if ($venue instanceof ResponseInterface) {
            return $venue;
        }
        $status = $this->requiredString($body, 'status', 20);
        if ($status instanceof ResponseInterface) {
            return $status;
        }

        if (!filter_var($officerEmail, FILTER_VALIDATE_EMAIL) || !in_array($status, ['check_in', 'check_out', 'on_call'], true)) {
            return $this->jsonError('Officer or duty status is invalid.', 422);
        }

        $officer = daluyan_find_user_by_email($officerEmail);
        if ($officer === null || empty($officer['active'])) {
            return $this->jsonError('Officer was not found in the council directory.', 422);
        }

        if (strcasecmp($officerEmail, $user['email']) !== 0) {
            $manageableCommittees = array_intersect($user['assignments'] ?? [], $officer['assignments'] ?? []);
            $canManage = $user['role'] === 'adviser'
                || (($user['role'] === 'executive' || daluyan_user_has_assignment($user, 'CommAIRS'))
                    && $manageableCommittees !== []);
            if (!daluyan_user_can($user, 'attendance.submit_any') && !$canManage) {
                return $this->jsonError('You may log attendance only for your own account or an assigned CommAIRS member.', 403);
            }
            if ($user['role'] === 'executive' && $manageableCommittees === []) {
                return $this->jsonError('You may log attendance only for your assigned committee.', 403);
            }
        }

        try {
            $result = daluyan_submit_attendance_entry($user, $officer, $event, $venue, $status);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['request' => $result], 201);
    }

    public function attendanceClock(): ResponseInterface
    {
        try {
            $user = daluyan_require_permission('attendance.submit_self');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        try {
            $state = daluyan_attendance_clock_state($user);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['state' => $state]);
    }

    public function dutyPunch(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        try {
            $user = daluyan_require_permission('attendance.submit_self');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        $action = $this->requiredString($body, 'action', 20);
        if ($action instanceof ResponseInterface) {
            return $action;
        }

        // The clock decides which events are running, so the selection only has
        // to be a list of positive identifiers; membership is re-checked in the
        // helper against the live event window.
        $eventIds = [];
        if (array_key_exists('eventIds', $body)) {
            if (!is_array($body['eventIds'])) {
                return $this->jsonError('Event selection is invalid.', 422);
            }
            foreach ($body['eventIds'] as $candidateId) {
                $validatedId = filter_var($candidateId, FILTER_VALIDATE_INT);
                if (!is_int($validatedId) || $validatedId < 1) {
                    return $this->jsonError('Event selection is invalid.', 422);
                }
                $eventIds[] = $validatedId;
            }
        }

        try {
            $result = daluyan_punch_attendance($user, $action, $eventIds);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json([
            'message' => $result['message'],
            'request' => $result['request'],
            'state' => $result['state']
        ], 201);
    }

    public function leave(): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody();
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        try {
            $user = daluyan_require_permission('leave.submit_self');
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        $officerEmailVal = $this->requiredString($body, 'email', 254);
        if ($officerEmailVal instanceof ResponseInterface) {
            return $officerEmailVal;
        }
        $officerEmail = strtolower($officerEmailVal);

        // Accounts that cannot file leave for anyone else always file their own,
        // whatever the form posts.
        $mayFileLeaveForOthers = daluyan_user_can($user, 'leave.submit_any')
            || daluyan_user_can($user, 'leave.submit_committee')
            || daluyan_user_has_assignment($user, 'CommAIRS');
        if (!$mayFileLeaveForOthers) {
            $officerEmail = strtolower((string) $user['email']);
        }

        $committee = $this->requiredString($body, 'committee', 40);
        if ($committee instanceof ResponseInterface) {
            return $committee;
        }
        $startDate = $this->requiredString($body, 'start', 10);
        if ($startDate instanceof ResponseInterface) {
            return $startDate;
        }
        $endDate = $this->requiredString($body, 'end', 10);
        if ($endDate instanceof ResponseInterface) {
            return $endDate;
        }
        $reason = $this->requiredString($body, 'reason', 2000);
        if ($reason instanceof ResponseInterface) {
            return $reason;
        }

        $validStartDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) === 1
            && checkdate((int) substr($startDate, 5, 2), (int) substr($startDate, 8, 2), (int) substr($startDate, 0, 4));
        $validEndDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) === 1
            && checkdate((int) substr($endDate, 5, 2), (int) substr($endDate, 8, 2), (int) substr($endDate, 0, 4));

        $committeeKey = trim($committee) === 'Higher Executives' ? 'Executives' : trim($committee);
        if (!filter_var($officerEmail, FILTER_VALIDATE_EMAIL)
            || !str_ends_with($officerEmail, '@g.batstate-u.edu.ph')
            || !in_array($committeeKey, daluyan_committee_keys(), true)
            || !$validStartDate || !$validEndDate || $startDate > $endDate) {
            return $this->jsonError('Email or leave dates are invalid.', 422);
        }

        $officer = daluyan_find_user_by_email($officerEmail);
        if ($officer === null || empty($officer['active'])) {
            return $this->jsonError('Officer was not found in the council account list.', 422);
        }

        if (!daluyan_user_has_assignment($officer, $committeeKey)) {
            return $this->jsonError('The selected officer is not assigned to that committee.', 422);
        }

        if (strcasecmp($officerEmail, $user['email']) !== 0) {
            $manageableCommittees = array_intersect($user['assignments'] ?? [], $officer['assignments'] ?? []);
            $canManage = $user['role'] === 'adviser'
                || (daluyan_user_has_assignment($user, 'CommAIRS') && in_array('CommAIRS', $manageableCommittees, true))
                || ($user['role'] === 'executive' && $manageableCommittees !== []);
            if (!daluyan_user_can($user, 'leave.submit_any') && !$canManage) {
                return $this->jsonError('You may file leave only for your own account or an assigned CommAIRS member.', 403);
            }
            if ($user['role'] === 'executive' && $manageableCommittees === []) {
                return $this->jsonError('You may file leave only for your assigned committee.', 403);
            }
        } elseif (!daluyan_user_can($user, 'leave.submit_any') && !daluyan_user_has_assignment($user, $committeeKey)) {
            return $this->jsonError('You may file leave only for your assigned committee.', 403);
        }

        $request = daluyan_create_leave_request($user, $officer, $committeeKey, $startDate, $endDate, $reason);
        return $this->json(['request' => $request], 201);
    }

    public function importDtn(): ResponseInterface
    {
        return $this->handleImport('dtn');
    }

    public function importDuty(): ResponseInterface
    {
        return $this->handleImport('duty');
    }

    public function importLeave(): ResponseInterface
    {
        return $this->handleImport('leave');
    }

    public function importEvents(): ResponseInterface
    {
        return $this->handleImport('events');
    }

    public function importFund(): ResponseInterface
    {
        return $this->handleImport('fund');
    }

    private function handleImport(string $type): ResponseInterface
    {
        if (!$this->verifyCsrf()) {
            return $this->jsonError('Invalid CSRF token.', 403);
        }
        $body = $this->readJsonBody(1048576);
        if ($body instanceof ResponseInterface) {
            return $body;
        }

        try {
            if ($type === 'fund') {
                // Fund requests belong to CommFIMA rather than to a committee, so
                // the import is gated by the fund review rule instead of the
                // reports permission the other mechanisms use.
                $user = daluyan_current_user();
                if ($user === null) {
                    return $this->jsonError('Authentication required.', 401);
                }
                if (!daluyan_can_review_fund_requests($user)) {
                    return $this->jsonError('You do not have permission to perform this action.', 403);
                }
            } else {
                $user = daluyan_require_permission('reports.view_all');
            }
        } catch (\Throwable) {
            return $this->jsonError('Authentication required.', 401);
        }

        $submitPermissions = [
            'dtn'    => 'dtn.submit_any',
            'duty'   => 'attendance.submit_any',
            'leave'  => 'leave.submit_any',
            'events' => 'attendance.manage_events',
        ];

        if ($type !== 'fund' && !daluyan_user_can($user, $submitPermissions[$type])) {
            return $this->jsonError('You do not have permission to perform this action.', 403);
        }

        if ($type === 'duty' && !daluyan_user_can($user, 'attendance.approve')) {
            return $this->jsonError('You do not have permission to perform this action.', 403);
        }

        $rows = $body['rows'] ?? null;
        if (!is_array($rows)) {
            return $this->jsonError('The import must contain a rows array.', 422);
        }

        try {
            $result = daluyan_import_mechanism_records($user, $type, $rows);
        } catch (\DomainException $error) {
            return $this->jsonError($error->getMessage(), 422);
        }

        return $this->json(['import' => $result], 201);
    }
}
