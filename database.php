<?php
declare(strict_types=1);

function daluyan_db(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }
    $dsn = getenv('DALUYAN_DSN');
    $username = getenv('DALUYAN_DB_USER');
    $password = getenv('DALUYAN_DB_PASSWORD');
    if (!is_string($dsn) || $dsn === '' || !is_string($username) || $username === '') {
        throw new RuntimeException('Set DALUYAN_DSN and DALUYAN_DB_USER before starting the application.');
    }
    $connection = new PDO($dsn, $username, is_string($password) ? $password : '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false
    ]);
    return $connection;
}

function daluyan_find_user_by_email(string $email): ?array
{
    $statement = daluyan_db()->prepare(
        'SELECT u.id, u.seed_key, u.name, u.email, u.role_key AS role, u.position, u.password_hash AS passwordHash, u.active, r.dashboard_access AS dashboardAccess
         FROM users u JOIN roles r ON r.role_key = u.role_key WHERE u.email = :email LIMIT 1'
    );
    $statement->execute(['email' => strtolower($email)]);
    $user = $statement->fetch();
    if (!is_array($user)) {
        return null;
    }
    $assignments = daluyan_db()->prepare('SELECT committee_key FROM user_committees WHERE user_id = :user_id ORDER BY is_primary DESC, committee_key');
    $assignments->execute(['user_id' => $user['id']]);
    $user['assignments'] = array_column($assignments->fetchAll(), 'committee_key');
    $user['active'] = (bool) $user['active'];
    $user['dashboardAccess'] = (bool) $user['dashboardAccess'];
    return $user;
}

function daluyan_safe_user(array $user): array
{
    return [
        'id' => (int) $user['id'],
        'name' => (string) $user['name'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
        'position' => (string) ($user['position'] ?? ''),
        'assignments' => $user['assignments'] ?? [],
        'canReviewDtn' => daluyan_user_can_review_dtn($user)
    ];
}

function daluyan_get_directory(): array
{
    $statement = daluyan_db()->query(
        'SELECT u.id AS userId, u.seed_key AS id, u.name, u.position AS role,
                u.directory_category AS directoryCategory, uc.committee_key AS category,
                COALESCE(c.full_title, uc.committee_key, u.position) AS committee,
                u.email, u.tag_color AS tagColor, u.icon
         FROM users u
         LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
         LEFT JOIN committees c ON c.committee_key = uc.committee_key
        WHERE u.directory_visible = 1 ORDER BY u.directory_order, u.id'
    );
    $officers = $statement->fetchAll();
    $assignmentStatement = daluyan_db()->query(
        'SELECT uc.user_id AS userId, uc.committee_key AS category,
                COALESCE(c.full_title, uc.committee_key) AS committee
         FROM user_committees uc
         JOIN users u ON u.id = uc.user_id
         LEFT JOIN committees c ON c.committee_key = uc.committee_key
         WHERE u.directory_visible = 1
           AND (u.directory_category <> \'Executives\' OR uc.is_primary = 1)
         ORDER BY uc.user_id, uc.is_primary DESC, uc.committee_key'
    );
    $assignments = [];
    foreach ($assignmentStatement->fetchAll() as $assignment) {
        $assignments[(int) $assignment['userId']][] = $assignment;
    }

    return array_map(static function (array $officer) use ($assignments): array {
        $userId = (int) $officer['userId'];
        $memberships = $assignments[$userId] ?? [];
        $categories = array_values(array_unique(array_column($memberships, 'category')));
        $committees = array_values(array_unique(array_column($memberships, 'committee')));
        $category = $officer['category'] ?? $officer['directoryCategory'];

        if ($categories === [] && $category !== null && $category !== '') {
            $categories[] = $category;
        }
        if ($committees === []) {
            $committees[] = $officer['committee'];
        }

        return [
            'id' => $officer['id'],
            'name' => $officer['name'],
            'role' => $officer['role'],
            'category' => $category,
            'categories' => $categories,
            'committee' => $officer['committee'],
            'committees' => $committees,
            'email' => $officer['email'],
            'tagColor' => $officer['tagColor'],
            'icon' => $officer['icon']
        ];
    }, $officers);
}

function daluyan_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('daluyan_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}

function daluyan_current_user(): ?array
{
    $sessionUser = $_SESSION['user'] ?? null;
    if (!is_array($sessionUser) || !isset($sessionUser['email'])) {
        return null;
    }
    $user = daluyan_find_user_by_email((string) $sessionUser['email']);
    if ($user === null || !$user['active']) {
        unset($_SESSION['user']);
        return null;
    }
    $_SESSION['user'] = daluyan_safe_user($user);
    return $_SESSION['user'];
}

function daluyan_require_user(array $roles = ['adviser', 'executive', 'officer']): array
{
    $user = daluyan_current_user();
    if ($user === null) {
        daluyan_json(['error' => 'Authentication required.'], 401);
    }
    if (!in_array($user['role'], $roles, true)) {
        daluyan_json(['error' => 'You do not have permission to perform this action.'], 403);
    }
    return $user;
}

function daluyan_user_can(array $user, string $permission): bool
{
    $statement = daluyan_db()->prepare('SELECT 1 FROM role_permissions WHERE role_key = :role_key AND permission_key = :permission_key LIMIT 1');
    $statement->execute(['role_key' => $user['role'], 'permission_key' => $permission]);
    return $statement->fetchColumn() !== false;
}

function daluyan_user_has_assignment(array $user, string $committee): bool
{
    return in_array($committee, $user['assignments'] ?? [], true);
}

function daluyan_dtn_position_options(): array
{
    return [
        'Executive Officers' => [
            'President', 'VPIA (Vice President for Internal Affairs)', 'VPEA (Vice President for External Affairs)',
            'Secretary General', 'Deputy Secretary General', 'Finance Officer', 'Deputy Finance Officer',
            'Auditor', 'Public Relations Officer', 'Business Manager'
        ],
        'Executive Committee' => [
            'CommCAP Head', 'CommCAP Co Head', 'CommCAP Member',
            'CommVIDTO Head', 'CommVIDTO Co-head', 'CommVIDTO Member',
            'CommCREL Head', 'CommCREL Member',
            'CommAACE Head', 'CommAACE Co-Head', 'CommAACE Member',
            'CommPROL Head', 'CommPROL Member',
            'CommFIMA Head', 'CommFIMA Co Head', 'CommFIMA Member',
            'CommAIRS Head', 'CommAIRS Member',
            'CommSSG Head', 'CommSSG Member',
            'CommDRRM Head', 'CommDRRM Co Head', 'CommDRRM Member',
            'CommSDG Head', 'CommSDG Co Head', 'CommSDG Member'
        ],
        'College Governors' => []
    ];
}

function daluyan_dtn_document_types(): array
{
    return [
        'Executive/Board Resolution', 'Joint Resolution', 'Memorandum', 'Endorsement Letter',
        'Request Letter', 'Minutes of the Meeting', 'Copy of the Approved Plan of Activity',
        'Narrative Report', 'Evaluation Report', 'In-Campus Conduct of Activity',
        'Off-Campus Conduct of Activity', 'CHED Memorandum No. 63, Series of 2017 Requirements'
    ];
}

function daluyan_dtn_requestor_committee(string $classification, string $position): ?string
{
    $options = daluyan_dtn_position_options();
    if (!isset($options[$classification]) || ($classification !== 'College Governors' && !in_array($position, $options[$classification], true))) {
        throw new DomainException('The requestor classification or position is invalid.');
    }
    if ($classification === 'College Governors') {
        if ($position !== '') {
            throw new DomainException('College Governors do not have a position selection.');
        }
        return null;
    }
    if ($classification === 'Executive Officers') {
        return 'Executives';
    }
    return preg_replace('/ (?:Head|Co Head|Co-head|Co-Head|Member)$/', '', $position);
}

function daluyan_user_can_review_dtn(array $user): bool
{
    return daluyan_user_can($user, 'dtn.review')
        || (($user['role'] ?? '') === 'officer'
            && daluyan_user_has_assignment($user, 'CommAIRS')
            && in_array($user['position'] ?? '', ['Secretary General', 'Deputy Secretary General', 'CommAIRS Head'], true));
}

function daluyan_require_permission(string $permission): array
{
    $user = daluyan_current_user();
    if ($user === null) {
        daluyan_json(['error' => 'Authentication required.'], 401);
    }
    if (!daluyan_user_can($user, $permission)) {
        daluyan_json(['error' => 'You do not have permission to perform this action.'], 403);
    }
    return $user;
}

function daluyan_workspace_scope(array $user, string $resource): array
{
    if (($user['role'] ?? '') === 'adviser') {
        return ['type' => 'all', 'committees' => []];
    }

    $assignments = array_values(array_unique(array_filter($user['assignments'] ?? [], 'is_string')));
    $isCommAirsMember = in_array('CommAIRS', $assignments, true);
    if ($resource === 'dtn' && $isCommAirsMember) {
        return ['type' => 'all', 'committees' => []];
    }

    $isCommitteeLead = preg_match('/\b(?:co[- ]?head|head)\b/i', (string) ($user['position'] ?? '')) === 1;
    $hasCommitteeScope = ($user['role'] ?? '') === 'executive'
        || $isCommitteeLead
        || ($isCommAirsMember && in_array($resource, ['attendance', 'leave'], true));
    if ($hasCommitteeScope && $assignments !== []) {
        return ['type' => 'committee', 'committees' => $assignments];
    }

    return ['type' => 'self', 'committees' => []];
}

function daluyan_scope_predicate(array $user, string $resource, string $recordUserId, string $parameterPrefix = 'scope'): array
{
    $scope = daluyan_workspace_scope($user, $resource);
    if ($scope['type'] === 'all') {
        return ['sql' => '1 = 1', 'params' => []];
    }
    if ($scope['type'] === 'committee') {
        $placeholders = [];
        $params = [];
        foreach ($scope['committees'] as $index => $committee) {
            $key = $parameterPrefix . '_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = $committee;
        }
        return [
            'sql' => 'EXISTS (SELECT 1 FROM user_committees scope_uc WHERE scope_uc.user_id = ' . $recordUserId
                . ' AND scope_uc.committee_key IN (' . implode(', ', $placeholders) . '))',
            'params' => $params
        ];
    }
    $key = $parameterPrefix . '_user_id';
    return ['sql' => $recordUserId . ' = :' . $key, 'params' => [$key => (int) $user['id']]];
}

function daluyan_committee_directory(): array
{
    $statement = daluyan_db()->query(
        'SELECT c.committee_key AS committeeKey, c.full_title AS name, c.icon,
                u.id AS memberId, u.name AS memberName, u.email, u.position,
                u.directory_order AS directoryOrder, u.active
         FROM committees c
         LEFT JOIN user_committees uc ON uc.committee_key = c.committee_key
         LEFT JOIN users u ON u.id = uc.user_id AND u.directory_visible = 1
             AND (u.directory_category <> \'Executives\' OR c.committee_key = \'Executives\')
         ORDER BY c.full_title, c.committee_key, u.directory_order, u.id'
    );

    $committees = [];
    foreach ($statement->fetchAll() as $row) {
        $committeeKey = (string) $row['committeeKey'];
        if (!isset($committees[$committeeKey])) {
            $committees[$committeeKey] = [
                'key' => $committeeKey,
                'name' => (string) $row['name'],
                'icon' => (string) $row['icon'],
                'members' => []
            ];
        }
        if ($row['memberId'] !== null) {
            $committees[$committeeKey]['members'][] = [
                'id' => (int) $row['memberId'],
                'name' => (string) $row['memberName'],
                'email' => (string) $row['email'],
                'position' => (string) $row['position'],
                'directoryOrder' => (int) $row['directoryOrder'],
                'active' => (bool) $row['active']
            ];
        }
    }

    return array_values($committees);
}

function daluyan_committee_options(): array
{
    $statement = daluyan_db()->query(
        'SELECT committee_key AS `key`, full_title AS name
         FROM committees
         ORDER BY full_title, committee_key'
    );
    return $statement->fetchAll();
}

function daluyan_event_scope_predicate(array $user, string $eventAlias = 'e'): array
{
    if (($user['role'] ?? '') === 'adviser') {
        return ['sql' => '1 = 1', 'params' => []];
    }

    $memberScope = daluyan_scope_predicate($user, 'attendance', 'event_scope_member.user_id', 'event_member_scope');
    return [
        'sql' => '(' . $eventAlias . '.created_by = :event_creator_id OR EXISTS (
            SELECT 1 FROM duty_event_members event_scope_member
            WHERE event_scope_member.event_id = ' . $eventAlias . '.id AND ' . $memberScope['sql'] . '
        ))',
        'params' => ['event_creator_id' => (int) $user['id']] + $memberScope['params']
    ];
}

function daluyan_save_duty_event(array $user, ?int $eventId, string $eventName, string $eventDate, string $venue): array
{
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate) !== 1
        || !checkdate((int) substr($eventDate, 5, 2), (int) substr($eventDate, 8, 2), (int) substr($eventDate, 0, 4))) {
        throw new DomainException('Event date must use YYYY-MM-DD format.');
    }

    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        if ($eventId !== null) {
            $eventScope = daluyan_event_scope_predicate($user);
            $statement = $connection->prepare(
                'SELECT e.id FROM duty_events e WHERE e.id = :event_id AND ' . $eventScope['sql'] . ' FOR UPDATE'
            );
            $statement->execute(['event_id' => $eventId] + $eventScope['params']);
            if ($statement->fetchColumn() === false) {
                throw new DomainException('Event was not found in your attendance access scope.');
            }
            $statement = $connection->prepare(
                'UPDATE duty_events SET event_name = :event_name, event_date = :event_date,
                        venue = :venue, updated_by = :updated_by
                 WHERE id = :event_id'
            );
            $statement->execute([
                'event_name' => $eventName,
                'event_date' => $eventDate,
                'venue' => $venue,
                'updated_by' => $user['id'],
                'event_id' => $eventId
            ]);
        } else {
            $statement = $connection->prepare(
                'INSERT INTO duty_events (event_name, event_date, venue, created_by, updated_by)
                 VALUES (:event_name, :event_date, :venue, :created_by, :updated_by)'
            );
            $statement->execute([
                'event_name' => $eventName,
                'event_date' => $eventDate,
                'venue' => $venue,
                'created_by' => $user['id'],
                'updated_by' => $user['id']
            ]);
            $eventId = (int) $connection->lastInsertId();
        }

        $connection->commit();
        return ['id' => $eventId, 'name' => $eventName, 'date' => $eventDate, 'venue' => $venue];
    } catch (PDOException $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if ($error->getCode() === '23000') {
            throw new DomainException('An event with this name already exists.');
        }
        throw $error;
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

function daluyan_workspace_data(array $user, int $days = 30): array
{
    $days = max(1, min(365, $days));
    $since = (new DateTimeImmutable('-' . $days . ' days', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $connection = daluyan_db();

    $attendanceScope = daluyan_scope_predicate($user, 'attendance', 'a.officer_id');
    $statement = $connection->prepare(
        'SELECT COUNT(*) AS entries, COALESCE(SUM(a.hours), 0) AS hours
         FROM attendance_records a
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql']
    );
    $statement->execute(['since' => $since] + $attendanceScope['params']);
    $summary = $statement->fetch() ?: ['entries' => 0, 'hours' => 0];

    $statement = $connection->prepare(
        'SELECT a.id, u.name, u.position, a.event_name AS event, a.venue, a.status, a.check_in_at AS checkIn,
                a.check_out_at AS checkOut, a.hours
         FROM attendance_records a JOIN users u ON u.id = a.officer_id
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . '
         ORDER BY a.check_in_at DESC, a.id DESC LIMIT 100'
    );
    $statement->execute(['since' => $since] + $attendanceScope['params']);
    $attendance = $statement->fetchAll();

    $dtnScope = daluyan_scope_predicate($user, 'dtn', 'd.requester_id');
    $statement = $connection->prepare(
        'SELECT d.id, d.request_code AS code, d.assigned_dtn AS assignedDtn,
                d.subject, d.document_type AS documentType, d.project_title AS projectTitle,
                d.purpose, d.requestor_name AS requestorName,
                d.requestor_classification AS classification, d.requestor_position AS position,
                COALESCE(d.committee_key, d.requestor_classification) AS committee,
                d.requester_email AS requesterEmail, d.status, d.remarks,
                d.confirmation_sent_at AS confirmationSentAt, d.release_sent_at AS releaseSentAt,
                d.created_at AS createdAt
         FROM dtn_requests d
         WHERE ' . $dtnScope['sql'] . '
         ORDER BY d.created_at DESC, d.id DESC'
    );
    $statement->execute($dtnScope['params']);
    $dtnRequests = $statement->fetchAll();

    $canViewLeave = ($user['role'] ?? '') === 'adviser' || daluyan_user_has_assignment($user, 'CommAIRS');
    $leaveRequests = [];
    if ($canViewLeave) {
        $leaveScope = daluyan_scope_predicate($user, 'leave', 'l.officer_id');
        $statement = $connection->prepare(
            'SELECT l.id, u.name, u.email, l.committee_key AS committee, l.start_date AS startDate,
                    l.end_date AS endDate, l.reason, l.status, l.created_at AS createdAt
             FROM leave_requests l JOIN users u ON u.id = l.officer_id
             WHERE ' . $leaveScope['sql'] . '
             ORDER BY l.created_at DESC, l.id DESC LIMIT 100'
        );
        $statement->execute($leaveScope['params']);
        $leaveRequests = $statement->fetchAll();
    }

    $members = [];
    if (daluyan_user_has_assignment($user, 'CommAIRS')) {
        $statement = $connection->prepare(
            'SELECT u.name, u.email, u.position
             FROM users u JOIN user_committees uc ON uc.user_id = u.id
             WHERE uc.committee_key = :committee AND u.active = 1
               AND u.directory_category <> \'Executives\'
             GROUP BY u.id, u.name, u.email, u.position
             ORDER BY u.directory_order, u.id'
        );
        $statement->execute(['committee' => 'CommAIRS']);
        $members = $statement->fetchAll();
    }

    $attendanceScopeInfo = daluyan_workspace_scope($user, 'attendance');
    return [
        'scope' => [
            'attendance' => $attendanceScopeInfo['type'],
            'dtn' => daluyan_workspace_scope($user, 'dtn')['type'],
            'leave' => daluyan_workspace_scope($user, 'leave')['type'],
            'committees' => $attendanceScopeInfo['committees'],
            'canManageCommAirs' => daluyan_user_has_assignment($user, 'CommAIRS')
        ],
        'periodDays' => $days,
        'attendanceSummary' => [
            'entries' => (int) $summary['entries'],
            'hours' => round((float) $summary['hours'], 2)
        ],
        'attendance' => $attendance,
        'dtnRequests' => $dtnRequests,
        'leaveRequests' => $leaveRequests,
        'commAirsMembers' => $members
    ];
}

function daluyan_json(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function daluyan_read_json_body(int $maximumBytes = 65536): array
{
    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > $maximumBytes) {
        daluyan_json(['error' => 'Request is too large.'], 413);
    }
    $raw = file_get_contents('php://input');
    $body = $raw === false || $raw === '' ? [] : json_decode($raw, true);
    if (!is_array($body)) {
        daluyan_json(['error' => 'Invalid JSON body.'], 400);
    }
    return $body;
}

function daluyan_verify_request(): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '') {
        $originHost = parse_url($origin, PHP_URL_HOST);
        $originPort = parse_url($origin, PHP_URL_PORT);
        $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://';
        $requestUrl = $scheme . ($_SERVER['HTTP_HOST'] ?? '');
        $requestHost = parse_url($requestUrl, PHP_URL_HOST);
        $requestPort = parse_url($requestUrl, PHP_URL_PORT);
        if (!is_string($originHost) || !is_string($requestHost) || strcasecmp($originHost, $requestHost) !== 0 || $originPort !== $requestPort) {
            daluyan_json(['error' => 'Cross-origin request rejected.'], 403);
        }
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals((string) ($_SESSION['csrf'] ?? ''), $token)) {
        daluyan_json(['error' => 'Invalid security token. Refresh and try again.'], 403);
    }
}

function daluyan_required_string(array $body, string $key, int $maxLength = 500): string
{
    $value = trim((string) ($body[$key] ?? ''));
    if ($value === '' || strlen($value) > $maxLength) {
        daluyan_json(['error' => 'A required field is missing or too long.'], 422);
    }
    return $value;
}

function daluyan_record_login_attempt(string $key): void
{
    $statement = daluyan_db()->prepare('INSERT INTO login_attempts (attempt_key, attempted_at) VALUES (:attempt_key, UTC_TIMESTAMP())');
    $statement->execute(['attempt_key' => $key]);
    daluyan_db()->exec('DELETE FROM login_attempts WHERE attempted_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
}

function daluyan_clear_login_attempts(string $key): void
{
    $statement = daluyan_db()->prepare('DELETE FROM login_attempts WHERE attempt_key = :attempt_key');
    $statement->execute(['attempt_key' => $key]);
}

function daluyan_create_dtn_request(array $user, array $request): array
{
    $connection = daluyan_db();
    $classification = $request['classification'];
    $position = $request['position'];
    $committee = daluyan_dtn_requestor_committee($classification, $position);
    if (!in_array($request['documentType'], daluyan_dtn_document_types(), true)) {
        throw new DomainException('The document type is invalid.');
    }
    $code = 'SSC-REQ-' . strtoupper(bin2hex(random_bytes(6)));
    $statement = $connection->prepare(
        'INSERT INTO dtn_requests
            (request_code, subject, committee_key, requester_id, requester_email, description,
             requestor_name, requestor_classification, requestor_position, document_type,
             project_title, purpose, privacy_consent, submitted_by, status)
         VALUES
            (:code, :subject, :committee, :requester_id, :requester_email, :description,
             :requestor_name, :classification, :position, :document_type,
             :project_title, :purpose, 1, :submitted_by, \'pending\')'
    );
    $statement->execute([
        'code' => $code,
        'subject' => $request['projectTitle'],
        'committee' => $committee,
        'requester_id' => $user['id'],
        'requester_email' => $user['email'],
        'description' => $request['purpose'],
        'requestor_name' => $request['requestorName'],
        'classification' => $classification,
        'position' => $position,
        'document_type' => $request['documentType'],
        'project_title' => $request['projectTitle'],
        'purpose' => $request['purpose'],
        'submitted_by' => $user['id']
    ]);
    return [
        'id' => (int) $connection->lastInsertId(),
        'code' => $code,
        'email' => $user['email'],
        'projectTitle' => $request['projectTitle'],
        'status' => 'pending',
        'createdAt' => gmdate(DATE_ATOM)
    ];
}

function daluyan_review_dtn_request(array $reviewer, int $requestId, string $decision, string $remarks): array
{
    if (!in_array($decision, ['release', 'reject'], true)) {
        throw new DomainException('Select a valid DTN review decision.');
    }
    if ($decision === 'reject' && $remarks === '') {
        throw new DomainException('Add a reason before rejecting a DTN request.');
    }
    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        $statement = $connection->prepare('SELECT id, status FROM dtn_requests WHERE id = :id FOR UPDATE');
        $statement->execute(['id' => $requestId]);
        $request = $statement->fetch();
        if (!is_array($request)) {
            throw new DomainException('DTN request was not found.');
        }
        if ($request['status'] !== 'pending') {
            throw new DomainException('This DTN request has already been reviewed.');
        }

        $assignedDtn = null;
        if ($decision === 'release') {
            $year = (int) gmdate('Y');
            $statement = $connection->prepare('INSERT IGNORE INTO dtn_sequences (sequence_year, next_number) VALUES (:year, 1)');
            $statement->execute(['year' => $year]);
            $statement = $connection->prepare('SELECT next_number FROM dtn_sequences WHERE sequence_year = :year FOR UPDATE');
            $statement->execute(['year' => $year]);
            $number = (int) $statement->fetchColumn();
            $statement = $connection->prepare('UPDATE dtn_sequences SET next_number = :next_number WHERE sequence_year = :year');
            $statement->execute(['next_number' => $number + 1, 'year' => $year]);
            $assignedDtn = sprintf('SSC-UIM-%d-%04d', $year, $number);
        }

        $status = $decision === 'release' ? 'released' : 'rejected';
        $statement = $connection->prepare(
            'UPDATE dtn_requests
             SET status = :status, assigned_dtn = :assigned_dtn, remarks = :remarks,
                 reviewed_by = :reviewed_by, reviewed_at = UTC_TIMESTAMP()
             WHERE id = :id AND status = \'pending\''
        );
        $statement->execute([
            'status' => $status,
            'assigned_dtn' => $assignedDtn,
            'remarks' => $remarks,
            'reviewed_by' => $reviewer['id'],
            'id' => $requestId
        ]);
        $connection->commit();
        return ['id' => $requestId, 'status' => $status, 'assignedDtn' => $assignedDtn];
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

function daluyan_send_dtn_notification(int $requestId, string $type): bool
{
    if (!in_array($type, ['confirmation', 'release', 'rejection'], true)) {
        throw new DomainException('Notification type is invalid.');
    }
    $statement = daluyan_db()->prepare(
        'SELECT request_code AS code, requester_email AS email, requestor_name AS name,
                requestor_classification AS classification, requestor_position AS position,
                document_type AS documentType, project_title AS projectTitle, purpose,
                status, assigned_dtn AS assignedDtn, remarks,
                confirmation_sent_at AS confirmationSentAt, release_sent_at AS releaseSentAt,
                rejection_sent_at AS rejectionSentAt,
                created_at AS createdAt
         FROM dtn_requests WHERE id = :id'
    );
    $statement->execute(['id' => $requestId]);
    $request = $statement->fetch();
    if (!is_array($request)) {
        throw new DomainException('DTN request was not found.');
    }
    if (($type === 'release' && $request['status'] !== 'released')
        || ($type === 'rejection' && $request['status'] !== 'rejected')
        || ($type === 'confirmation' && !in_array($request['status'], ['pending', 'released', 'rejected'], true))) {
        throw new DomainException('This notification does not match the request status.');
    }
    $sentAtColumn = [
        'confirmation' => 'confirmationSentAt',
        'release' => 'releaseSentAt',
        'rejection' => 'rejectionSentAt'
    ][$type];
    if ($request[$sentAtColumn] !== null) {
        throw new DomainException('This notification has already been sent.');
    }

    $sender = getenv('DALUYAN_MAIL_FROM');
    if (!function_exists('mail') || !is_string($sender) || filter_var($sender, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }
    $subject = $type === 'confirmation'
        ? 'DTN request received: ' . $request['code']
        : ($type === 'release' ? 'DTN released: ' . $request['assignedDtn'] : 'DTN request update: ' . $request['code']);
    $body = $type === 'confirmation'
        ? "Hello {$request['name']},\r\n\r\nA copy of your SSC Document Tracking Number request is below. It is pending Secretariat review.\r\n\r\nRequest reference: {$request['code']}\r\nSubmitted: {$request['createdAt']}\r\nRequestor: {$request['name']}\r\nEmail: {$request['email']}\r\nClassification: {$request['classification']}\r\nPosition: " . (!empty($request['position']) ? $request['position'] : 'Not applicable') . "\r\nDocument type: {$request['documentType']}\r\nProject/activity: {$request['projectTitle']}\r\nPurpose: {$request['purpose']}\r\nPrivacy consent: Acknowledged\r\nStatus: PENDING\r\n\r\nYou will receive another email when the request is released.\r\n"
        : ($type === 'release'
            ? "Hello {$request['name']},\r\n\r\nYour SSC Document Tracking Number request has been reviewed and released.\r\n\r\nDocument Tracking Number: {$request['assignedDtn']}\r\nRequest reference: {$request['code']}\r\nDocument: {$request['documentType']}\r\nProject/activity: {$request['projectTitle']}\r\nSecretariat remarks: " . ($request['remarks'] !== '' ? $request['remarks'] : 'None') . "\r\n"
            : "Hello {$request['name']},\r\n\r\nYour SSC Document Tracking Number request was not approved.\r\n\r\nRequest reference: {$request['code']}\r\nDocument: {$request['documentType']}\r\nProject/activity: {$request['projectTitle']}\r\nSecretariat remarks: " . ($request['remarks'] !== '' ? $request['remarks'] : 'No reason was recorded.') . "\r\n");
    $headers = "From: {$sender}\r\nContent-Type: text/plain; charset=UTF-8";
    $sent = mail((string) $request['email'], $subject, $body, $headers);
    if ($sent) {
        $field = [
            'confirmation' => 'confirmation_sent_at',
            'release' => 'release_sent_at',
            'rejection' => 'rejection_sent_at'
        ][$type];
        daluyan_db()->exec('UPDATE dtn_requests SET ' . $field . ' = UTC_TIMESTAMP() WHERE id = ' . (int) $requestId);
    }
    return $sent;
}

function daluyan_submit_attendance_entry(array $user, array $officer, string $event, string $venue, string $status): array
{
    $statement = daluyan_db()->prepare(
        "INSERT INTO attendance_entry_requests (officer_id, event_name, venue, duty_action, submitted_by, created_at)
         VALUES (:officer_id, :event_name, :venue, :duty_action, :submitted_by, UTC_TIMESTAMP())"
    );
    $statement->execute([
        'officer_id' => $officer['id'],
        'event_name' => $event,
        'venue' => $venue,
        'duty_action' => $status,
        'submitted_by' => $user['id']
    ]);
    return ['id' => (int) daluyan_db()->lastInsertId(), 'officerName' => $officer['name'], 'officerEmail' => $officer['email'], 'status' => 'pending'];
}

function daluyan_apply_approved_attendance_entry(PDO $connection, array $request, int $reviewerId): void
{
    $officerStatement = $connection->prepare('SELECT id, name, email FROM users WHERE id = :id AND active = 1');
    $officerStatement->execute(['id' => $request['officer_id']]);
    $officer = $officerStatement->fetch();
    if (!is_array($officer)) {
        throw new DomainException('The officer account is no longer active.');
    }

    if ($request['duty_action'] === 'check_out') {
        $statement = $connection->prepare(
            "SELECT id, check_in_at FROM attendance_records
             WHERE officer_id = :officer_id AND status = 'checked_in' AND check_out_at IS NULL
             ORDER BY check_in_at DESC, id DESC LIMIT 1 FOR UPDATE"
        );
        $statement->execute(['officer_id' => $request['officer_id']]);
        $openEntry = $statement->fetch();
        if (!is_array($openEntry)) {
            throw new DomainException('No open check-in was found for this officer when the request was approved.');
        }
        $checkOut = new DateTimeImmutable((string) $request['created_at'], new DateTimeZone('UTC'));
        $checkIn = new DateTimeImmutable((string) $openEntry['check_in_at'], new DateTimeZone('UTC'));
        if ($checkOut < $checkIn) {
            throw new DomainException('The check-out request predates the officer\'s open check-in.');
        }
        $hours = round(($checkOut->getTimestamp() - $checkIn->getTimestamp()) / 3600, 2);
        $statement = $connection->prepare(
            "UPDATE attendance_records SET check_out_at = :check_out, status = 'complete', hours = :hours WHERE id = :id"
        );
        $statement->execute(['check_out' => $checkOut->format('Y-m-d H:i:s'), 'hours' => $hours, 'id' => $openEntry['id']]);
        return;
    }

    $storedStatus = $request['duty_action'] === 'check_in' ? 'checked_in' : 'on_call';
    $statement = $connection->prepare(
        'INSERT INTO attendance_records (officer_id, event_name, venue, status, check_in_at, logged_by)
         VALUES (:officer_id, :event_name, :venue, :status, :check_in_at, :logged_by)'
    );
    $statement->execute([
        'officer_id' => $request['officer_id'],
        'event_name' => $request['event_name'],
        'venue' => $request['venue'],
        'status' => $storedStatus,
        'check_in_at' => $request['created_at'],
        'logged_by' => $reviewerId
    ]);
}

function daluyan_review_attendance_entry(array $reviewer, int $requestId, string $decision): array
{
    $connection = daluyan_db();
    $scope = daluyan_scope_predicate($reviewer, 'attendance', 'r.officer_id');
    $connection->beginTransaction();
    try {
        $statement = $connection->prepare(
            'SELECT r.id, r.officer_id, r.event_name, r.venue, r.duty_action, r.status, r.created_at
             FROM attendance_entry_requests r
             WHERE r.id = :id AND ' . $scope['sql'] . ' FOR UPDATE'
        );
        $statement->execute(['id' => $requestId] + $scope['params']);
        $request = $statement->fetch();
        if (!is_array($request)) {
            throw new DomainException('Attendance entry was not found in your review scope.');
        }
        if ($request['status'] !== 'pending') {
            throw new DomainException('This attendance entry has already been reviewed.');
        }

        if ($decision === 'approved') {
            daluyan_apply_approved_attendance_entry($connection, $request, (int) $reviewer['id']);
        }

        $statement = $connection->prepare(
            'UPDATE attendance_entry_requests
             SET status = :status, reviewed_by = :reviewed_by, reviewed_at = UTC_TIMESTAMP()
             WHERE id = :id AND status = \'pending\''
        );
        $statement->execute(['status' => $decision, 'reviewed_by' => $reviewer['id'], 'id' => $requestId]);
        $connection->commit();
        return ['id' => $requestId, 'status' => $decision];
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

function daluyan_create_leave_request(array $user, array $officer, string $committee, string $startDate, string $endDate, string $reason): array
{
    $statement = daluyan_db()->prepare(
        "INSERT INTO leave_requests (officer_id, committee_key, start_date, end_date, reason, submitted_by, status)
         VALUES (:officer_id, :committee, :start_date, :end_date, :reason, :submitted_by, 'pending')"
    );
    $statement->execute(['officer_id' => $officer['id'], 'committee' => $committee, 'start_date' => $startDate, 'end_date' => $endDate, 'reason' => $reason, 'submitted_by' => $user['id']]);
    return ['id' => (int) daluyan_db()->lastInsertId(), 'officerEmail' => $officer['email'], 'committee' => $committee, 'startDate' => $startDate, 'endDate' => $endDate, 'status' => 'pending'];
}

function daluyan_import_required_text(array $row, string $key, int $rowNumber, int $maxLength): string
{
    $value = $row[$key] ?? null;
    if (!is_string($value) && !is_numeric($value)) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' is required.');
    }
    $value = trim((string) $value);
    if ($value === '' || strlen($value) > $maxLength) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' is required and must be at most ' . $maxLength . ' characters.');
    }
    return $value;
}

function daluyan_import_status(array $row, string $key, int $rowNumber, array $allowed): string
{
    $status = strtolower(daluyan_import_required_text($row, $key, $rowNumber, 20));
    if (!in_array($status, $allowed, true)) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must be one of ' . implode(', ', $allowed) . '.');
    }
    return $status;
}

function daluyan_import_date(array $row, string $key, int $rowNumber): string
{
    $value = daluyan_import_required_text($row, $key, $rowNumber, 10);
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts) !== 1
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must use YYYY-MM-DD format.');
    }
    return $value;
}

function daluyan_import_datetime(array $row, string $key, int $rowNumber): string
{
    $value = daluyan_import_required_text($row, $key, $rowNumber, 19);
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})(?::(\d{2}))?$/', $value, $parts) !== 1
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
        || (int) $parts[4] > 23 || (int) $parts[5] > 59 || (int) ($parts[6] ?? 0) > 59) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must use YYYY-MM-DD HH:MM:SS format.');
    }
    return preg_replace('/T/', ' ', $value, 1) . (strlen($value) === 16 ? ':00' : '');
}

function daluyan_import_officer(array $row, string $key, int $rowNumber): array
{
    $email = strtolower(daluyan_import_required_text($row, $key, $rowNumber, 254));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@g.batstate-u.edu.ph')) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must be a valid university account email.');
    }
    $officer = daluyan_find_user_by_email($email);
    if ($officer === null || empty($officer['active'])) {
        throw new DomainException('Row ' . $rowNumber . ': the account in ' . $key . ' is not active.');
    }
    return $officer;
}

function daluyan_import_require_committee_scope(array $user, array $officer, string $committee, int $rowNumber): void
{
    if (($user['role'] ?? '') === 'adviser') {
        return;
    }
    if (($user['role'] ?? '') !== 'executive'
        || !daluyan_user_has_assignment($user, $committee)
        || !daluyan_user_has_assignment($officer, $committee)) {
        throw new DomainException('Row ' . $rowNumber . ': the officer or committee is outside your import scope.');
    }
}

function daluyan_import_mechanism_records(array $user, string $mechanism, array $rows): array
{
    if (!in_array($mechanism, ['dtn', 'duty', 'leave'], true) || $rows === [] || count($rows) > 100) {
        throw new DomainException('Import must contain between 1 and 100 rows for a supported mechanism.');
    }
    if (!array_is_list($rows)) {
        throw new DomainException('Import rows must be a list of worksheet data rows.');
    }

    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        $normalizedRows = [];
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            if (!is_array($row)) {
                throw new DomainException('Row ' . $rowNumber . ' is not a valid data row.');
            }

            if ($mechanism === 'dtn') {
                $requestorName = daluyan_import_required_text($row, 'requestorName', $rowNumber, 200);
                $classification = daluyan_import_required_text($row, 'classification', $rowNumber, 40);
                $position = trim((string) ($row['position'] ?? ''));
                $email = strtolower(daluyan_import_required_text($row, 'requesterEmail', $rowNumber, 254));
                $documentType = daluyan_import_required_text($row, 'documentType', $rowNumber, 100);
                $projectTitle = daluyan_import_required_text($row, 'projectTitle', $rowNumber, 200);
                $purpose = daluyan_import_required_text($row, 'purpose', $rowNumber, 2000);
                $privacyConsent = filter_var($row['privacyConsent'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($privacyConsent !== true) {
                    throw new DomainException('Row ' . $rowNumber . ': privacyConsent must be true.');
                }
                try {
                    $committee = daluyan_dtn_requestor_committee($classification, $position);
                } catch (DomainException $error) {
                    throw new DomainException('Row ' . $rowNumber . ': ' . $error->getMessage());
                }
                if (!in_array($documentType, daluyan_dtn_document_types(), true)
                    || !filter_var($email, FILTER_VALIDATE_EMAIL)
                    || !str_ends_with($email, '@g.batstate-u.edu.ph')) {
                    throw new DomainException('Row ' . $rowNumber . ': documentType or requesterEmail is invalid.');
                }
                $requester = daluyan_find_user_by_email($email);
                if ($requester === null || empty($requester['active'])) {
                    throw new DomainException('Row ' . $rowNumber . ': requesterEmail is not an active council account.');
                }
                if ($committee !== null) {
                    daluyan_import_require_committee_scope($user, $requester, $committee, $rowNumber);
                } elseif (($user['role'] ?? '') !== 'adviser') {
                    throw new DomainException('Row ' . $rowNumber . ': only an adviser may import a College Governors request.');
                }
                $normalizedRows[] = compact('requestorName', 'classification', 'position', 'email', 'documentType', 'projectTitle', 'purpose', 'privacyConsent', 'requester', 'committee');
                continue;
            }

            if ($mechanism === 'duty') {
                $officer = daluyan_import_officer($row, 'officerEmail', $rowNumber);
                $event = daluyan_import_required_text($row, 'event', $rowNumber, 200);
                $venue = daluyan_import_required_text($row, 'venue', $rowNumber, 200);
                $action = daluyan_import_status($row, 'action', $rowNumber, ['check_in', 'check_out', 'on_call']);
                $approvalStatus = daluyan_import_status($row, 'approvalStatus', $rowNumber, ['pending', 'approved', 'rejected']);
                $createdAt = daluyan_import_datetime($row, 'createdAt', $rowNumber);
                if (($user['role'] ?? '') !== 'adviser'
                    && (($user['role'] ?? '') !== 'executive'
                        || array_intersect($user['assignments'] ?? [], $officer['assignments'] ?? []) === [])) {
                    throw new DomainException('Row ' . $rowNumber . ': officer is outside your import scope.');
                }
                $normalizedRows[] = compact('officer', 'event', 'venue', 'action', 'approvalStatus', 'createdAt') + ['rowNumber' => $rowNumber];
                continue;
            }

            $officer = daluyan_import_officer($row, 'officerEmail', $rowNumber);
            $committee = daluyan_import_required_text($row, 'committee', $rowNumber, 40);
            $startDate = daluyan_import_date($row, 'startDate', $rowNumber);
            $endDate = daluyan_import_date($row, 'endDate', $rowNumber);
            $reason = daluyan_import_required_text($row, 'reason', $rowNumber, 2000);
            $status = daluyan_import_status($row, 'status', $rowNumber, ['pending', 'approved', 'rejected']);
            if (!in_array($committee, ['CommAIRS', 'CommCREL', 'CommFIMA', 'CommPROL', 'Higher Executives'], true)
                || $startDate > $endDate) {
                throw new DomainException('Row ' . $rowNumber . ': committee or leave dates are invalid.');
            }
            $committeeKey = $committee === 'Higher Executives' ? 'Executives' : $committee;
            if (!daluyan_user_has_assignment($officer, $committeeKey)) {
                throw new DomainException('Row ' . $rowNumber . ': the officer is not assigned to the selected committee.');
            }
            daluyan_import_require_committee_scope($user, $officer, $committeeKey, $rowNumber);
            $normalizedRows[] = compact('officer', 'committeeKey', 'startDate', 'endDate', 'reason', 'status');
        }

        if ($mechanism === 'dtn') {
            $statement = $connection->prepare(
                'INSERT INTO dtn_requests
                    (request_code, subject, committee_key, requester_id, requester_email, description,
                     requestor_name, requestor_classification, requestor_position, document_type,
                     project_title, purpose, privacy_consent, submitted_by, status)
                 VALUES
                    (:code, :subject, :committee, :requester_id, :requester_email, :description,
                     :requestor_name, :classification, :position, :document_type,
                     :project_title, :purpose, :privacy_consent, :submitted_by, \'pending\')'
            );
            foreach ($normalizedRows as $row) {
                $statement->execute([
                    'code' => 'SSC-REQ-' . strtoupper(bin2hex(random_bytes(6))),
                    'subject' => $row['projectTitle'],
                    'committee' => $row['committee'],
                    'requester_id' => $row['requester']['id'],
                    'requester_email' => $row['email'],
                    'description' => $row['purpose'],
                    'requestor_name' => $row['requestorName'],
                    'classification' => $row['classification'],
                    'position' => $row['position'],
                    'document_type' => $row['documentType'],
                    'project_title' => $row['projectTitle'],
                    'purpose' => $row['purpose'],
                    'privacy_consent' => $row['privacyConsent'] ? 1 : 0,
                    'submitted_by' => $user['id']
                ]);
            }
        } elseif ($mechanism === 'duty') {
            usort($normalizedRows, static function (array $first, array $second): int {
                $timeOrder = strcmp($first['createdAt'], $second['createdAt']);
                return $timeOrder !== 0 ? $timeOrder : $first['rowNumber'] <=> $second['rowNumber'];
            });
            $statement = $connection->prepare(
                'INSERT INTO attendance_entry_requests (officer_id, event_name, venue, duty_action, submitted_by, status, reviewed_by, created_at, reviewed_at)
                 VALUES (:officer_id, :event_name, :venue, :duty_action, :submitted_by, :status, :reviewed_by, :created_at, :reviewed_at)'
            );
            foreach ($normalizedRows as $row) {
                $reviewed = $row['approvalStatus'] !== 'pending';
                $statement->execute([
                    'officer_id' => $row['officer']['id'],
                    'event_name' => $row['event'],
                    'venue' => $row['venue'],
                    'duty_action' => $row['action'],
                    'submitted_by' => $user['id'],
                    'status' => $row['approvalStatus'],
                    'reviewed_by' => $reviewed ? $user['id'] : null,
                    'created_at' => $row['createdAt'],
                    'reviewed_at' => $reviewed ? gmdate('Y-m-d H:i:s') : null
                ]);
                if ($row['approvalStatus'] === 'approved') {
                    try {
                        daluyan_apply_approved_attendance_entry($connection, [
                            'officer_id' => $row['officer']['id'],
                            'event_name' => $row['event'],
                            'venue' => $row['venue'],
                            'duty_action' => $row['action'],
                            'created_at' => $row['createdAt']
                        ], (int) $user['id']);
                    } catch (DomainException $error) {
                        throw new DomainException('Row ' . $row['rowNumber'] . ': ' . $error->getMessage(), 0, $error);
                    }
                }
            }
        } else {
            $statement = $connection->prepare(
                'INSERT INTO leave_requests (officer_id, committee_key, start_date, end_date, reason, submitted_by, status)
                 VALUES (:officer_id, :committee, :start_date, :end_date, :reason, :submitted_by, :status)'
            );
            foreach ($normalizedRows as $row) {
                $statement->execute([
                    'officer_id' => $row['officer']['id'],
                    'committee' => $row['committeeKey'],
                    'start_date' => $row['startDate'],
                    'end_date' => $row['endDate'],
                    'reason' => $row['reason'],
                    'submitted_by' => $user['id'],
                    'status' => $row['status']
                ]);
            }
        }

        $connection->commit();
        return ['mechanism' => $mechanism, 'imported' => count($normalizedRows)];
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

function daluyan_dashboard_stats(int $days, array $user, ?string $event = null, bool $includeTrackerData = false): array
{
    $days = max(1, min(365, $days));
    $connection = daluyan_db();
    $since = (new DateTimeImmutable('-' . $days . ' days', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $attendanceScope = daluyan_scope_predicate($user, 'attendance', 'a.officer_id');
    $attendanceApprovalScope = daluyan_scope_predicate($user, 'attendance', 'r.officer_id');
    $attendanceEventFilter = '';
    $attendanceParams = ['since' => $since] + $attendanceScope['params'];
    $approvalEventFilter = '';
    $approvalParams = $attendanceApprovalScope['params'];
    if ($event !== null) {
        $attendanceEventFilter = ' AND a.event_name = :attendance_event';
        $attendanceParams['attendance_event'] = $event;
        $approvalEventFilter = ' AND r.event_name = :approval_event';
        $approvalParams['approval_event'] = $event;
    }
    $statement = $connection->prepare(
        "SELECT COUNT(*) AS entries, COUNT(DISTINCT a.officer_id) AS officers,
                COALESCE(SUM(a.hours), 0) AS hours,
                COALESCE(SUM(CASE WHEN a.status = 'complete' THEN 1 ELSE 0 END), 0) AS completedEntries,
                COALESCE(SUM(CASE WHEN a.status = 'checked_in' THEN 1 ELSE 0 END), 0) AS openEntries,
                COALESCE(SUM(CASE WHEN a.status = 'on_call' THEN 1 ELSE 0 END), 0) AS onCallEntries
         FROM attendance_records a
         WHERE a.check_in_at >= :since AND " . $attendanceScope['sql'] . $attendanceEventFilter
    );
    $statement->execute($attendanceParams);
    $summary = $statement->fetch() ?: [
        'entries' => 0, 'officers' => 0, 'hours' => 0,
        'completedEntries' => 0, 'openEntries' => 0, 'onCallEntries' => 0
    ];

    $committees = daluyan_workspace_scope($user, 'attendance')['committees'];
    $committeeFilter = '';
    $committeeParams = [];
    $committeeEventFilter = '';
    $committeeQueryParams = ['since' => $since];
    if (daluyan_workspace_scope($user, 'attendance')['type'] !== 'all') {
        $committeePlaceholders = [];
        foreach ($committees as $index => $committee) {
            $key = 'committee_' . $index;
            $committeePlaceholders[] = ':' . $key;
            $committeeParams[$key] = $committee;
        }
        $committeeFilter = $committeePlaceholders === []
            ? ' AND 1 = 0'
            : ' AND c.committee_key IN (' . implode(', ', $committeePlaceholders) . ')';
    }
    $committeeQueryParams += $committeeParams;
    if ($event !== null) {
        $committeeEventFilter = ' AND a.event_name = :committee_event';
        $committeeQueryParams['committee_event'] = $event;
    }
    $statement = $connection->prepare(
        'SELECT c.committee_key AS committee, COUNT(a.id) AS entries, COUNT(DISTINCT a.officer_id) AS officers, COALESCE(SUM(a.hours), 0) AS hours
         FROM committees c
         LEFT JOIN user_committees uc ON uc.committee_key = c.committee_key
         LEFT JOIN attendance_records a ON a.officer_id = uc.user_id AND a.check_in_at >= :since' . $committeeEventFilter . '
         WHERE c.committee_key IN (\'Executives\', \'CommAIRS\', \'CommCREL\', \'CommFIMA\', \'CommPROL\')
         ' . $committeeFilter . '
         GROUP BY c.committee_key ORDER BY c.committee_key'
    );
    $statement->execute($committeeQueryParams);
    $byCommittee = array_map(static fn(array $row): array => [
        'committee' => (string) $row['committee'],
        'entries' => (int) $row['entries'],
        'officers' => (int) $row['officers'],
        'hours' => round((float) $row['hours'], 2)
    ], $statement->fetchAll());

    $statement = $connection->prepare(
        'SELECT DATE(a.check_in_at) AS activityDate, COUNT(*) AS entries, COALESCE(SUM(a.hours), 0) AS hours
         FROM attendance_records a
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . $attendanceEventFilter . '
         GROUP BY DATE(a.check_in_at) ORDER BY activityDate ASC'
    );
    $statement->execute($attendanceParams);
    $attendanceByDay = array_map(static fn(array $row): array => [
        'date' => (string) $row['activityDate'],
        'entries' => (int) $row['entries'],
        'hours' => round((float) $row['hours'], 2)
    ], $statement->fetchAll());

    $statement = $connection->prepare(
        'SELECT a.event_name AS event, COUNT(*) AS entries, COUNT(DISTINCT a.officer_id) AS officers,
                COALESCE(SUM(a.hours), 0) AS hours
         FROM attendance_records a
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . $attendanceEventFilter . '
         GROUP BY a.event_name ORDER BY hours DESC, entries DESC, event ASC LIMIT 8'
    );
    $statement->execute($attendanceParams);
    $topAttendanceEvents = array_map(static fn(array $row): array => [
        'event' => (string) $row['event'],
        'entries' => (int) $row['entries'],
        'officers' => (int) $row['officers'],
        'hours' => round((float) $row['hours'], 2)
    ], $statement->fetchAll());

    $leaveScope = daluyan_scope_predicate($user, 'leave', 'l.officer_id');
    $statement = $connection->prepare("SELECT COUNT(*) FROM leave_requests l WHERE l.status = 'pending' AND " . $leaveScope['sql']);
    $statement->execute($leaveScope['params']);
    $pending = (int) $statement->fetchColumn();
    $statement = $connection->prepare(
        'SELECT l.id, u.name, u.email, l.committee_key AS committee, l.start_date AS startDate,
                l.end_date AS endDate, l.reason, l.status, l.created_at AS createdAt
         FROM leave_requests l JOIN users u ON u.id = l.officer_id
         WHERE ' . $leaveScope['sql'] . '
         ORDER BY l.created_at DESC, l.id DESC LIMIT 100'
    );
    $statement->execute($leaveScope['params']);
    $leaveRequestList = $statement->fetchAll();
    foreach ($leaveRequestList as &$request) {
        $request['id'] = (int) $request['id'];
    }
    unset($request);

    $dtnScope = daluyan_scope_predicate($user, 'dtn', 'd.requester_id');
    $statement = $connection->prepare(
        'SELECT d.id, d.request_code AS code, d.assigned_dtn AS assignedDtn,
                d.subject, d.document_type AS documentType, d.project_title AS projectTitle,
                d.purpose, d.requestor_name AS requestorName,
                d.requestor_classification AS classification, d.requestor_position AS position,
                COALESCE(d.committee_key, d.requestor_classification) AS committee,
                d.requester_email AS requesterEmail, d.status, d.remarks,
                d.confirmation_sent_at AS confirmationSentAt, d.release_sent_at AS releaseSentAt,
                d.created_at AS createdAt
         FROM dtn_requests d
         WHERE ' . $dtnScope['sql'] . '
         ORDER BY d.created_at DESC, d.id DESC LIMIT 100'
    );
    $statement->execute($dtnScope['params']);
    $dtnRequests = $statement->fetchAll();

    $eventOptions = [];
    $attendanceRecordList = [];
    $eventList = [];
    if ($includeTrackerData) {
        $eventOptionSet = [];
        $managedEventScope = daluyan_event_scope_predicate($user);
        $eventOptionQueries = [
            ['SELECT DISTINCT a.event_name AS event FROM attendance_records a WHERE ' . $attendanceScope['sql'], $attendanceScope['params']],
            ["SELECT DISTINCT r.event_name AS event FROM attendance_entry_requests r WHERE r.status = 'pending' AND " . $attendanceApprovalScope['sql'], $attendanceApprovalScope['params']],
            ['SELECT e.event_name AS event FROM duty_events e WHERE ' . $managedEventScope['sql'], $managedEventScope['params']]
        ];
        foreach ($eventOptionQueries as [$query, $params]) {
            $statement = $connection->prepare($query);
            $statement->execute($params);
            foreach ($statement->fetchAll() as $row) {
                $eventName = (string) $row['event'];
                if ($eventName !== '') {
                    $eventOptionSet[$eventName] = true;
                }
            }
        }
        $eventOptions = array_keys($eventOptionSet);
        sort($eventOptions, SORT_NATURAL | SORT_FLAG_CASE);

        $statement = $connection->prepare(
            'SELECT a.id, u.name, u.email, u.position,
                    COALESCE(c.full_title, uc.committee_key, \'\') AS committee,
                    a.event_name AS event, a.venue, a.status, a.check_in_at AS checkIn,
                    a.check_out_at AS checkOut, a.hours
             FROM attendance_records a
             JOIN users u ON u.id = a.officer_id
             LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
             LEFT JOIN committees c ON c.committee_key = uc.committee_key
             WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . $attendanceEventFilter . '
             ORDER BY a.check_in_at DESC, a.id DESC LIMIT 100'
        );
        $statement->execute($attendanceParams);
        $attendanceRecordList = $statement->fetchAll();
        foreach ($attendanceRecordList as &$record) {
            $record['id'] = (int) $record['id'];
            $record['hours'] = (float) $record['hours'];
        }
        unset($record);

        $assignedCountScope = daluyan_scope_predicate($user, 'attendance', 'assigned_count_user.id', 'assigned_count_scope');
        $eventAttendanceScope = daluyan_scope_predicate($user, 'attendance', 'event_attendance.officer_id', 'event_attendance_scope');
        $eventActivityScope = daluyan_scope_predicate($user, 'attendance', 'event_activity.officer_id', 'event_activity_scope');
        $eventListParams = $managedEventScope['params']
            + $assignedCountScope['params']
            + $eventAttendanceScope['params']
            + $eventActivityScope['params'];
        $statement = $connection->prepare(
            'SELECT e.id, e.event_name AS name, e.event_date AS eventDate, e.venue,
                    (SELECT COUNT(*) FROM duty_event_members assigned_count
                     JOIN users assigned_count_user ON assigned_count_user.id = assigned_count.user_id AND assigned_count_user.active = 1
                     WHERE assigned_count.event_id = e.id AND ' . $assignedCountScope['sql'] . ') AS assigned,
                    (SELECT COUNT(DISTINCT event_attendance.officer_id) FROM attendance_records event_attendance
                     WHERE event_attendance.event_name = e.event_name AND event_attendance.venue = e.venue
                       AND DATE(DATE_ADD(event_attendance.check_in_at, INTERVAL 8 HOUR)) = e.event_date
                       AND event_attendance.status IN (\'checked_in\', \'complete\')
                       AND ' . $eventAttendanceScope['sql'] . ') AS presentLate,
                    (SELECT MAX(event_activity.check_in_at) FROM attendance_records event_activity
                     WHERE event_activity.event_name = e.event_name AND event_activity.venue = e.venue
                       AND DATE(DATE_ADD(event_activity.check_in_at, INTERVAL 8 HOUR)) = e.event_date
                       AND ' . $eventActivityScope['sql'] . ') AS lastActivity
             FROM duty_events e
             WHERE ' . $managedEventScope['sql'] . '
             ORDER BY e.event_date DESC, e.event_name ASC LIMIT 100'
        );
        $statement->execute($eventListParams);
        $eventList = $statement->fetchAll();
        $today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d');
        foreach ($eventList as &$eventRecord) {
            $eventRecord['id'] = (int) $eventRecord['id'];
            $eventRecord['assigned'] = (int) $eventRecord['assigned'];
            $eventRecord['presentLate'] = (int) $eventRecord['presentLate'];
            $eventRecord['isActive'] = (string) $eventRecord['eventDate'] === $today;
            $eventRecord['managed'] = true;
        }
        unset($eventRecord);

        $legacyAttendanceScope = daluyan_scope_predicate($user, 'attendance', 'a.officer_id', 'legacy_event_scope');
        $statement = $connection->prepare(
            'SELECT a.event_name AS name, DATE(DATE_ADD(a.check_in_at, INTERVAL 8 HOUR)) AS eventDate, a.venue,
                    COUNT(DISTINCT CASE WHEN a.status IN (\'checked_in\', \'complete\') THEN a.officer_id END) AS presentLate,
                    MAX(a.check_in_at) AS lastActivity
             FROM attendance_records a
             WHERE ' . $legacyAttendanceScope['sql'] . '
               AND NOT EXISTS (
                   SELECT 1 FROM duty_events existing_event
                   WHERE existing_event.event_name = a.event_name
                     AND existing_event.event_date = DATE(DATE_ADD(a.check_in_at, INTERVAL 8 HOUR))
                     AND existing_event.venue = a.venue
               )
             GROUP BY a.event_name, DATE(DATE_ADD(a.check_in_at, INTERVAL 8 HOUR)), a.venue
             ORDER BY eventDate DESC, name ASC LIMIT 100'
        );
        $statement->execute($legacyAttendanceScope['params']);
        foreach ($statement->fetchAll() as $legacyEvent) {
            $legacyEvent['id'] = null;
            $legacyEvent['assigned'] = 0;
            $legacyEvent['presentLate'] = (int) $legacyEvent['presentLate'];
            $legacyEvent['isActive'] = (string) $legacyEvent['eventDate'] === $today;
            $legacyEvent['managed'] = false;
            $eventList[] = $legacyEvent;
        }
        usort($eventList, static function (array $first, array $second): int {
            $dateOrder = strcmp((string) $second['eventDate'], (string) $first['eventDate']);
            return $dateOrder !== 0 ? $dateOrder : strcasecmp((string) $first['name'], (string) $second['name']);
        });
        $eventList = array_slice($eventList, 0, 100);
    }

    $statement = $connection->prepare(
        "SELECT r.id, u.name, u.email, r.event_name AS event, r.venue, r.duty_action AS dutyAction,
                r.created_at AS createdAt, COALESCE(c.full_title, uc.committee_key, '') AS committee
         FROM attendance_entry_requests r
         JOIN users u ON u.id = r.officer_id
         LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
         LEFT JOIN committees c ON c.committee_key = uc.committee_key
         WHERE r.status = 'pending' AND " . $attendanceApprovalScope['sql'] . $approvalEventFilter . "
         ORDER BY r.created_at ASC, r.id ASC LIMIT 100"
    );
    $statement->execute($approvalParams);
    $attendanceApprovals = $statement->fetchAll();
    foreach ($attendanceApprovals as &$request) {
        $request['id'] = (int) $request['id'];
    }
    unset($request);

    $activity = [];
    $activityQueries = [
        [
            "SELECT 'Attendance' AS type, COALESCE(u.name, u.email) AS subject, a.event_name AS detail, c.committee_key AS committee, a.status, COALESCE(a.check_out_at, a.check_in_at) AS created_at
             FROM attendance_records a JOIN users u ON u.id = a.officer_id LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1 LEFT JOIN committees c ON c.committee_key = uc.committee_key
             WHERE " . $attendanceScope['sql'] . ' ORDER BY created_at DESC LIMIT 100',
            $attendanceScope['params']
        ],
        [
            "SELECT 'DTN request' AS type, d.request_code AS subject, d.subject AS detail, d.committee_key AS committee, d.status, d.created_at FROM dtn_requests d
             WHERE " . daluyan_scope_predicate($user, 'dtn', 'd.requester_id')['sql'] . ' ORDER BY d.created_at DESC LIMIT 100',
            daluyan_scope_predicate($user, 'dtn', 'd.requester_id')['params']
        ],
        [
            "SELECT 'Leave request' AS type, u.email AS subject, CONCAT(l.start_date, ' to ', l.end_date) AS detail, l.committee_key AS committee, l.status, l.created_at FROM leave_requests l JOIN users u ON u.id = l.officer_id
             WHERE " . $leaveScope['sql'] . ' ORDER BY l.created_at DESC LIMIT 100',
            $leaveScope['params']
        ]
    ];
    foreach ($activityQueries as [$query, $params]) {
        $statement = $connection->prepare($query);
        $statement->execute($params);
        foreach ($statement->fetchAll() as $row) {
            $activity[] = [
                'type' => (string) $row['type'], 'subject' => (string) $row['subject'],
                'detail' => (string) $row['detail'], 'committee' => (string) ($row['committee'] ?? ''),
                'status' => (string) $row['status'],
                'createdAt' => (new DateTimeImmutable((string) $row['created_at'], new DateTimeZone('UTC')))->format(DATE_ATOM)
            ];
        }
    }
    $canReviewFunds = in_array($user['role'] ?? '', ['adviser', 'executive'], true)
        || in_array('CommFIMA', $user['assignments'] ?? [], true);
    $pendingFundRequests = 0;
    if ($canReviewFunds) {
        $fundQuery = $connection->query("SELECT 'Fund request' AS type, request_code AS subject, CONCAT(event_name, ' · PHP ', FORMAT(total_amount, 2)) AS detail, 'CommFIMA' AS committee, status, created_at FROM fund_requests ORDER BY created_at DESC LIMIT 100");
        foreach ($fundQuery->fetchAll() as $row) {
            $activity[] = [
                'type' => (string) $row['type'], 'subject' => (string) $row['subject'],
                'detail' => (string) $row['detail'], 'committee' => (string) $row['committee'],
                'status' => (string) $row['status'],
                'createdAt' => (new DateTimeImmutable((string) $row['created_at'], new DateTimeZone('UTC')))->format(DATE_ATOM)
            ];
        }
        $pendingFundRequests = (int) $connection->query("SELECT COUNT(*) FROM fund_requests WHERE status = 'pending'")->fetchColumn();
    }
    usort($activity, static fn(array $first, array $second): int => strcmp($second['createdAt'], $first['createdAt']));

    $statement = $connection->prepare('SELECT COUNT(*) FROM dtn_requests d WHERE ' . $dtnScope['sql']);
    $statement->execute($dtnScope['params']);
    return [
        'period' => ['from' => (new DateTimeImmutable($since, new DateTimeZone('UTC')))->format(DATE_ATOM), 'to' => gmdate(DATE_ATOM)],
        'attendanceEntries' => (int) $summary['entries'], 'activeOfficers' => (int) $summary['officers'],
        'dutyHours' => round((float) $summary['hours'], 2), 'pendingLeaves' => $pending,
        'pendingFundRequests' => $pendingFundRequests,
        'dtnRequests' => (int) $statement->fetchColumn(),
        'dtnRequestList' => $dtnRequests, 'attendanceApprovals' => $attendanceApprovals,
        'committeeOptions' => daluyan_committee_options(),
        'eventOptions' => $eventOptions,
        'attendanceRecordList' => $attendanceRecordList,
        'eventList' => $eventList,
        'leaveRequestList' => $leaveRequestList,
        'byCommittee' => $byCommittee,
        'attendanceReport' => [
            'completedEntries' => (int) $summary['completedEntries'],
            'openEntries' => (int) $summary['openEntries'],
            'onCallEntries' => (int) $summary['onCallEntries'],
            'byDay' => $attendanceByDay,
            'topEvents' => $topAttendanceEvents
        ],
        'recentActivity' => array_slice($activity, 0, 100)
    ];
}

function daluyan_set_user_password(string $email, string $password, bool $onlyPending): string
{
    $user = daluyan_find_user_by_email($email);
    if ($user === null) {
        return 'missing';
    }
    if ($onlyPending && !empty($user['passwordHash'])) {
        return 'already_active';
    }
    $statement = daluyan_db()->prepare('UPDATE users SET password_hash = :password_hash, active = 1 WHERE id = :id');
    $statement->execute(['password_hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $user['id']]);
    return $onlyPending ? 'activated' : 'updated';
}

function daluyan_disable_user(string $email): bool
{
    $statement = daluyan_db()->prepare('UPDATE users SET active = 0 WHERE email = :email');
    $statement->execute(['email' => strtolower($email)]);
    return $statement->rowCount() > 0;
}

function daluyan_add_user(string $email, string $name, string $role, string $password, ?string $committee): bool
{
    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
    $statement = daluyan_db()->prepare('INSERT INTO users (name, email, role_key, position, directory_category, directory_visible, password_hash, active) VALUES (:name, :email, :role, :position, :category, 0, :password_hash, 1)');
    $statement->execute(['name' => $name, 'email' => strtolower($email), 'role' => $role, 'position' => ucfirst($role), 'category' => ucfirst($role), 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        $userId = (int) $connection->lastInsertId();
        if ($committee !== null) {
            $assignment = $connection->prepare('INSERT INTO user_committees (user_id, committee_key, is_primary) VALUES (:user_id, :committee, 1)');
            $assignment->execute(['user_id' => $userId, 'committee' => $committee]);
        }
        $connection->commit();
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
    return true;
}
