<?php
declare(strict_types=1);

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

try {
    daluyan_session_start();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = (string) ($_GET['action'] ?? 'session');

    if ($method === 'GET') {
        if ($action === 'session') {
            $user = daluyan_current_user();
            daluyan_json(['csrf' => $_SESSION['csrf'], 'user' => $user]);
        }
        if ($action === 'workspace') {
            $user = daluyan_current_user();
            if ($user === null) {
                daluyan_json(['error' => 'Authentication required.'], 401);
            }
            $days = filter_var($_GET['days'] ?? 30, FILTER_VALIDATE_INT);
            daluyan_json(['workspace' => daluyan_workspace_data($user, is_int($days) ? $days : 30)]);
        }
        if ($action === 'directory') {
            daluyan_json(['officers' => daluyan_get_directory()]);
        }
        if ($action === 'dashboard') {
            $user = daluyan_require_permission('reports.view_all');
            $days = filter_var($_GET['days'] ?? 7, FILTER_VALIDATE_INT);
            $event = $_GET['event'] ?? '';
            if (!is_string($event)) {
                daluyan_json(['error' => 'Event filter must be a single event name.'], 400);
            }
            $event = trim($event);
            if (strlen($event) > 200) {
                daluyan_json(['error' => 'Event filter is too long.'], 400);
            }
            $includeTrackerData = ($_GET['includeTrackerData'] ?? '') === '1';
            daluyan_json(['stats' => daluyan_dashboard_stats(
                is_int($days) ? $days : 7,
                $user,
                $event === '' ? null : $event,
                $includeTrackerData
            )]);
        }
        if ($action === 'dtn-requests') {
            $reviewer = daluyan_current_user();
            if ($reviewer === null) {
                daluyan_json(['error' => 'Authentication required.'], 401);
            }
            if (!daluyan_user_can_review_dtn($reviewer)) {
                daluyan_json(['error' => 'You do not have permission to review DTN requests.'], 403);
            }
            $statement = daluyan_db()->query(
                'SELECT d.id, d.request_code AS code, d.assigned_dtn AS assignedDtn,
                        d.subject, d.document_type AS documentType, d.project_title AS projectTitle,
                        d.purpose, d.requestor_name AS requestorName,
                        d.requestor_classification AS classification, d.requestor_position AS position,
                        COALESCE(d.committee_key, d.requestor_classification) AS committee,
                        d.requester_email AS requesterEmail, d.status, d.remarks,
                        d.confirmation_sent_at AS confirmationSentAt, d.release_sent_at AS releaseSentAt,
                        d.rejection_sent_at AS rejectionSentAt,
                        d.created_at AS createdAt
                 FROM dtn_requests d
                 ORDER BY (d.status = \'pending\') DESC, d.created_at DESC, d.id DESC
                 LIMIT 200'
            );
            daluyan_json(['requests' => $statement->fetchAll()]);
        }
        if ($action === 'committees') {
            daluyan_require_permission('reports.view_all');
            daluyan_json(['committees' => daluyan_committee_directory()]);
        }
        daluyan_json(['error' => 'Unknown action.'], 404);
    }

    if ($method !== 'POST') {
        header('Allow: GET, POST');
        daluyan_json(['error' => 'Method not allowed.'], 405);
    }

    daluyan_verify_request();
    $importActions = ['import-dtn', 'import-duty', 'import-leave'];
    $body = daluyan_read_json_body(in_array($action, $importActions, true) ? 1048576 : 65536);

    if ($action === 'login') {
        $email = strtolower(daluyan_required_string($body, 'email', 254));
        $password = (string) ($body['password'] ?? '');
        error_log('DALUYAN login attempt received.');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@g.batstate-u.edu.ph') || strlen($password) > 72) {
            error_log('DALUYAN login rejected: invalid university email format or password length.');
            daluyan_json(['error' => 'Email or password is incorrect.'], 401);
        }

        $key = hash('sha256', $email . '|' . (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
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
            daluyan_json(['error' => 'Email or password is incorrect.'], 401);
        }

        error_log('DALUYAN login succeeded.');
        daluyan_clear_login_attempts($key);
        session_regenerate_id(true);
        $_SESSION['user'] = daluyan_safe_user($user);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        daluyan_json(['user' => $_SESSION['user'], 'csrf' => $_SESSION['csrf']]);
    }

    if ($action === 'logout') {
        daluyan_require_user();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Strict'
            ]);
        }
        session_destroy();
        daluyan_json(['ok' => true]);
    }

    if ($action === 'attendance-review') {
        $reviewer = daluyan_require_permission('attendance.approve');
        $requestId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $decision = (string) ($body['decision'] ?? '');
        if (!is_int($requestId) || $requestId < 1 || !in_array($decision, ['approved', 'rejected'], true)) {
            daluyan_json(['error' => 'Attendance request or decision is invalid.'], 422);
        }
        try {
            $result = daluyan_review_attendance_entry($reviewer, $requestId, $decision);
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['request' => $result]);
    }

    if ($action === 'dtn-review') {
        $reviewer = daluyan_current_user();
        if ($reviewer === null) {
            daluyan_json(['error' => 'Authentication required.'], 401);
        }
        if (!daluyan_user_can_review_dtn($reviewer)) {
            daluyan_json(['error' => 'You do not have permission to review DTN requests.'], 403);
        }
        $requestId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $decision = (string) ($body['decision'] ?? '');
        $remarks = trim((string) ($body['remarks'] ?? ''));
        if (!is_int($requestId) || $requestId < 1 || !in_array($decision, ['release', 'reject'], true) || strlen($remarks) > 4000) {
            daluyan_json(['error' => 'DTN request review details are invalid.'], 422);
        }
        try {
            $result = daluyan_review_dtn_request($reviewer, $requestId, $decision, $remarks);
            $result['notificationSent'] = daluyan_send_dtn_notification(
                $requestId,
                $decision === 'release' ? 'release' : 'rejection'
            );
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['request' => $result]);
    }

    if ($action === 'dtn-notify') {
        $reviewer = daluyan_current_user();
        if ($reviewer === null) {
            daluyan_json(['error' => 'Authentication required.'], 401);
        }
        if (!daluyan_user_can_review_dtn($reviewer)) {
            daluyan_json(['error' => 'You do not have permission to send DTN notifications.'], 403);
        }
        $requestId = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $type = (string) ($body['type'] ?? '');
        if (!is_int($requestId) || $requestId < 1 || !in_array($type, ['confirmation', 'release', 'rejection'], true)) {
            daluyan_json(['error' => 'DTN notification details are invalid.'], 422);
        }
        try {
            $sent = daluyan_send_dtn_notification($requestId, $type);
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['sent' => $sent]);
    }

    if ($action === 'event-save') {
        $user = daluyan_require_permission('attendance.manage_events');
        $eventId = null;
        if (array_key_exists('id', $body) && $body['id'] !== null) {
            $validatedId = filter_var($body['id'], FILTER_VALIDATE_INT);
            if (!is_int($validatedId) || $validatedId < 1) {
                daluyan_json(['error' => 'Event identifier is invalid.'], 422);
            }
            $eventId = $validatedId;
        }
        $eventName = daluyan_required_string($body, 'name', 200);
        $eventDate = daluyan_required_string($body, 'date', 10);
        $venue = daluyan_required_string($body, 'venue', 200);
        try {
            $event = daluyan_save_duty_event($user, $eventId, $eventName, $eventDate, $venue);
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['event' => $event], $eventId === null ? 201 : 200);
    }

    if ($action === 'dtn') {
        $user = daluyan_require_permission('dtn.submit_self');
        $requestorName = daluyan_required_string($body, 'requestorName', 200);
        $classification = daluyan_required_string($body, 'classification', 40);
        $position = $classification === 'College Governors' ? '' : daluyan_required_string($body, 'position', 100);
        $documentType = daluyan_required_string($body, 'documentType', 100);
        $projectTitle = daluyan_required_string($body, 'projectTitle', 200);
        $purpose = daluyan_required_string($body, 'purpose', 2000);
        if (($body['privacyConsent'] ?? null) !== true) {
            daluyan_json(['error' => 'Privacy consent is required before submitting this request.'], 422);
        }
        $nameParts = array_map('trim', explode(',', $requestorName));
        if (count($nameParts) !== 3 || in_array('', $nameParts, true)) {
            daluyan_json(['error' => 'Enter the requestor name as Last Name, First Name, Middle Name.'], 422);
        }
        if (!filter_var((string) $user['email'], FILTER_VALIDATE_EMAIL)
            || !str_ends_with(strtolower((string) $user['email']), '@g.batstate-u.edu.ph')
            || !in_array($documentType, daluyan_dtn_document_types(), true)) {
            daluyan_json(['error' => 'The signed-in email or document type is invalid.'], 422);
        }
        try {
            $result = daluyan_create_dtn_request($user, compact('requestorName', 'classification', 'position', 'documentType', 'projectTitle', 'purpose'));
            $result['confirmationSent'] = daluyan_send_dtn_notification($result['id'], 'confirmation');
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['request' => $result], 201);
    }

    if ($action === 'duty') {
        $user = daluyan_require_permission('attendance.submit_self');
        $officerEmail = strtolower(daluyan_required_string($body, 'officerEmail', 254));
        $event = daluyan_required_string($body, 'event', 200);
        $venue = daluyan_required_string($body, 'venue', 200);
        $status = daluyan_required_string($body, 'status', 20);
        if (!filter_var($officerEmail, FILTER_VALIDATE_EMAIL) || !in_array($status, ['check_in', 'check_out', 'on_call'], true)) {
            daluyan_json(['error' => 'Officer or duty status is invalid.'], 422);
        }
        $officer = daluyan_find_user_by_email($officerEmail);
        if ($officer === null || empty($officer['active'])) {
            daluyan_json(['error' => 'Officer was not found in the council directory.'], 422);
        }
        if (strcasecmp($officerEmail, $user['email']) !== 0) {
            $manageableCommittees = array_intersect($user['assignments'] ?? [], $officer['assignments'] ?? []);
            $canManage = $user['role'] === 'adviser'
                || (($user['role'] === 'executive' || daluyan_user_has_assignment($user, 'CommAIRS'))
                    && $manageableCommittees !== []);
            if (!daluyan_user_can($user, 'attendance.submit_any') && !$canManage) {
                daluyan_json(['error' => 'You may log attendance only for your own account or an assigned CommAIRS member.'], 403);
            }
            if ($user['role'] === 'executive' && $manageableCommittees === []) {
                daluyan_json(['error' => 'You may log attendance only for your assigned committee.'], 403);
            }
        }
        try {
            $result = daluyan_submit_attendance_entry($user, $officer, $event, $venue, $status);
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['request' => $result], 201);
    }

    if ($action === 'leave') {
        $user = daluyan_require_permission('leave.submit_self');
        $officerEmail = strtolower(daluyan_required_string($body, 'email', 254));
        $committee = daluyan_required_string($body, 'committee', 40);
        $startDate = daluyan_required_string($body, 'start', 10);
        $endDate = daluyan_required_string($body, 'end', 10);
        $reason = daluyan_required_string($body, 'reason', 2000);
        $validStartDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) === 1 && checkdate((int) substr($startDate, 5, 2), (int) substr($startDate, 8, 2), (int) substr($startDate, 0, 4));
        $validEndDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) === 1 && checkdate((int) substr($endDate, 5, 2), (int) substr($endDate, 8, 2), (int) substr($endDate, 0, 4));
        if (!filter_var($officerEmail, FILTER_VALIDATE_EMAIL) || !str_ends_with($officerEmail, '@g.batstate-u.edu.ph') || !in_array($committee, ['CommAIRS', 'CommCREL', 'CommFIMA', 'CommPROL', 'Higher Executives'], true) || !$validStartDate || !$validEndDate || $startDate > $endDate) {
            daluyan_json(['error' => 'Email or leave dates are invalid.'], 422);
        }
        $officer = daluyan_find_user_by_email($officerEmail);
        if ($officer === null || empty($officer['active'])) {
            daluyan_json(['error' => 'Officer was not found in the council account list.'], 422);
        }
        $committeeKey = $committee === 'Higher Executives' ? 'Executives' : $committee;
        if (!daluyan_user_has_assignment($officer, $committeeKey)) {
            daluyan_json(['error' => 'The selected officer is not assigned to that committee.'], 422);
        }
        if (strcasecmp($officerEmail, $user['email']) !== 0) {
            $manageableCommittees = array_intersect($user['assignments'] ?? [], $officer['assignments'] ?? []);
            $canManage = $user['role'] === 'adviser'
                || (daluyan_user_has_assignment($user, 'CommAIRS') && in_array('CommAIRS', $manageableCommittees, true))
                || ($user['role'] === 'executive' && $manageableCommittees !== []);
            if (!daluyan_user_can($user, 'leave.submit_any') && !$canManage) {
                daluyan_json(['error' => 'You may file leave only for your own account or an assigned CommAIRS member.'], 403);
            }
            if ($user['role'] === 'executive' && $manageableCommittees === []) {
                daluyan_json(['error' => 'You may file leave only for your assigned committee.'], 403);
            }
        } elseif (!daluyan_user_can($user, 'leave.submit_any') && !daluyan_user_has_assignment($user, $committeeKey)) {
            daluyan_json(['error' => 'You may file leave only for your assigned committee.'], 403);
        }
        $request = daluyan_create_leave_request($user, $officer, $committeeKey, $startDate, $endDate, $reason);
        daluyan_json(['request' => $request], 201);
    }

    if (in_array($action, $importActions, true)) {
        $user = daluyan_require_permission('reports.view_all');
        $submitPermissions = [
            'import-dtn' => 'dtn.submit_any',
            'import-duty' => 'attendance.submit_any',
            'import-leave' => 'leave.submit_any'
        ];
        daluyan_require_permission($submitPermissions[$action]);
        if ($action === 'import-duty') {
            daluyan_require_permission('attendance.approve');
        }
        $rows = $body['rows'] ?? null;
        if (!is_array($rows)) {
            daluyan_json(['error' => 'The import must contain a rows array.'], 422);
        }
        try {
            $result = daluyan_import_mechanism_records($user, substr($action, strlen('import-')), $rows);
        } catch (DomainException $error) {
            daluyan_json(['error' => $error->getMessage()], 422);
        }
        daluyan_json(['import' => $result], 201);
    }

    daluyan_json(['error' => 'Unknown action.'], 404);
} catch (Throwable $error) {
    error_log('DALUYAN API error: ' . $error->getMessage());
    daluyan_json(['error' => 'The server could not complete the request.'], 500);
}
