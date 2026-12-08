<?php
declare(strict_types=1);

function daluyan_db(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $envPath = __DIR__ . '/.env';
    if (is_file($envPath)) {
        foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            [$key, $val] = array_map('trim', explode('=', $line, 2));
            $val = trim($val, " \t\n\r\0\x0B'\"");
            if ($key !== '' && !isset($_ENV[$key])) {
                $_ENV[$key] = $val;
            }
        }
    }

    $dsn = $_ENV['DALUYAN_DSN'] ?? $_SERVER['DALUYAN_DSN'] ?? getenv('DALUYAN_DSN');
    $username = $_ENV['DALUYAN_DB_USER'] ?? $_SERVER['DALUYAN_DB_USER'] ?? getenv('DALUYAN_DB_USER');
    $password = $_ENV['DALUYAN_DB_PASSWORD'] ?? $_SERVER['DALUYAN_DB_PASSWORD'] ?? getenv('DALUYAN_DB_PASSWORD');

    if (!is_string($dsn) || $dsn === '' || !is_string($username) || $username === '') {
        throw new RuntimeException('Set DALUYAN_DSN and DALUYAN_DB_USER before starting the application.');
    }

    $connection = new PDO($dsn, $username, is_string($password) ? $password : '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ]);

    return $connection;
}

/**
 * The activation tab shows an account's current password back to the adviser
 * or executive who issued it. Sign-in still verifies the one-way bcrypt hash;
 * this sealed copy of the last password that was set lets the credential be
 * re-shared without a reset. The key lives in DALUYAN_PASSWORD_KEY, so a
 * database export alone never reveals a password.
 */
function daluyan_password_key(): ?string
{
    // Read the key the same way the connection reads its own settings: the
    // .env bootstrap below fills $_ENV for scripts that never go through the
    // framework, and getenv() covers the requests that do. Consulting only
    // getenv() left the password view empty on those scripts.
    $key = $_ENV['DALUYAN_PASSWORD_KEY'] ?? $_SERVER['DALUYAN_PASSWORD_KEY'] ?? getenv('DALUYAN_PASSWORD_KEY');
    if (!is_string($key) || strlen($key) < 32 || !function_exists('openssl_encrypt')) {
        return null;
    }
    return hash('sha256', $key, true);
}

/**
 * Seal a freshly issued password for the password view. Returns null when the
 * key is missing or the password is blank, which leaves the column untouched.
 */
function daluyan_password_seal(string $password): ?string
{
    $key = daluyan_password_key();
    if ($key === null || $password === '') {
        return null;
    }
    $iv = random_bytes(12);
    $tag = '';
    $sealed = openssl_encrypt($password, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    if (!is_string($sealed)) {
        return null;
    }
    return base64_encode($iv . $tag . $sealed);
}

/**
 * Read a sealed password back for the activation dialog. An unreadable value
 * (key rotated, column written by an older install) reads as "not recorded",
 * so the dialog asks for a new password instead of failing.
 */
function daluyan_password_unseal(?string $sealed): string
{
    $key = daluyan_password_key();
    if ($key === null || !is_string($sealed) || $sealed === '') {
        return '';
    }
    $raw = base64_decode($sealed, true);
    if (!is_string($raw) || strlen($raw) <= 28) {
        return '';
    }
    $password = openssl_decrypt(
        substr($raw, 28),
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        substr($raw, 0, 12),
        substr($raw, 12, 16)
    );
    return is_string($password) ? $password : '';
}

/**
 * Keep the recorded password in step with the one that actually opens an
 * account.
 *
 * A bcrypt hash cannot be read back, so an account provisioned before the
 * password view existed carried no credential the Activation dialog could show.
 * Sign-in is the one moment the plaintext passes through the server, so the
 * sealed copy is written there: the dialog shows the password the officer
 * really uses from the next sign-in on, and a copy left stale by a reset made
 * outside the workspace is corrected as soon as that password is used.
 */
function daluyan_record_signed_in_password(array $user, string $password): void
{
    if ($password === '' || !isset($user['id'])) {
        return;
    }
    try {
        $connection = daluyan_db();
        $statement = $connection->prepare('SELECT password_issued FROM users WHERE id = :id');
        $statement->execute(['id' => (int) $user['id']]);
        $issued = $statement->fetchColumn();
        if (is_string($issued) && daluyan_password_unseal($issued) === $password) {
            return;
        }
        $sealed = daluyan_password_seal($password);
        if ($sealed === null) {
            return;
        }
        $connection->prepare('UPDATE users SET password_issued = :sealed WHERE id = :id')
            ->execute(['sealed' => $sealed, 'id' => (int) $user['id']]);
    } catch (Throwable $error) {
        // Sign-in already verified the password, so a copy that cannot be
        // stored (column missing, key rotated) must not turn the officer away.
        error_log('DALUYAN password record failed: ' . $error->getMessage());
    }
}

/**
 * Every status, decision, and button label reads in Start Case, so a stored
 * value such as "under_review" or "checked_in" is shown as "Under Review" and
 * "Checked In" instead of the raw database form. Acronyms keep their caps.
 */
function daluyan_start_case(?string $value): string
{
    $words = preg_split('/[\s_-]+/', trim((string) $value), -1, PREG_SPLIT_NO_EMPTY);
    if (!is_array($words) || $words === []) {
        return '';
    }
    foreach ($words as $index => $word) {
        if ($word !== mb_strtoupper($word)) {
            $words[$index] = mb_strtoupper(mb_substr($word, 0, 1)) . mb_substr($word, 1);
        }
    }
    return implode(' ', $words);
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

/**
 * The DTN register writes names as "Surname, Given Names" while the officer
 * directory stores them as "Given Names Surname". The conversion lives here so
 * every form only ever displays a name it never has to reformat itself.
 *
 * Names are capitalised on the way in, keeping mixed-case surnames (McDonald)
 * and short initials (JC, III) as written. A name that already carries a comma
 * keeps the order it was written, and particles such as "De Torres" or "Dela
 * Cruz" stay with the surname.
 */
function daluyan_register_name(string $name): string
{
    $name = trim((string) preg_replace('/\s+/', ' ', $name));
    if ($name === '') {
        return '';
    }
    $name = implode(' ', array_map(static function (string $word): string {
        if (preg_match('/\p{Lu}/u', $word) === 1 && preg_match('/\p{Ll}/u', $word) === 1) {
            return $word;
        }
        if (mb_strlen($word) <= 3 && $word === mb_strtoupper($word)) {
            return $word;
        }
        return mb_convert_case(mb_strtolower($word), MB_CASE_TITLE, 'UTF-8');
    }, explode(' ', $name)));
    if (str_contains($name, ',')) {
        $parts = array_filter(array_map('trim', explode(',', $name)), static fn (string $part): bool => $part !== '');
        return implode(', ', $parts);
    }

    $honorifics = ['dr', 'dr.', 'atty', 'atty.', 'engr', 'engr.', 'prof', 'prof.', 'mr', 'mr.', 'ms', 'ms.', 'mrs', 'mrs.', 'sir', "ma'am"];
    $particles = ['de', 'del', 'dela', 'delas', 'delos', 'la', 'las', 'los', 'san', 'santa', 'sta', 'sta.', 'sto', 'sto.', 'van', 'von', 'der', 'den', 'dos', 'das', 'da'];

    $tokens = explode(' ', $name);
    $honorific = [];
    while ($tokens !== [] && in_array(mb_strtolower($tokens[0]), $honorifics, true)) {
        $honorific[] = array_shift($tokens);
    }
    if (count($tokens) < 2) {
        return implode(' ', array_merge($honorific, $tokens));
    }

    $surnameStart = count($tokens) - 1;
    while ($surnameStart > 1 && in_array(mb_strtolower($tokens[$surnameStart - 1]), $particles, true)) {
        $surnameStart--;
    }

    $surname = implode(' ', array_slice($tokens, $surnameStart));
    $given = implode(' ', array_merge($honorific, array_slice($tokens, 0, $surnameStart)));

    return $surname . ', ' . $given;
}

function daluyan_safe_user(array $user): array
{
    $identity = daluyan_dtn_account_identity($user);

    return [
        'id' => (int) $user['id'],
        'name' => (string) $user['name'],
        // The name as the DTN register writes it, already formatted here so the
        // request form never has to shape an account name on its own.
        'registerName' => daluyan_register_name((string) $user['name']),
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
        'position' => (string) ($user['position'] ?? ''),
        'assignments' => $user['assignments'] ?? [],
        // The officer's own committees let the forms offer only the seats the
        // signed-in account actually holds instead of the whole council.
        'committees' => daluyan_user_committee_options($user),
        // Only accounts that file on behalf of others need the manual requestor
        // fields; everyone else gets them from their own directory record.
        'dtnClassification' => $identity['classification'],
        'dtnPosition' => $identity['position'],
        'canFileForOthers' => daluyan_user_can($user, 'dtn.submit_any')
            || daluyan_user_can($user, 'dtn.submit_committee')
            || daluyan_user_can($user, 'leave.submit_any')
            || daluyan_user_can($user, 'leave.submit_committee')
            || daluyan_user_can($user, 'attendance.submit_any')
            || daluyan_user_can($user, 'attendance.submit_committee'),
        'canReviewDtn' => daluyan_user_can_review_dtn($user),
        // Excel imports are limited by the permission matrix, not by role name,
        // so the mechanism tools page can show the buttons to exactly the roles
        // that may use them (advisers and higher executives today).
        'canImportMechanisms' => daluyan_user_can($user, 'reports.view_all'),
        // Fund requests are filed with CommFIMA, so backfilling them follows the
        // fund review gate rather than the mechanism import permission.
        'canImportFundRequests' => daluyan_can_review_fund_requests($user),
        // The activation tab draws its buttons from this flag; the API checks the
        // same rule again before it writes the account status.
        'canManageAccounts' => daluyan_can_manage_accounts($user)
    ];
}

/**
 * Profile fields an officer maintains for themselves.
 *
 * The contact number and the reusable e-signature are the only account details
 * edited from the profile page: name, position, and committee seats stay owned
 * by the officer directory, so a directory sync cannot be overwritten there.
 */
function daluyan_user_profile(int $userId): ?array
{
    $statement = daluyan_db()->prepare(
        'SELECT u.id, u.seed_key AS seedKey, u.name, u.email, u.role_key AS role, u.position,
                u.directory_category AS directoryCategory, u.contact_number AS contactNumber,
                u.esignature_file AS esignatureFile, u.esignature_mime AS esignatureMime,
                u.esignature_uploaded_at AS esignatureUploadedAt,
                u.active, u.created_at AS joinedAt
         FROM users u WHERE u.id = :id LIMIT 1'
    );
    $statement->execute(['id' => $userId]);
    $profile = $statement->fetch();
    if (!is_array($profile)) {
        return null;
    }
    $committees = daluyan_db()->prepare(
        'SELECT uc.committee_key AS committeeKey, COALESCE(c.full_title, uc.committee_key) AS name, uc.is_primary AS isPrimary
         FROM user_committees uc
         LEFT JOIN committees c ON c.committee_key = uc.committee_key
         WHERE uc.user_id = :id
         ORDER BY uc.is_primary DESC, uc.committee_key'
    );
    $committees->execute(['id' => $userId]);
    $profile['committees'] = $committees->fetchAll();
    $profile['active'] = (bool) $profile['active'];
    return $profile;
}

/**
 * The saved e-signature of one account, or null when none is usable.
 *
 * Fund requests call this before submission so an officer who uploaded a
 * signature once does not have to attach the image again. A database row whose
 * image is missing from disk reports null, which keeps the form honest instead
 * of attaching a broken file.
 */
function daluyan_user_signature(int $userId): ?array
{
    // The fund form is rendered on every dashboard page, so this lookup stays a
    // single narrow query instead of re-reading the whole profile.
    $statement = daluyan_db()->prepare(
        'SELECT esignature_file AS fileName, esignature_mime AS mime, esignature_uploaded_at AS uploadedAt
         FROM users WHERE id = :id LIMIT 1'
    );
    $statement->execute(['id' => $userId]);
    $row = $statement->fetch();
    $fileName = is_array($row) ? (string) ($row['fileName'] ?? '') : '';
    if ($fileName === '') {
        return null;
    }
    $path = daluyan_signature_path($fileName);
    if (!is_file($path)) {
        return null;
    }
    return [
        'file'       => $fileName,
        'mime'       => (string) ($row['mime'] ?? 'image/png'),
        'uploadedAt' => $row['uploadedAt'] ?? null,
        'path'       => $path,
    ];
}

function daluyan_signature_directory(): string
{
    $base = defined('WRITEPATH') ? WRITEPATH : __DIR__ . DIRECTORY_SEPARATOR . 'writable' . DIRECTORY_SEPARATOR;
    $directory = $base . 'uploads' . DIRECTORY_SEPARATOR . 'signatures' . DIRECTORY_SEPARATOR;
    if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
        throw new RuntimeException('Signature storage is unavailable.');
    }
    return $directory;
}

function daluyan_signature_path(string $fileName): string
{
    return daluyan_signature_directory() . basename($fileName);
}

function daluyan_update_user_contact(int $userId, ?string $contactNumber): void
{
    $statement = daluyan_db()->prepare('UPDATE users SET contact_number = :contact WHERE id = :id');
    $statement->execute(['contact' => $contactNumber, 'id' => $userId]);
}

/**
 * Point the account at a newly stored signature image and report the file name
 * it replaced, so the caller can delete the superseded image.
 */
function daluyan_update_user_signature(int $userId, ?string $fileName, ?string $mime): ?string
{
    $current = daluyan_user_signature($userId);
    $statement = daluyan_db()->prepare(
        'UPDATE users SET esignature_file = :file, esignature_mime = :mime, esignature_uploaded_at = :uploaded_at
         WHERE id = :id'
    );
    $statement->execute([
        'file'        => $fileName,
        'mime'        => $mime,
        'uploaded_at' => $fileName === null ? null : date('Y-m-d H:i:s'),
        'id'          => $userId,
    ]);
    return $current === null ? null : (string) $current['file'];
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

    // Every seat an officer holds, not only the one the directory groups them
    // under. Executives keep a committee seat outside the Executive board, and
    // the mechanism tools rosters list officers per committee, so they need the
    // complete assignment list.
    $seatStatement = daluyan_db()->query(
        'SELECT uc.user_id AS userId, uc.committee_key AS category
         FROM user_committees uc
         JOIN users u ON u.id = uc.user_id
         WHERE u.directory_visible = 1
         ORDER BY uc.user_id, uc.is_primary DESC, uc.committee_key'
    );
    $seats = [];
    foreach ($seatStatement->fetchAll() as $seat) {
        $category = (string) ($seat['category'] ?? '');
        if ($category === '') {
            continue;
        }
        $seats[(int) $seat['userId']][$category] = true;
    }

    return array_map(static function (array $officer) use ($assignments, $seats): array {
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
            'seats' => array_keys($seats[$userId] ?? []),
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
    if (session_status() !== PHP_SESSION_ACTIVE) {
        // Under CodeIgniter the framework session service owns the session so that
        // CSRF protection, flash data, and these helpers all read and write the same
        // session store. Standalone scripts keep using the native session below.
        if (PHP_SAPI !== 'cli' && defined('SYSTEMPATH') && function_exists('service')) {
            service('session');
        }
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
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
    }

    // Legacy pages and API handlers read this token directly, including when the
    // CodeIgniter session service already started the session, so always ensure it exists.
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf']) || $_SESSION['csrf'] === '') {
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

/**
 * Roles that own the council-wide executive workspace.
 *
 * The roles table stores both `executive` (committee-scoped executive) and
 * `higher_executive` (council-wide executive), and the permission matrix grants
 * *_view_all only to advisers and higher executives, while plain executives are
 * scoped to their committees by daluyan_workspace_scope().
 *
 * The workspace is an approval workspace, so a plain `executive` keeps it only
 * while holding an approval seat: the finance and CommFIMA queue. An executive
 * whose account opens no fund queue — the accounts the fund reviewer check turns
 * away — is filed into the member workspace, files their own DTN, duty entries,
 * leave, and fund requests there, and only keeps an approval tab when the duty
 * matrix seats them (the Secretariat, whose role still carries
 * attendance.approve).
 */
function daluyan_is_executive_workspace_user(array $user): bool
{
    $role = $user['role'] ?? '';
    if (in_array($role, ['adviser', 'higher_executive'], true)) {
        return true;
    }
    return $role === 'executive' && daluyan_can_review_fund_requests($user);
}

/**
 * Roles that sign off on every submission in the council.
 *
 * The SSC Faculty Adviser and the higher executives carry council-wide
 * oversight, so every approval queue (DTN review, duty attendance, and fund
 * requests) is open to them. The bypass lives here rather than only in the
 * permission matrix so that a matrix edit cannot silently lock them out of a
 * review form.
 */
function daluyan_is_oversight_user(array $user): bool
{
    return in_array($user['role'] ?? '', ['adviser', 'higher_executive'], true);
}

function daluyan_is_approval_permission(string $permission): bool
{
    return $permission === 'dtn.review'
        || $permission === 'attendance.approve'
        || $permission === 'attendance.approve_committee'
        || $permission === 'leave.review'
        || $permission === 'leave.review_committee';
}

/**
 * Accounts that may review (release or reject) fund requests.
 *
 * The fund queue belongs to the finance side of the council: CommFIMA and the
 * Finance Officer / Deputy Finance Officer, who are stored as `executive` role
 * with a position rather than a committee key. Advisers and the higher
 * executives keep their council-wide oversight. A plain executive who holds
 * neither a finance seat nor a finance office is not a fund reviewer, so the
 * queue stays out of their workspace and out of their navigation.
 */
function daluyan_can_review_fund_requests(array $user): bool
{
    if (daluyan_is_oversight_user($user)) {
        return true;
    }
    if (daluyan_user_has_assignment($user, 'CommFIMA')) {
        return true;
    }
    return stripos((string) ($user['position'] ?? ''), 'finance officer') !== false;
}

function daluyan_require_user(array $roles = ['adviser', 'executive', 'higher_executive', 'officer']): array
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
    // Advisers and higher executives approve across the whole council; their
    // oversight role outranks the per-role matrix for review actions.
    if (daluyan_is_oversight_user($user) && daluyan_is_approval_permission($permission)) {
        return true;
    }
    // The permission matrix is small and read on almost every request, so load
    // it once per role instead of once per check.
    static $permissions = [];
    $role = (string) $user['role'];
    if (!isset($permissions[$role])) {
        $statement = daluyan_db()->prepare('SELECT permission_key FROM role_permissions WHERE role_key = :role_key');
        $statement->execute(['role_key' => $role]);
        $permissions[$role] = array_column($statement->fetchAll(), 'permission_key');
    }
    return in_array($permission, $permissions[$role], true);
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

/**
 * The classification a seat belongs to. The form posts the seat only, so the
 * register derives the classification here instead of taking it from the
 * browser; a College Governor files without a seat name.
 */
function daluyan_dtn_position_classification(string $position): string
{
    $position = trim($position);
    if ($position === '') {
        return 'College Governors';
    }
    foreach (daluyan_dtn_position_options() as $classification => $seats) {
        if (in_array($position, $seats, true)) {
            return $classification;
        }
    }
    throw new DomainException('The requestor position is invalid.');
}

/**
 * The classification and position the DTN form records for a signed-in officer.
 *
 * The requestor block used to be typed by hand from a dropdown that only knew
 * the old officer titles, so a request could describe the filer differently
 * from the council directory. Accounts that file only for themselves now get
 * these values from their own record; advisers, higher executives, and the
 * committee executives keep the manual block because they file on behalf of
 * the officers they oversee.
 */
function daluyan_dtn_account_identity(array $user): array
{
    $role = (string) ($user['role'] ?? '');
    $position = trim((string) ($user['position'] ?? ''));
    $options = daluyan_dtn_position_options();

    if ($role === 'governor') {
        return ['classification' => 'College Governors', 'position' => ''];
    }

    if (in_array($role, ['executive', 'higher_executive'], true)) {
        // The 2026-2027 directory spells the vice presidencies out in full
        // while the DTN form still records the shorter VPIA / VPEA labels.
        $aliases = [
            'Vice President for Internal Affairs' => 'VPIA (Vice President for Internal Affairs)',
            'Vice President for External Affairs' => 'VPEA (Vice President for External Affairs)'
        ];
        $seat = $aliases[$position] ?? $position;
        if (in_array($seat, $options['Executive Officers'], true)) {
            return ['classification' => 'Executive Officers', 'position' => $seat];
        }
    }

    // Committee officers file under their own committee; the DTN position list
    // spells the seat as "<committee key> <rank>".
    $rank = preg_match('/co[- ]?head/i', $position) === 1 ? 'co head'
        : (preg_match('/head/i', $position) === 1 ? 'head' : 'member');
    foreach ($user['assignments'] ?? [] as $committeeKey) {
        if (!is_string($committeeKey) || in_array($committeeKey, ['Executives', 'Adviser'], true)) {
            continue;
        }
        foreach ($options['Executive Committee'] as $option) {
            if (stripos($option, $committeeKey . ' ') !== 0) {
                continue;
            }
            $optionRank = preg_match('/co[- ]?head$/i', $option) === 1 ? 'co head'
                : (preg_match('/head$/i', $option) === 1 ? 'head' : 'member');
            if ($optionRank === $rank) {
                return ['classification' => 'Executive Committee', 'position' => $option];
            }
        }
    }

    // Advisers and any seat the list does not cover keep the manual block.
    return ['classification' => '', 'position' => ''];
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

/**
 * One tracking number may cover several documents, so the selected types are
 * stored as a single comma-separated label in document_type. Every register that
 * reads the column keeps rendering one string, and the label is rebuilt here so
 * the list never reaches the database unvalidated.
 */
function daluyan_dtn_document_type_label(array|string $types): string
{
    $allowed = daluyan_dtn_document_types();
    $selected = [];
    foreach (is_array($types) ? $types : [$types] as $type) {
        $type = trim((string) $type);
        if (!in_array($type, $allowed, true)) {
            throw new DomainException('The document type is invalid.');
        }
        if (!in_array($type, $selected, true)) {
            $selected[] = $type;
        }
    }
    if ($selected === []) {
        throw new DomainException('Select at least one document type.');
    }
    return implode(', ', $selected);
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

/**
 * Accounts that may decide a duty entry.
 *
 * Advisers and the higher executives pass through the oversight bypass in
 * daluyan_user_can(); the Secretariat holds attendance.approve through the
 * executive role even though it keeps the member workspace, and the CommAIRS
 * head decides the committee's entries while keeping the plain officer role.
 */
function daluyan_can_review_attendance(array $user): bool
{
    if (daluyan_user_can($user, 'attendance.approve')
        || daluyan_user_can($user, 'attendance.approve_committee')) {
        return true;
    }
    return ($user['role'] ?? '') === 'officer'
        && daluyan_user_has_assignment($user, 'CommAIRS')
        && in_array($user['position'] ?? '', ['Secretary General', 'Deputy Secretary General', 'CommAIRS Head'], true);
}

/**
 * The folder that keeps the documents attached when a DTN is released.
 *
 * The file lives outside the document root so a downloadable copy is only ever
 * served through the permission check in the download route.
 */
function daluyan_dtn_approval_directory(): string
{
    $base = defined('WRITEPATH') ? WRITEPATH : __DIR__ . DIRECTORY_SEPARATOR . 'writable' . DIRECTORY_SEPARATOR;
    $directory = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'dtn-approvals' . DIRECTORY_SEPARATOR;
    if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
        throw new RuntimeException('DTN approval storage is unavailable.');
    }
    return $directory;
}

function daluyan_dtn_approval_path(string $fileName): string
{
    return daluyan_dtn_approval_directory() . basename($fileName);
}

/**
 * Media types accepted for a released DTN document, mapped to their extension.
 */
function daluyan_dtn_approval_types(): array
{
    return ['application/pdf' => 'pdf', 'image/png' => 'png', 'image/jpeg' => 'jpg'];
}

/**
 * The documents attached to released requests, grouped by request id.
 *
 * A release may carry several files, so the rows live in their own table and
 * every listing joins them back through this helper. Each entry keeps the
 * stored path because the download route streams straight from it.
 */
function daluyan_dtn_approval_files(array $requestIds): array
{
    $ids = [];
    foreach ($requestIds as $requestId) {
        $requestId = (int) $requestId;
        if ($requestId > 0) {
            $ids[$requestId] = $requestId;
        }
    }
    if ($ids === []) {
        return [];
    }
    $statement = daluyan_db()->prepare(
        'SELECT id, request_id AS requestId, file_name AS fileName,
                original_name AS originalName, mime, size
         FROM dtn_approval_files
         WHERE request_id IN (' . implode(', ', array_fill(0, count($ids), '?')) . ')
         ORDER BY id'
    );
    $statement->execute(array_values($ids));
    $files = [];
    foreach ($statement->fetchAll() as $file) {
        $file['id'] = (int) $file['id'];
        $file['requestId'] = (int) $file['requestId'];
        $file['size'] = (int) $file['size'];
        $file['path'] = daluyan_dtn_approval_path((string) $file['fileName']);
        $files[$file['requestId']][] = $file;
    }
    return $files;
}

/**
 * The public shape of the attachments, as the dashboards and the API expose it.
 *
 * The stored name on disk stays server side: callers only ever see the file's
 * own id, the name the reviewer uploaded, and its media type and size.
 */
function daluyan_dtn_approval_list(array $files): array
{
    return array_values(array_map(static fn (array $file): array => [
        'id' => (int) $file['id'],
        'name' => (string) $file['originalName'],
        'mime' => (string) $file['mime'],
        'size' => (int) $file['size']
    ], $files));
}

/**
 * One attached document, looked up by its own id, with the owning request.
 *
 * A row whose file has gone missing reports null so the dashboard never offers
 * a download that cannot be served.
 */
function daluyan_dtn_approval_file(int $fileId): ?array
{
    $statement = daluyan_db()->prepare(
        'SELECT f.id, f.file_name AS fileName, f.original_name AS originalName,
                f.mime, f.size, d.requester_id AS requesterId, d.submitted_by AS submittedById
         FROM dtn_approval_files f
         JOIN dtn_requests d ON d.id = f.request_id
         WHERE f.id = :id LIMIT 1'
    );
    $statement->execute(['id' => $fileId]);
    $file = $statement->fetch();
    if (!is_array($file) || !is_string($file['fileName']) || $file['fileName'] === '') {
        return null;
    }
    $path = daluyan_dtn_approval_path($file['fileName']);
    $file['path'] = $path;
    return is_file($path) ? $file : null;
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
    // Advisers and higher executives hold the *_view_all permissions.
    if (in_array($user['role'] ?? '', ['adviser', 'higher_executive'], true)) {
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

/**
 * Whether a committee view has to leave out the executives' own records.
 *
 * A committee head answers for the co-heads and the members who sit on their
 * committee, and the same executives who oversee the council also hold seats in
 * those committees. Their DTN, duty, and leave records belong to the executive
 * workspace, so a committee scope built for a head drops every record whose
 * owner is an executive. The executives themselves and the oversight roles keep
 * their own council-wide or committee view.
 */
function daluyan_hides_executive_records(array $user): bool
{
    if (in_array($user['role'] ?? '', ['adviser', 'higher_executive', 'executive'], true)) {
        return false;
    }
    return preg_match('/\b(?:co[- ]?head|head)\b/i', (string) ($user['position'] ?? '')) === 1;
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
        $sql = 'EXISTS (SELECT 1 FROM user_committees scope_uc WHERE scope_uc.user_id = ' . $recordUserId
            . ' AND scope_uc.committee_key IN (' . implode(', ', $placeholders) . '))';
        if (daluyan_hides_executive_records($user)) {
            // The alias is derived from the caller's prefix so one query may
            // carry two scoped predicates without colliding.
            $owner = $parameterPrefix . '_owner';
            $sql .= ' AND NOT EXISTS (SELECT 1 FROM users ' . $owner
                . ' WHERE ' . $owner . '.id = ' . $recordUserId
                . ' AND (' . $owner . '.role_key IN (\'executive\', \'higher_executive\', \'adviser\')'
                . ' OR ' . $owner . '.directory_category = \'Executives\'))';
        }
        return ['sql' => $sql, 'params' => $params];
    }
    $key = $parameterPrefix . '_user_id';
    return ['sql' => $recordUserId . ' = :' . $key, 'params' => [$key => (int) $user['id']]];
}

/**
 * The DTN rows an account may see anywhere in the app.
 *
 * DTN review is council-wide: the queue hands every pending request to every
 * reviewer. The filer's list, the archive, and the sidebar badge applied the
 * workspace scope instead, so a request a reviewer had just decided left the
 * queue and never reached their archive. Reviewers therefore read the same
 * council-wide set everywhere, and every other account falls back to the
 * workspace scope that already governs its own filings.
 */
function daluyan_dtn_record_predicate(array $user, string $alias = 'd', string $parameterPrefix = 'dtn_scope'): array
{
    if (daluyan_user_can_review_dtn($user)) {
        return ['sql' => '1 = 1', 'params' => []];
    }
    return daluyan_scope_predicate($user, 'dtn', $alias . '.requester_id', $parameterPrefix);
}

/**
 * The leave rows an account may see anywhere in the app.
 *
 * A leave request moves from the review queue to the archive by status alone,
 * so both views have to agree on the rows. The queue scopes on the committee
 * the leave was filed under; the list and the archive scoped on the officer's
 * seats, so a decision could land outside the archive of the reviewer who made
 * it. The record predicate keeps the filer's own requests and adds everything
 * the account may decide.
 */
function daluyan_leave_record_predicate(array $user, string $alias = 'l', string $parameterPrefix = 'leave_scope'): array
{
    if (!daluyan_can_review_leave($user)) {
        return daluyan_scope_predicate($user, 'leave', $alias . '.officer_id', $parameterPrefix);
    }
    $review = daluyan_leave_review_predicate(daluyan_leave_review_scope($user), $alias, $parameterPrefix . '_review');
    if ($review['sql'] === '1 = 1') {
        return $review;
    }
    $ownKey = $parameterPrefix . '_own';
    return [
        'sql' => '(' . $alias . '.officer_id = :' . $ownKey . ' OR ' . $review['sql'] . ')',
        'params' => [$ownKey => (int) $user['id']] + $review['params']
    ];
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

/**
 * Accounts an adviser or a higher executive may switch on and off.
 *
 * The activation tab writes the same `active` flag the sign-in check reads, so
 * the gate is the oversight rule: only the faculty adviser and the council-wide
 * executives hold authority over the accounts of the officers they oversee.
 */
function daluyan_can_manage_accounts(array $user): bool
{
    return daluyan_is_oversight_user($user);
}

/**
 * Every council account with the committee it sits on, for the activation tab.
 *
 * Unlike daluyan_committee_directory() this list is not grouped by committee
 * and never hides a seat: activation has to reach the accounts that are already
 * switched off, which the directory roster still shows but the overview splits
 * by team.
 */
function daluyan_account_directory(): array
{
    $statement = daluyan_db()->query(
        'SELECT u.id, u.name, u.email, u.role_key AS roleKey, u.position, u.active, u.password_hash, u.password_issued,
                COALESCE(r.label, u.role_key) AS roleLabel,
                COALESCE(c.full_title, uc.committee_key, u.directory_category, \'Unassigned\') AS committee,
                COALESCE(uc.committee_key, \'\') AS committeeKey
         FROM users u
         LEFT JOIN roles r ON r.role_key = u.role_key
         LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
         LEFT JOIN committees c ON c.committee_key = uc.committee_key
         ORDER BY committee, u.name, u.id'
    );

    return array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'name' => (string) $row['name'],
        'email' => (string) $row['email'],
        'roleKey' => (string) $row['roleKey'],
        'roleLabel' => (string) $row['roleLabel'],
        'position' => (string) $row['position'],
        'committee' => (string) $row['committee'],
        'committeeKey' => (string) $row['committeeKey'],
        'active' => (bool) $row['active'],
        // The dialog shows this behind its eye toggle; an account whose
        // credential predates the view carries an empty string instead, and
        // 'credentialed' tells the dialog which of the two it is looking at.
        'password' => daluyan_password_unseal($row['password_issued']),
        'credentialed' => (string) ($row['password_hash'] ?? '') !== ''
    ], $statement->fetchAll());
}

/**
 * Activate or inactivate one account.
 *
 * The caller is checked again here, not only in the API handler, because the
 * `active` flag is what the sign-in screen trusts. An operator cannot switch
 * off the account they are signed in with: that request would end the session
 * making it and leave the tab looking broken.
 */
function daluyan_set_account_active(array $actor, int $accountId, bool $active): array
{
    if (!daluyan_can_manage_accounts($actor)) {
        throw new DomainException('Only the adviser and the higher executives may change account access.');
    }
    if ($accountId < 1) {
        throw new DomainException('Select a council account to update.');
    }
    if ($accountId === (int) $actor['id'] && !$active) {
        throw new DomainException('You cannot inactivate the account you are signed in with.');
    }

    $connection = daluyan_db();
    $find = $connection->prepare('SELECT id, name, email, active FROM users WHERE id = :id');
    $find->execute(['id' => $accountId]);
    $account = $find->fetch();
    if (!is_array($account)) {
        throw new DomainException('That council account no longer exists.');
    }
    $connection->prepare('UPDATE users SET active = :active WHERE id = :id')
        ->execute(['active' => $active ? 1 : 0, 'id' => $accountId]);

    return [
        'id' => (int) $account['id'],
        'name' => (string) $account['name'],
        'email' => (string) $account['email'],
        'active' => $active
    ];
}

/**
 * Roles an activation operator may assign to a new account.
 *
 * The keys come from the roles table so a role added there appears without a
 * code change, while the labels follow the workspace header: the seed row for
 * `executive` carries the same label as `higher_executive`, and a roster form
 * cannot tell those two apart if it prints the table label alone.
 */
function daluyan_account_role_choices(): array
{
    $labels = [
        'adviser'           => 'Adviser',
        'higher_executive'  => 'Higher Executive',
        'executive'         => 'Executive',
        'committee_head'    => 'Committee Head',
        'committee_co_head' => 'Committee Co-Head',
        'committee_member'  => 'Committee Member',
        'governor'          => 'Governor',
        'officer'           => 'Council Officer'
    ];
    $existing = array_column(daluyan_db()->query('SELECT role_key FROM roles')->fetchAll(), 'role_key');
    $choices = [];
    foreach ($labels as $key => $label) {
        if (in_array($key, $existing, true)) {
            $choices[$key] = $label;
        }
    }
    return $choices;
}

/**
 * Add one council account from the activation tab.
 *
 * The adviser seat follows the role instead of the committee field: the faculty
 * adviser is appointed to the council, not seated on a committee, so choosing
 * that role assigns `Adviser` and the form stops asking for a committee. Every
 * other role needs a real committee key, the same list the directory rosters
 * read. The account is created switched on, because an operator adding an
 * officer means to open their access in the same step.
 */
function daluyan_create_account(array $actor, array $input): array
{
    if (!daluyan_can_manage_accounts($actor)) {
        throw new DomainException('Only the adviser and the higher executives may add accounts.');
    }

    $name      = trim((string) ($input['name'] ?? ''));
    $email     = strtolower(trim((string) ($input['email'] ?? '')));
    $role      = trim((string) ($input['role'] ?? ''));
    $position  = trim((string) ($input['position'] ?? ''));
    $committee = trim((string) ($input['committee'] ?? ''));
    $password  = (string) ($input['password'] ?? '');

    if ($name === '' || mb_strlen($name) > 160) {
        throw new DomainException('Enter the officer name; 160 characters at most.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@g.batstate-u.edu.ph')) {
        throw new DomainException('Use the officer university email ending in @g.batstate-u.edu.ph.');
    }
    $roles = daluyan_account_role_choices();
    if (!isset($roles[$role])) {
        throw new DomainException('Choose a role for the account.');
    }
    if ($position === '' || mb_strlen($position) > 160) {
        throw new DomainException('Enter the position; 160 characters at most.');
    }
    if (strlen($password) < 12 || strlen($password) > 72) {
        throw new DomainException('The initial password must be 12 to 72 characters.');
    }

    $seats = array_column(daluyan_committee_options(), null, 'key');
    $seat = $role === 'adviser' ? 'Adviser' : $committee;
    if (!isset($seats[$seat])) {
        throw new DomainException('Choose the committee the officer sits on.');
    }

    $connection = daluyan_db();
    $duplicate = $connection->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $duplicate->execute(['email' => $email]);
    if ($duplicate->fetchColumn() !== false) {
        throw new DomainException('An account already uses that university email.');
    }

    // New officers join the end of their committee in the public directory, so
    // the roster keeps the order the workbook set instead of re-sorting names.
    $order = $connection->prepare(
        'SELECT COALESCE(MAX(u.directory_order), 0) + 1
         FROM users u JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
         WHERE uc.committee_key = :committee'
    );
    $order->execute(['committee' => $seat]);
    $directoryOrder = (int) $order->fetchColumn();

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO users (name, email, role_key, position, directory_category, directory_order,
                                tag_color, icon, directory_visible, password_hash, password_issued, active)
             VALUES (:name, :email, :role, :position, :category, :directory_order,
                     :tag_color, :icon, 1, :password_hash, :password_issued, 1)'
        );
        $insert->execute([
            'name'            => $name,
            'email'           => $email,
            'role'            => $role,
            'position'        => $position,
            'category'        => $seat,
            'directory_order' => $directoryOrder,
            'tag_color'       => (string) ($seats[$seat]['color'] ?? 'brandCyan'),
            'icon'            => (string) ($seats[$seat]['icon'] ?? 'fa-user'),
            'password_hash'   => password_hash($password, PASSWORD_DEFAULT),
            'password_issued' => daluyan_password_seal($password)
        ]);
        $accountId = (int) $connection->lastInsertId();
        $connection->prepare('INSERT INTO user_committees (user_id, committee_key, is_primary) VALUES (:user_id, :committee, 1)')
            ->execute(['user_id' => $accountId, 'committee' => $seat]);
        $connection->commit();
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }

    return [
        'id'           => $accountId,
        'name'         => $name,
        'email'        => $email,
        'roleKey'      => $role,
        'roleLabel'    => $roles[$role],
        'position'     => $position,
        'committee'    => (string) ($seats[$seat]['name'] ?? $seat),
        'committeeKey' => $seat,
        'active'       => true
    ];
}

/**
 * Edit one council profile from the activation tab.
 *
 * Name, university email, role, position, and committee are re-validated with
 * the same rules as the add form, while the password stays optional so a
 * correction to a position does not force a new credential. The operator may
 * not change the role or email of the account they are signed in with: the
 * session is keyed by that email and the workspace by that role, so the change
 * would end the very session making it.
 */
function daluyan_update_account(array $actor, int $accountId, array $input): array
{
    if (!daluyan_can_manage_accounts($actor)) {
        throw new DomainException('Only the adviser and the higher executives may edit accounts.');
    }
    if ($accountId < 1) {
        throw new DomainException('Select a council account to edit.');
    }

    $name      = trim((string) ($input['name'] ?? ''));
    $email     = strtolower(trim((string) ($input['email'] ?? '')));
    $role      = trim((string) ($input['role'] ?? ''));
    $position  = trim((string) ($input['position'] ?? ''));
    $committee = trim((string) ($input['committee'] ?? ''));
    $password  = (string) ($input['password'] ?? '');

    if ($name === '' || mb_strlen($name) > 160) {
        throw new DomainException('Enter the officer name; 160 characters at most.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@g.batstate-u.edu.ph')) {
        throw new DomainException('Use the officer university email ending in @g.batstate-u.edu.ph.');
    }
    $roles = daluyan_account_role_choices();
    if (!isset($roles[$role])) {
        throw new DomainException('Choose a role for the account.');
    }
    if ($position === '' || mb_strlen($position) > 160) {
        throw new DomainException('Enter the position; 160 characters at most.');
    }
    if ($password !== '' && (strlen($password) < 12 || strlen($password) > 72)) {
        throw new DomainException('A new password must be 12 to 72 characters.');
    }

    $seats = array_column(daluyan_committee_options(), null, 'key');
    $seat = $role === 'adviser' ? 'Adviser' : $committee;
    if (!isset($seats[$seat])) {
        throw new DomainException('Choose the committee the officer sits on.');
    }

    $connection = daluyan_db();
    $find = $connection->prepare(
        'SELECT u.id, u.email, u.role_key AS roleKey, u.active, u.password_hash AS passwordHash,
                u.password_issued AS passwordIssued,
                COALESCE(uc.committee_key, \'\') AS committeeKey
         FROM users u
         LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
         WHERE u.id = :id LIMIT 1'
    );
    $find->execute(['id' => $accountId]);
    $account = $find->fetch();
    if (!is_array($account)) {
        throw new DomainException('That council account no longer exists.');
    }
    if ($accountId === (int) $actor['id']
        && ($email !== (string) $account['email'] || $role !== (string) $account['roleKey'])) {
        throw new DomainException('Edit your own role or email from another oversight account; this sign-in is keyed to them.');
    }

    $duplicate = $connection->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
    $duplicate->execute(['email' => $email, 'id' => $accountId]);
    if ($duplicate->fetchColumn() !== false) {
        throw new DomainException('An account already uses that university email.');
    }

    $seatChanged = $seat !== (string) $account['committeeKey'];
    $directoryOrder = null;
    if ($seatChanged) {
        // A re-seated officer joins the end of the new roster instead of
        // inheriting the order they held in the committee they left.
        $order = $connection->prepare(
            'SELECT COALESCE(MAX(u.directory_order), 0) + 1
             FROM users u JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
             WHERE uc.committee_key = :committee'
        );
        $order->execute(['committee' => $seat]);
        $directoryOrder = (int) $order->fetchColumn();
    }

    $connection->beginTransaction();
    try {
        $passwordChanged = false;
        $fields = 'name = :name, email = :email, role_key = :role, position = :position,
                   directory_category = :category, tag_color = :tag_color, icon = :icon';
        $params = [
            'name'     => $name,
            'email'    => $email,
            'role'     => $role,
            'position' => $position,
            'category' => $seat,
            'tag_color' => (string) ($seats[$seat]['color'] ?? 'brandCyan'),
            'icon'     => (string) ($seats[$seat]['icon'] ?? 'fa-user')
        ];
        if ($seatChanged) {
            $fields .= ', directory_order = :directory_order';
            $params['directory_order'] = $directoryOrder;
        }
        if ($password !== '') {
            // The dialog opens on the credential already issued, so an
            // unchanged value is re-verified here and skipped instead of
            // re-hashing it and reporting a password change that never
            // happened.
            $passwordChanged = !password_verify($password, (string) ($account['passwordHash'] ?? ''));
            if ($passwordChanged) {
                $fields .= ', password_hash = :password_hash, password_issued = :password_issued';
                $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
                $params['password_issued'] = daluyan_password_seal($password);
            } elseif (empty($account['passwordIssued'])) {
                // The value matches the stored hash, so only the shareable copy
                // is recorded for the next time the dialog opens.
                $sealed = daluyan_password_seal($password);
                if ($sealed !== null) {
                    $fields .= ', password_issued = :password_issued';
                    $params['password_issued'] = $sealed;
                }
            }
        }
        $params['id'] = $accountId;
        $connection->prepare('UPDATE users SET ' . $fields . ' WHERE id = :id')->execute($params);

        if ($seatChanged) {
            // A transfer moves the officer off the old committee rather than
            // leaving it behind as a secondary assignment, which would keep the
            // old committee's records inside their scope. Any other assignment
            // the account holds is kept and merely loses the primary flag.
            if ((string) $account['committeeKey'] !== '') {
                $connection->prepare('DELETE FROM user_committees WHERE user_id = :id AND committee_key = :committee')
                    ->execute(['id' => $accountId, 'committee' => (string) $account['committeeKey']]);
            }
            $connection->prepare('UPDATE user_committees SET is_primary = 0 WHERE user_id = :id')
                ->execute(['id' => $accountId]);
            $connection->prepare('INSERT INTO user_committees (user_id, committee_key, is_primary)
                                  VALUES (:id, :committee, 1)
                                  ON DUPLICATE KEY UPDATE is_primary = 1')
                ->execute(['id' => $accountId, 'committee' => $seat]);
        }
        $connection->commit();
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }

    return [
        'id'              => $accountId,
        'name'            => $name,
        'email'           => $email,
        'roleKey'         => $role,
        'roleLabel'       => $roles[$role],
        'position'        => $position,
        'committee'       => (string) ($seats[$seat]['name'] ?? $seat),
        'committeeKey'    => $seat,
        'active'          => (bool) $account['active'],
        'passwordChanged' => $passwordChanged
    ];
}

/**
 * Remove one account from the activation tab.
 *
 * A hard delete is only allowed for an account with no council history. Every
 * request, duty entry, event, and decision keeps a RESTRICT reference to the
 * officer, so the delete either fails or would take the record with it; the
 * operator is pointed at inactivation instead, which closes the sign-in while
 * leaving the audit trail whole.
 */
function daluyan_remove_account(array $actor, int $accountId): array
{
    if (!daluyan_can_manage_accounts($actor)) {
        throw new DomainException('Only the adviser and the higher executives may remove accounts.');
    }
    if ($accountId === (int) $actor['id']) {
        throw new DomainException('You cannot remove the account you are signed in with.');
    }

    $connection = daluyan_db();
    $find = $connection->prepare('SELECT id, name, email FROM users WHERE id = :id LIMIT 1');
    $find->execute(['id' => $accountId]);
    $account = $find->fetch();
    if (!is_array($account)) {
        throw new DomainException('That council account no longer exists.');
    }

    try {
        $connection->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $accountId]);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            throw new DomainException('That account already holds council records, so it is kept for the audit trail. Inactivate it instead.');
        }
        throw $error;
    }

    return [
        'id'    => (int) $account['id'],
        'name'  => (string) $account['name'],
        'email' => (string) $account['email']
    ];
}

/**
 * Switch every account on in one write.
 *
 * The directory seed creates the roster switched off so each officer sets a
 * password first, which leaves the activation tab with a full list to open by
 * hand at the start of a term. Only the inactive rows are touched, so an
 * account that is already on keeps its `updated_at` history.
 */
function daluyan_activate_all_accounts(array $actor): array
{
    if (!daluyan_can_manage_accounts($actor)) {
        throw new DomainException('Only the adviser and the higher executives may change account access.');
    }

    $connection = daluyan_db();
    $statement = $connection->prepare('UPDATE users SET active = 1 WHERE active = 0');
    $statement->execute();

    return [
        'activated' => $statement->rowCount(),
        'total'     => (int) $connection->query('SELECT COUNT(*) FROM users')->fetchColumn()
    ];
}

function daluyan_committee_options(): array
{
    $statement = daluyan_db()->query(
        'SELECT committee_key AS `key`, full_title AS name,
                UPPER(committee_key) AS short,
                tag_color AS color, icon
         FROM committees
         ORDER BY full_title, committee_key'
    );
    return $statement->fetchAll();
}

/**
 * Every committee as a compact key => short code pair for filter dropdowns.
 *
 * The filters used to list only the committees already present in the loaded
 * rows, so a page could offer two or three choices while the council seats
 * eleven committees. The Adviser seat is a faculty role rather than a
 * committee, so it is left out the same way daluyan_committee_keys() does.
 */
function daluyan_committee_filter_choices(): array
{
    $choices = [];
    foreach (daluyan_committee_options() as $committee) {
        $key = (string) $committee['key'];
        if ($key === 'Adviser') {
            continue;
        }
        $choices[$key] = (string) ($committee['short'] ?? strtoupper($key));
    }
    ksort($choices);
    return $choices;
}

/**
 * Committee keys an officer can belong to, read from the directory table.
 *
 * The 2026-2027 directory added six committees (CommCAP, CommVIDTO, CommAACE,
 * CommSSG, CommDRRM, CommSDG) on top of the original five. Validating leave
 * entries against a hardcoded list silently rejected every officer in the new
 * committees, so the leave form, leave imports, and the CLI account manager all
 * read the same source the public directory renders from. The Adviser seat is
 * not a committee assignment, so it is excluded.
 */
function daluyan_committee_keys(): array
{
    static $keys = null;
    if ($keys === null) {
        $statement = daluyan_db()->query(
            "SELECT committee_key FROM committees
             WHERE committee_key <> 'Adviser'
             ORDER BY full_title, committee_key"
        );
        $keys = array_column($statement->fetchAll(), 'committee_key');
    }
    return $keys;
}

/**
 * Committee options that belong to one officer, primary assignment first.
 *
 * Forms used to offer every committee in the council, so an officer could file
 * a leave or a request under a seat they do not hold. The list now comes from
 * the account's own assignments; the Adviser seat is a faculty role rather
 * than a committee, so it is left out.
 */
function daluyan_user_committee_options(array $user): array
{
    $membership = array_values(array_unique(array_filter(
        $user['assignments'] ?? [],
        static fn ($key): bool => is_string($key) && $key !== 'Adviser'
    )));
    if ($membership === []) {
        return [];
    }

    $directory = array_column(daluyan_committee_options(), null, 'key');
    $options = [];
    foreach ($membership as $key) {
        if (isset($directory[$key])) {
            $options[] = ['key' => (string) $key, 'name' => (string) $directory[$key]['name']];
        }
    }
    return $options;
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

function daluyan_save_duty_event(array $user, ?int $eventId, string $eventName, string $eventDate, string $venue, ?string $startTime = null, ?string $endTime = null): array
{
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate) !== 1
        || !checkdate((int) substr($eventDate, 5, 2), (int) substr($eventDate, 8, 2), (int) substr($eventDate, 0, 4))) {
        throw new DomainException('Event date must use YYYY-MM-DD format.');
    }
    $window = daluyan_duty_event_window($startTime, $endTime);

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
                        start_time = :start_time, end_time = :end_time,
                        venue = :venue, updated_by = :updated_by
                 WHERE id = :event_id'
            );
            $statement->execute([
                'event_name' => $eventName,
                'event_date' => $eventDate,
                'start_time' => $window['start'],
                'end_time' => $window['end'],
                'venue' => $venue,
                'updated_by' => $user['id'],
                'event_id' => $eventId
            ]);
        } else {
            $statement = $connection->prepare(
                'INSERT INTO duty_events (event_name, event_date, start_time, end_time, venue, created_by, updated_by)
                 VALUES (:event_name, :event_date, :start_time, :end_time, :venue, :created_by, :updated_by)'
            );
            $statement->execute([
                'event_name' => $eventName,
                'event_date' => $eventDate,
                'start_time' => $window['start'],
                'end_time' => $window['end'],
                'venue' => $venue,
                'created_by' => $user['id'],
                'updated_by' => $user['id']
            ]);
            $eventId = (int) $connection->lastInsertId();
        }

        $connection->commit();
        return [
            'id' => $eventId,
            'name' => $eventName,
            'date' => $eventDate,
            'startTime' => $window['start'],
            'endTime' => $window['end'],
            'venue' => $venue
        ];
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

    // Only approved rows are official; the pending ones still show in the log so
    // the officer sees what they logged before a reviewer reaches it, and a
    // rejected one stays visible so the decision is never silent.
    $attendanceScope = daluyan_scope_predicate($user, 'attendance', 'a.officer_id');
    $statement = $connection->prepare(
        'SELECT COUNT(*) AS entries, COALESCE(SUM(a.hours), 0) AS hours
         FROM attendance_records a
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . daluyan_attendance_permanent_sql('a')
    );
    $statement->execute(['since' => $since] + $attendanceScope['params']);
    $summary = $statement->fetch() ?: ['entries' => 0, 'hours' => 0];

    $statement = $connection->prepare(
        'SELECT COUNT(*) FROM attendance_records a
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . " AND a.approval_status = 'pending'"
    );
    $statement->execute(['since' => $since] + $attendanceScope['params']);
    $pendingEntries = (int) $statement->fetchColumn();

    $statement = $connection->prepare(
        'SELECT a.id, u.name, u.position, a.event_name AS event, a.venue, a.status,
                a.approval_status AS approvalStatus, a.check_in_at AS checkIn,
                a.check_out_at AS checkOut, a.hours
         FROM attendance_records a JOIN users u ON u.id = a.officer_id
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . '
         ORDER BY a.check_in_at DESC, a.id DESC LIMIT 100'
    );
    $statement->execute(['since' => $since] + $attendanceScope['params']);
    $attendance = $statement->fetchAll();

    $dtnScope = daluyan_dtn_record_predicate($user, 'd', 'workspace_dtn');
    $statement = $connection->prepare(
        'SELECT d.id, d.request_code AS code, d.assigned_dtn AS assignedDtn,
                d.subject, d.document_type AS documentType, d.project_title AS projectTitle,
                d.purpose, d.requestor_name AS requestorName,
                d.requestor_classification AS classification, d.requestor_position AS position,
                COALESCE(c.full_title, d.committee_key, d.requestor_classification) AS committee,
                d.requester_email AS requesterEmail, d.status, d.remarks,
                d.release_sent_at AS releaseSentAt,
                d.created_at AS createdAt
         FROM dtn_requests d
         LEFT JOIN committees c ON c.committee_key = d.committee_key
         WHERE ' . $dtnScope['sql'] . '
         ORDER BY d.created_at DESC, d.id DESC'
    );
    $statement->execute($dtnScope['params']);
    $dtnRequests = $statement->fetchAll();
    // A release can carry several documents, so each row reports its own list
    // instead of a single approval file name.
    $dtnApprovalFiles = daluyan_dtn_approval_files(array_column($dtnRequests, 'id'));
    foreach ($dtnRequests as &$dtnRequest) {
        $dtnRequest['approvalFiles'] = daluyan_dtn_approval_list($dtnApprovalFiles[(int) $dtnRequest['id']] ?? []);
    }
    unset($dtnRequest);

    // Every officer reads their own leave requests, and a reviewer reads the
    // ones inside the review scope; the predicate decides which rows the
    // signed-in account may see.
    $leaveScope = daluyan_leave_record_predicate($user, 'l', 'workspace_leave');
    $statement = $connection->prepare(
        'SELECT l.id, u.name, u.email, COALESCE(c.full_title, l.committee_key) AS committee,
                l.start_date AS startDate, l.end_date AS endDate, l.reason, l.status, l.created_at AS createdAt
         FROM leave_requests l JOIN users u ON u.id = l.officer_id
         LEFT JOIN committees c ON c.committee_key = l.committee_key
         WHERE ' . $leaveScope['sql'] . '
         ORDER BY l.created_at DESC, l.id DESC LIMIT 100'
    );
    $statement->execute($leaveScope['params']);
    $leaveRequests = $statement->fetchAll();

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

    // Reviewers who keep the member workspace (the Secretariat, CommAIRS, and
    // committee leads) decide the duty entries inside their scope from their own
    // approvals tab, so the queue travels with the workspace payload.
    $attendanceApprovals = [];
    $canReviewAttendance = daluyan_can_review_attendance($user);
    if ($canReviewAttendance) {
        $approvalScope = daluyan_scope_predicate($user, 'attendance', 'r.officer_id');
        $statement = $connection->prepare(
            "SELECT r.id, u.name, u.email, COALESCE(c.full_title, uc.committee_key, '') AS committee,
                    r.event_name AS event, r.venue, r.duty_action AS dutyAction, r.created_at AS createdAt
             FROM attendance_entry_requests r
             JOIN users u ON u.id = r.officer_id
             LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
             LEFT JOIN committees c ON c.committee_key = uc.committee_key
             WHERE r.status = 'pending' AND " . $approvalScope['sql'] . "
             ORDER BY r.created_at ASC, r.id ASC LIMIT 100"
        );
        $statement->execute($approvalScope['params']);
        $attendanceApprovals = $statement->fetchAll();
    }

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
            'hours' => round((float) $summary['hours'], 2),
            'pending' => $pendingEntries
        ],
        'attendance' => $attendance,
        'attendanceApprovals' => $attendanceApprovals,
        'canReviewAttendance' => $canReviewAttendance,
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
    // The form sends every document type the tracking number covers; the label
    // is what the registers and notification emails show.
    $documentType = daluyan_dtn_document_type_label($request['documentTypes'] ?? []);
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
        'requestor_name' => daluyan_register_name((string) $request['requestorName']),
        'classification' => $classification,
        'position' => $position,
        'document_type' => $documentType,
        'project_title' => $request['projectTitle'],
        'purpose' => $request['purpose'],
        'submitted_by' => $user['id']
    ]);
    return [
        'id' => (int) $connection->lastInsertId(),
        'code' => $code,
        'email' => $user['email'],
        'documentType' => $documentType,
        'projectTitle' => $request['projectTitle'],
        'status' => 'pending',
        'createdAt' => gmdate(DATE_ATOM)
    ];
}

/**
 * Release or reject one pending DTN request.
 *
 * The approval documents are optional; when the Secretariat attaches them they
 * are written in the same transaction as the decision so a released request
 * either carries its files or reports a clean failure.
 */
function daluyan_review_dtn_request(array $reviewer, int $requestId, string $decision, string $remarks, array $approvals = []): array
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
        if ($approvals !== []) {
            $statement = $connection->prepare(
                'INSERT INTO dtn_approval_files
                     (request_id, file_name, original_name, mime, size, uploaded_by)
                 VALUES (:request_id, :file_name, :original_name, :mime, :size, :uploaded_by)'
            );
            foreach ($approvals as $approval) {
                $statement->execute([
                    'request_id' => $requestId,
                    'file_name' => $approval['file'],
                    'original_name' => $approval['name'],
                    'mime' => $approval['mime'],
                    'size' => $approval['size'],
                    'uploaded_by' => $reviewer['id']
                ]);
            }
        }
        $connection->commit();
        return [
            'id' => $requestId,
            'status' => $status,
            'assignedDtn' => $assignedDtn,
            'approvalFiles' => array_values(array_map(
                static fn (array $approval): string => (string) $approval['name'],
                $approvals
            ))
        ];
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

function daluyan_send_dtn_notification(int $requestId, string $type): bool
{
    if (!in_array($type, ['release', 'rejection'], true)) {
        throw new DomainException('Notification type is invalid.');
    }
    $statement = daluyan_db()->prepare(
        'SELECT request_code AS code, requester_email AS email, requestor_name AS name,
                document_type AS documentType, project_title AS projectTitle,
                status, assigned_dtn AS assignedDtn, remarks,
                release_sent_at AS releaseSentAt, rejection_sent_at AS rejectionSentAt
         FROM dtn_requests WHERE id = :id'
    );
    $statement->execute(['id' => $requestId]);
    $request = $statement->fetch();
    if (!is_array($request)) {
        throw new DomainException('DTN request was not found.');
    }
    if (($type === 'release' && $request['status'] !== 'released')
        || ($type === 'rejection' && $request['status'] !== 'rejected')) {
        throw new DomainException('This notification does not match the request status.');
    }
    $sentAtColumn = [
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
    $subject = $type === 'release' ? 'DTN released: ' . $request['assignedDtn'] : 'DTN request update: ' . $request['code'];
    $body = $type === 'release'
        ? "Hello {$request['name']},\r\n\r\nYour SSC Document Tracking Number request has been reviewed and released.\r\n\r\nDocument Tracking Number: {$request['assignedDtn']}\r\nRequest reference: {$request['code']}\r\nDocument: {$request['documentType']}\r\nProject/activity: {$request['projectTitle']}\r\nSecretariat remarks: " . ($request['remarks'] !== '' ? $request['remarks'] : 'None') . "\r\n"
        : "Hello {$request['name']},\r\n\r\nYour SSC Document Tracking Number request was not approved.\r\n\r\nRequest reference: {$request['code']}\r\nDocument: {$request['documentType']}\r\nProject/activity: {$request['projectTitle']}\r\nSecretariat remarks: " . ($request['remarks'] !== '' ? $request['remarks'] : 'No reason was recorded.') . "\r\n";
    $headers = "From: {$sender}\r\nContent-Type: text/plain; charset=UTF-8";
    // Without a configured transport mail() only raises a warning; treat that as
    // "not sent" so the request still returns to the officer with the retry note
    // instead of failing the whole submission.
    $sent = @mail((string) $request['email'], $subject, $body, $headers);
    if ($sent) {
        $field = [
            'release' => 'release_sent_at',
            'rejection' => 'rejection_sent_at'
        ][$type];
        daluyan_db()->exec('UPDATE dtn_requests SET ' . $field . ' = UTC_TIMESTAMP() WHERE id = ' . (int) $requestId);
    }
    return $sent;
}

function daluyan_submit_attendance_entry(array $user, array $officer, string $event, string $venue, string $status): array
{
    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        // A check-out belongs to the shift that is already open, so it closes
        // the provisional row instead of filing a second entry.
        if ($status === 'check_out') {
            daluyan_store_provisional_attendance(
                $connection, (int) $officer['id'], $event, null, $venue, $status, (int) $user['id'], null
            );
            $connection->commit();
            return ['id' => 0, 'officerName' => $officer['name'], 'officerEmail' => $officer['email'], 'status' => 'pending'];
        }

        $statement = $connection->prepare(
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
        $requestId = (int) $connection->lastInsertId();
        daluyan_store_provisional_attendance(
            $connection, (int) $officer['id'], $event, null, $venue, $status, (int) $user['id'], $requestId
        );
        $connection->commit();
        return ['id' => $requestId, 'officerName' => $officer['name'], 'officerEmail' => $officer['email'], 'status' => 'pending'];
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

/**
 * How a duty entry becomes official.
 *
 * Every punch and every filed duty entry is written into the attendance log
 * right away so the officer sees the shift immediately, but the row carries
 * approval_status = 'pending' until an adviser, higher executive, Secretariat
 * officer, or CommAIRS reviewer approves it. Reports, statistics, and event
 * presence counts read the approved rows only, so this fragment keeps that rule
 * identical in every aggregate.
 */
function daluyan_attendance_permanent_sql(string $alias): string
{
    return ' AND ' . $alias . ".approval_status = 'approved'";
}

/**
 * Write the provisional attendance row behind a duty entry.
 *
 * A check-in (or on-call) entry opens a new row and remembers the request that
 * has to approve it, so the reviewer flips this row instead of inserting a
 * second one. A check-out closes the officer's open shift in place; a shift
 * that had already been approved is queued again, because finished hours may
 * not become official without a fresh decision.
 */
function daluyan_store_provisional_attendance(PDO $connection, int $officerId, string $event, ?string $eventIds, string $venue, string $action, int $loggedBy, ?int $requestId): int
{
    if ($action === 'check_out') {
        $statement = $connection->prepare(
            "SELECT id, check_in_at, approval_status, entry_request_id
             FROM attendance_records
             WHERE officer_id = :officer_id AND status = 'checked_in' AND check_out_at IS NULL
               AND approval_status <> 'rejected'
             ORDER BY check_in_at DESC, id DESC LIMIT 1 FOR UPDATE"
        );
        $statement->execute(['officer_id' => $officerId]);
        $openEntry = $statement->fetch();
        if (!is_array($openEntry)) {
            throw new DomainException('No open check-in was found for this officer.');
        }
        $checkOut = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $checkIn = new DateTimeImmutable((string) $openEntry['check_in_at'], new DateTimeZone('UTC'));
        if ($checkOut < $checkIn) {
            throw new DomainException('The check-out predates the officer\'s open check-in.');
        }
        $hours = round(($checkOut->getTimestamp() - $checkIn->getTimestamp()) / 3600, 2);
        $approvalStatus = (string) $openEntry['approval_status'];
        // Only a shift the reviewer already decided goes back to the queue; a
        // record filed by an import keeps the state it was written with.
        $requeue = $openEntry['entry_request_id'] !== null && $approvalStatus === 'approved';
        if ($requeue) {
            $approvalStatus = 'pending';
        }
        $statement = $connection->prepare(
            'UPDATE attendance_records
             SET check_out_at = :check_out, status = \'complete\', hours = :hours, approval_status = :approval_status
             WHERE id = :id'
        );
        $statement->execute([
            'check_out' => $checkOut->format('Y-m-d H:i:s'),
            'hours' => $hours,
            'approval_status' => $approvalStatus,
            'id' => (int) $openEntry['id']
        ]);
        if ($requeue) {
            // The shift goes back to the queue labelled as the closing punch, so
            // the reviewer reads "check-out" and knows the hours are the decision.
            $statement = $connection->prepare(
                "UPDATE attendance_entry_requests
                 SET status = 'pending', duty_action = 'check_out', reviewed_by = NULL, reviewed_at = NULL
                 WHERE id = :id"
            );
            $statement->execute(['id' => (int) $openEntry['entry_request_id']]);
        }
        return (int) $openEntry['id'];
    }

    $storedStatus = $action === 'check_in' ? 'checked_in' : 'on_call';
    $statement = $connection->prepare(
        "INSERT INTO attendance_records
            (officer_id, event_name, event_ids, venue, status, check_in_at, logged_by, approval_status, entry_request_id)
         VALUES (:officer_id, :event_name, :event_ids, :venue, :status, UTC_TIMESTAMP(), :logged_by, 'pending', :request_id)"
    );
    $statement->execute([
        'officer_id' => $officerId,
        'event_name' => mb_substr($event, 0, 500),
        'event_ids' => $eventIds === null || $eventIds === '' ? null : $eventIds,
        'venue' => mb_substr($venue, 0, 500),
        'status' => $storedStatus,
        'logged_by' => $loggedBy,
        'request_id' => $requestId
    ]);
    return (int) $connection->lastInsertId();
}

function daluyan_apply_approved_attendance_entry(PDO $connection, array $request, int $reviewerId): void
{
    // Inactive accounts keep their historical duty records, so only registration
    // is required here; the account must still exist.
    $officerStatement = $connection->prepare('SELECT id, name, email FROM users WHERE id = :id');
    $officerStatement->execute(['id' => $request['officer_id']]);
    $officer = $officerStatement->fetch();
    if (!is_array($officer)) {
        throw new DomainException('The officer account is no longer registered.');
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
        'INSERT INTO attendance_records (officer_id, event_name, event_ids, venue, status, check_in_at, logged_by)
         VALUES (:officer_id, :event_name, :event_ids, :venue, :status, :check_in_at, :logged_by)'
    );
    $statement->execute([
        'officer_id' => $request['officer_id'],
        'event_name' => $request['event_name'],
        'event_ids' => $request['event_ids'] ?? null,
        'venue' => $request['venue'],
        'status' => $storedStatus,
        'check_in_at' => $request['created_at'],
        'logged_by' => $reviewerId
    ]);
}

function daluyan_review_attendance_entry(array $reviewer, int $requestId, string $decision): array
{
    if (!daluyan_can_review_attendance($reviewer)) {
        throw new DomainException('You do not have permission to review attendance entries.');
    }
    $connection = daluyan_db();
    $scope = daluyan_scope_predicate($reviewer, 'attendance', 'r.officer_id');
    $connection->beginTransaction();
    try {
        $statement = $connection->prepare(
            'SELECT r.id, r.officer_id, r.event_name, r.event_ids, r.venue, r.duty_action, r.status, r.created_at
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
            // A punch already wrote the provisional row, so approval makes that
            // row official instead of inserting a duplicate. Imported requests
            // carry no linked row and still build theirs here.
            $statement = $connection->prepare(
                'SELECT id FROM attendance_records WHERE entry_request_id = :request_id FOR UPDATE'
            );
            $statement->execute(['request_id' => $requestId]);
            $recordId = $statement->fetchColumn();
            if ($recordId !== false) {
                $statement = $connection->prepare(
                    "UPDATE attendance_records SET approval_status = 'approved', logged_by = :logged_by WHERE id = :id"
                );
                $statement->execute(['logged_by' => (int) $reviewer['id'], 'id' => (int) $recordId]);
            } else {
                daluyan_apply_approved_attendance_entry($connection, $request, (int) $reviewer['id']);
            }
        } else {
            // A rejected entry leaves the log so it can never be counted, but
            // the request row keeps the decision in the archive.
            $statement = $connection->prepare(
                "UPDATE attendance_records SET approval_status = 'rejected' WHERE entry_request_id = :request_id"
            );
            $statement->execute(['request_id' => $requestId]);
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

/**
 * Normalise the optional start/end time window of a duty event.
 *
 * An event without a window stays an all-day event, which is how every event
 * created before the clock existed keeps behaving. A window needs both ends and
 * may not run backwards, because the clock resolves active events by comparing
 * the current Philippine time against these two columns.
 */
function daluyan_duty_event_window(?string $startTime, ?string $endTime): array
{
    $normalise = static function (?string $value): ?string {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (preg_match('/^(\d{2}):(\d{2})(?::(\d{2}))?$/', $value, $parts) !== 1
            || (int) $parts[1] > 23
            || (int) $parts[2] > 59
            || (int) ($parts[3] ?? 0) > 59) {
            throw new DomainException('Event times must use the HH:MM format.');
        }
        $seconds = ($parts[3] ?? '') === '' ? '00' : $parts[3];
        return $parts[1] . ':' . $parts[2] . ':' . $seconds;
    };

    $start = $normalise($startTime);
    $end = $normalise($endTime);
    if (($start === null) !== ($end === null)) {
        throw new DomainException('Set both a start and an end time, or leave both blank for an all-day event.');
    }
    if ($start !== null && strcmp($start, (string) $end) >= 0) {
        throw new DomainException('The event end time must be later than its start time.');
    }

    return ['start' => $start, 'end' => $end];
}

/**
 * Events taking place right now for this officer.
 *
 * The schedule is read in Philippine time: the event date must be today and the
 * current clock time must sit inside the start/end window. Officers see the
 * events they are seated on plus events that have no assigned members yet, so an
 * event opened to the whole council stays punchable.
 */
function daluyan_active_duty_events(array $user): array
{
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Manila'));
    $clock = $now->format('H:i:s');
    $statement = daluyan_db()->prepare(
        'SELECT e.id, e.event_name AS name, e.event_date AS eventDate, e.venue,
                e.start_time AS startTime, e.end_time AS endTime,
                (SELECT COUNT(*) FROM duty_event_members member_count
                 WHERE member_count.event_id = e.id) AS memberCount,
                EXISTS (SELECT 1 FROM duty_event_members own_seat
                        WHERE own_seat.event_id = e.id AND own_seat.user_id = :user_id) AS assigned
         FROM duty_events e
         WHERE e.event_date = :event_date
           AND (e.start_time IS NULL OR e.start_time <= :start_cutoff)
           AND (e.end_time IS NULL OR e.end_time >= :end_cutoff)
         ORDER BY e.start_time IS NULL, e.start_time, e.event_name'
    );
    // Named placeholders may not repeat under native prepared statements, so the
    // same clock value is bound twice under two names.
    $statement->execute([
        'user_id' => (int) $user['id'],
        'event_date' => $now->format('Y-m-d'),
        'start_cutoff' => $clock,
        'end_cutoff' => $clock
    ]);

    $events = [];
    foreach ($statement->fetchAll() as $row) {
        $assigned = (int) $row['assigned'] === 1;
        if (!$assigned && (int) $row['memberCount'] > 0) {
            continue;
        }
        $events[] = [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'venue' => (string) $row['venue'],
            'eventDate' => (string) $row['eventDate'],
            'startTime' => $row['startTime'] !== null ? substr((string) $row['startTime'], 0, 5) : null,
            'endTime' => $row['endTime'] !== null ? substr((string) $row['endTime'], 0, 5) : null,
            'assigned' => $assigned
        ];
    }

    return $events;
}

/**
 * The state the member duty clock renders.
 *
 * A punch is stored in the attendance log immediately as a provisional row, so
 * the state reports the officer's open shift, the punches still waiting for
 * approval and the events happening right now.
 */
function daluyan_attendance_clock_state(array $user): array
{
    $connection = daluyan_db();
    $statement = $connection->prepare(
        "SELECT id, event_name, event_ids, venue, check_in_at
         FROM attendance_records
         WHERE officer_id = :officer_id AND status = 'checked_in' AND check_out_at IS NULL
           AND approval_status <> 'rejected'
         ORDER BY check_in_at DESC, id DESC LIMIT 1"
    );
    $statement->execute(['officer_id' => (int) $user['id']]);
    $openShift = $statement->fetch();

    $statement = $connection->prepare(
        "SELECT duty_action, event_name, created_at
         FROM attendance_entry_requests
         WHERE officer_id = :officer_id AND status = 'pending'
           AND duty_action IN ('check_in', 'check_out')
           AND created_at >= UTC_TIMESTAMP() - INTERVAL 24 HOUR
         ORDER BY created_at DESC, id DESC"
    );
    $statement->execute(['officer_id' => (int) $user['id']]);
    $pending = ['check_in' => null, 'check_out' => null];
    foreach ($statement->fetchAll() as $pendingRow) {
        $pendingAction = (string) $pendingRow['duty_action'];
        // The newest request of each action decides what the clock offers.
        if ($pending[$pendingAction] === null) {
            $pending[$pendingAction] = (string) $pendingRow['event_name'];
        }
    }

    return [
        'activeEvents' => daluyan_active_duty_events($user),
        'openShift' => is_array($openShift) ? [
            'id' => (int) $openShift['id'],
            'event' => (string) $openShift['event_name'],
            'eventIds' => (string) ($openShift['event_ids'] ?? ''),
            'venue' => (string) $openShift['venue'],
            'checkIn' => (string) $openShift['check_in_at']
        ] : null,
        'pendingCheckIn' => $pending['check_in'],
        'pendingCheckOut' => $pending['check_out'],
        'canTimeIn' => $pending['check_in'] === null && !is_array($openShift),
        'canTimeOut' => $pending['check_out'] === null && is_array($openShift),
        'serverTime' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d H:i')
    ];
}

/**
 * Record a one-click time in or time out for the signed-in officer.
 *
 * The active events are resolved again here, so a stale browser tab cannot punch
 * into an event that has already ended. The punch is written to the attendance
 * log at once as a provisional row; a time out closes the open shift in place
 * and reuses its label, which keeps the closing punch a single click.
 */
function daluyan_punch_attendance(array $user, string $action, array $eventIds): array
{
    if (!in_array($action, ['check_in', 'check_out'], true)) {
        throw new DomainException('Duty action must be a check-in or a check-out.');
    }
    if (!daluyan_user_can($user, 'attendance.submit_self')) {
        throw new DomainException('Your account cannot log its own attendance.');
    }

    $state = daluyan_attendance_clock_state($user);
    if ($action === 'check_in' && !$state['canTimeIn']) {
        throw new DomainException($state['pendingCheckIn'] !== null
            ? 'Your time in is already waiting for approval.'
            : 'You already have an open duty shift. Time out first.');
    }
    if ($action === 'check_out' && !$state['canTimeOut']) {
        throw new DomainException($state['pendingCheckOut'] !== null
            ? 'Your time out is already waiting for approval.'
            : ($state['pendingCheckIn'] !== null
                ? 'Your time in is still waiting for approval, so there is no shift to close yet.'
                : 'You have not timed in yet. Time in first.'));
    }

    if ($state['openShift'] !== null && $action === 'check_out') {
        $label = $state['openShift']['event'];
        $venue = $state['openShift']['venue'];
        $eventIds = array_values(array_filter(array_map('intval', explode(',', $state['openShift']['eventIds']))));
    } else {
        $selectedEvents = [];
        foreach ($state['activeEvents'] as $event) {
            if (in_array($event['id'], $eventIds, true)) {
                $selectedEvents[] = $event;
            }
        }
        if ($selectedEvents === [] && $state['activeEvents'] !== []) {
            throw new DomainException('Choose at least one event that is happening right now.');
        }
        if (count($selectedEvents) !== count($eventIds)) {
            throw new DomainException('That event is no longer running. Refresh the duty clock.');
        }
        $venues = [];
        foreach ($selectedEvents as $event) {
            if ($event['venue'] !== '' && !in_array($event['venue'], $venues, true)) {
                $venues[] = $event['venue'];
            }
        }
        $label = $selectedEvents === [] ? 'Normal duty' : implode(' + ', array_column($selectedEvents, 'name'));
        $venue = $venues === [] ? 'SSC Office, Student Center' : implode(' + ', $venues);
        $eventIds = array_column($selectedEvents, 'id');
    }

    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        // Only the opening punch files a request; the closing punch decides the
        // shift that is already queued.
        $requestId = null;
        if ($action === 'check_in') {
            $statement = $connection->prepare(
                "INSERT INTO attendance_entry_requests (officer_id, event_name, event_ids, venue, duty_action, submitted_by, created_at)
                 VALUES (:officer_id, :event_name, :event_ids, :venue, :duty_action, :submitted_by, UTC_TIMESTAMP())"
            );
            $statement->execute([
                'officer_id' => (int) $user['id'],
                'event_name' => mb_substr($label, 0, 500),
                'event_ids' => $eventIds === [] ? null : implode(',', $eventIds),
                'venue' => mb_substr($venue, 0, 500),
                'duty_action' => $action,
                'submitted_by' => (int) $user['id']
            ]);
            $requestId = (int) $connection->lastInsertId();
        }
        daluyan_store_provisional_attendance(
            $connection,
            (int) $user['id'],
            $label,
            $eventIds === [] ? null : implode(',', $eventIds),
            $venue,
            $action,
            (int) $user['id'],
            $requestId
        );
        $connection->commit();
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }

    return [
        'message' => ($action === 'check_in' ? 'Time in' : 'Time out') . ' recorded for ' . $label
            . '. It is in your log, and becomes an official record once it is approved.',
        'request' => [
            'id' => (int) ($requestId ?? 0),
            'action' => $action,
            'event' => $label,
            'venue' => $venue
        ],
        'state' => daluyan_attendance_clock_state($user)
    ];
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

/**
 * Accounts that may decide a leave request.
 *
 * Advisers and higher executives hold leave.review and decide council-wide;
 * executives hold leave.review_committee and decide the leave filed under the
 * committees they sit on. Advisers and higher executives also pass through the
 * oversight bypass in daluyan_user_can().
 */
function daluyan_can_review_leave(array $user): bool
{
    return daluyan_user_can($user, 'leave.review') || daluyan_user_can($user, 'leave.review_committee');
}

/**
 * The rows a leave reviewer is allowed to decide.
 *
 * Leave records carry the committee the leave was filed under, so the scope
 * filters on that column instead of the officer's seats: an executive who files
 * leave on behalf of another committee still only sees their own committees.
 */
function daluyan_leave_review_scope(array $user): array
{
    if (daluyan_user_can($user, 'leave.review')) {
        return ['type' => 'all', 'committees' => [], 'userId' => (int) $user['id']];
    }
    if (daluyan_user_can($user, 'leave.review_committee')) {
        $committees = array_values(array_unique(array_filter($user['assignments'] ?? [], 'is_string')));
        return [
            'type' => 'committee',
            'committees' => $committees,
            'userId' => (int) $user['id'],
            // A committee lead reviews the co-heads and the members who file
            // under the committee; the executives' leave belongs elsewhere.
            'hideExecutives' => daluyan_hides_executive_records($user)
        ];
    }
    return ['type' => 'self', 'committees' => [], 'userId' => (int) $user['id']];
}

function daluyan_leave_review_predicate(array $scope, string $alias = 'l', string $prefix = 'leave_scope'): array
{
    if ($scope['type'] === 'all') {
        return ['sql' => '1 = 1', 'params' => []];
    }
    if ($scope['type'] === 'committee') {
        if ($scope['committees'] === []) {
            return ['sql' => '1 = 0', 'params' => []];
        }
        $placeholders = [];
        $params = [];
        foreach ($scope['committees'] as $index => $committee) {
            $key = $prefix . '_committee_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = $committee;
        }
        $sql = $alias . '.committee_key IN (' . implode(', ', $placeholders) . ')';
        if ($scope['hideExecutives'] ?? false) {
            $owner = $prefix . '_owner';
            $sql .= ' AND NOT EXISTS (SELECT 1 FROM users ' . $owner
                . ' WHERE ' . $owner . '.id = ' . $alias . '.officer_id'
                . ' AND (' . $owner . '.role_key IN (\'executive\', \'higher_executive\', \'adviser\')'
                . ' OR ' . $owner . '.directory_category = \'Executives\'))';
        }
        return ['sql' => $sql, 'params' => $params];
    }
    $key = $prefix . '_user_id';
    return ['sql' => $alias . '.officer_id = :' . $key, 'params' => [$key => (int) $scope['userId']]];
}

/**
 * Pending leave requests for the review queue, oldest leave date first.
 */
function daluyan_leave_queue(array $user, int $limit = 200): array
{
    $limit = max(1, min(500, $limit));
    $predicate = daluyan_leave_review_predicate(daluyan_leave_review_scope($user));
    $statement = daluyan_db()->prepare(
        'SELECT l.id, u.name, u.email, u.position,
                COALESCE(c.full_title, l.committee_key) AS committee, l.committee_key AS committeeKey,
                l.start_date AS startDate, l.end_date AS endDate, l.reason,
                COALESCE(s.name, s.email, \'\') AS submittedBy,
                l.created_at AS createdAt
         FROM leave_requests l
         JOIN users u ON u.id = l.officer_id
         LEFT JOIN committees c ON c.committee_key = l.committee_key
         LEFT JOIN users s ON s.id = l.submitted_by
         WHERE l.status = \'pending\' AND ' . $predicate['sql'] . '
         ORDER BY l.start_date ASC, l.id ASC LIMIT :queue_limit'
    );
    foreach ($predicate['params'] as $key => $value) {
        $statement->bindValue(':' . $key, $value);
    }
    $statement->bindValue(':queue_limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    $requests = $statement->fetchAll();
    $today = new DateTimeImmutable('now', new DateTimeZone('UTC'));
    foreach ($requests as &$request) {
        $request['id'] = (int) $request['id'];
        $created = new DateTimeImmutable((string) $request['createdAt'], new DateTimeZone('UTC'));
        $request['daysPending'] = max(0, $today->diff($created)->days);
    }
    unset($request);
    return $requests;
}

/**
 * Counts behind the leave queue stat tiles, limited to the review scope.
 */
function daluyan_leave_review_summary(array $user): array
{
    $predicate = daluyan_leave_review_predicate(daluyan_leave_review_scope($user));
    $statement = daluyan_db()->prepare(
        'SELECT COALESCE(SUM(l.status = \'pending\'), 0) AS pending,
                COALESCE(SUM(l.status = \'approved\'), 0) AS approved,
                COALESCE(SUM(l.status = \'rejected\'), 0) AS rejected,
                MIN(CASE WHEN l.status = \'pending\' THEN l.created_at END) AS oldestPending
         FROM leave_requests l WHERE ' . $predicate['sql']
    );
    $statement->execute($predicate['params']);
    $summary = $statement->fetch() ?: [];
    $oldestPending = $summary['oldestPending'] ?? null;
    $oldestDays = 0;
    if (is_string($oldestPending) && $oldestPending !== '') {
        $oldestDays = max(0, (new DateTimeImmutable('now', new DateTimeZone('UTC')))
            ->diff(new DateTimeImmutable($oldestPending, new DateTimeZone('UTC')))->days);
    }
    return [
        'pending' => (int) ($summary['pending'] ?? 0),
        'approved' => (int) ($summary['approved'] ?? 0),
        'rejected' => (int) ($summary['rejected'] ?? 0),
        'oldestPendingDays' => $oldestDays
    ];
}

/**
 * Pending counts behind the workspace sidebar badges.
 *
 * The badges used to be filled by each page's own script, so a page without
 * that script left "--" next to a queue that already knew its total. Resolving
 * every count here, with the same scope the queue applies, keeps the sidebar
 * reading the same number on every page.
 */
function daluyan_sidebar_request_counts(array $user): array
{
    $connection = daluyan_db();
    $counts = ['dtn' => 0, 'leave' => 0, 'fund' => 0, 'attendance' => 0];

    if (daluyan_can_review_fund_requests($user)) {
        $counts['fund'] = (int) $connection->query("SELECT COUNT(*) FROM fund_requests WHERE status = 'pending'")->fetchColumn();
    }
    if (!daluyan_is_executive_workspace_user($user)) {
        // CommFIMA-only reviewers hold the fund queue and nothing else; the
        // Secretariat, CommAIRS, and committee leads still count the duty
        // entries they may decide from their own approvals tab.
        if (daluyan_can_review_attendance($user)) {
            $predicate = daluyan_scope_predicate($user, 'attendance', 'r.officer_id');
            $statement = $connection->prepare("SELECT COUNT(*) FROM attendance_entry_requests r WHERE r.status = 'pending' AND " . $predicate['sql']);
            $statement->execute($predicate['params']);
            $counts['attendance'] = (int) $statement->fetchColumn();
        }
        return $counts;
    }

    $predicate = daluyan_dtn_record_predicate($user, 'd', 'count_dtn');
    $statement = $connection->prepare("SELECT COUNT(*) FROM dtn_requests d WHERE d.status = 'pending' AND " . $predicate['sql']);
    $statement->execute($predicate['params']);
    $counts['dtn'] = (int) $statement->fetchColumn();

    $predicate = daluyan_scope_predicate($user, 'attendance', 'r.officer_id');
    $statement = $connection->prepare("SELECT COUNT(*) FROM attendance_entry_requests r WHERE r.status = 'pending' AND " . $predicate['sql']);
    $statement->execute($predicate['params']);
    $counts['attendance'] = (int) $statement->fetchColumn();

    if (daluyan_can_review_leave($user)) {
        $counts['leave'] = (int) daluyan_leave_review_summary($user)['pending'];
    }

    return $counts;
}

/**
 * Approve or reject one pending leave request.
 *
 * The scope is enforced again here, inside the transaction, so a reviewer can
 * never decide a request that sits outside their committees even if the id is
 * posted directly.
 */
function daluyan_review_leave_request(array $reviewer, int $requestId, string $decision, string $remarks): array
{
    if (!in_array($decision, ['approved', 'rejected'], true)) {
        throw new DomainException('Select a valid leave review decision.');
    }
    if ($decision === 'rejected' && $remarks === '') {
        throw new DomainException('Add a reason before rejecting a leave request.');
    }
    $scope = daluyan_leave_review_scope($reviewer);
    if ($scope['type'] === 'self') {
        throw new DomainException('You do not have permission to review leave requests.');
    }
    $predicate = daluyan_leave_review_predicate($scope);
    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        $statement = $connection->prepare(
            'SELECT l.id, l.status, l.committee_key, l.start_date, u.name, u.email
             FROM leave_requests l JOIN users u ON u.id = l.officer_id
             WHERE l.id = :id AND ' . $predicate['sql'] . ' FOR UPDATE'
        );
        $statement->execute(['id' => $requestId] + $predicate['params']);
        $request = $statement->fetch();
        if (!is_array($request)) {
            throw new DomainException('Leave request was not found in your review scope.');
        }
        if ((string) $request['status'] !== 'pending') {
            throw new DomainException('This leave request has already been reviewed.');
        }
        $statement = $connection->prepare(
            'UPDATE leave_requests
             SET status = :status, reviewed_by = :reviewed_by,
                 reviewed_at = UTC_TIMESTAMP(), review_remarks = :remarks
             WHERE id = :id AND status = \'pending\''
        );
        $statement->execute([
            'status' => $decision,
            'reviewed_by' => (int) $reviewer['id'],
            'remarks' => $remarks !== '' ? $remarks : null,
            'id' => $requestId
        ]);
        $connection->commit();
        return [
            'id' => $requestId,
            'status' => $decision,
            'officerName' => (string) $request['name'],
            'officerEmail' => (string) $request['email'],
            'committee' => (string) $request['committee_key'],
            'startDate' => (string) $request['start_date']
        ];
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }
}

/**
 * Reviewed documents across every mechanism, newest decision first.
 *
 * Each mechanism keeps its own review table, so the archive reads the decided
 * rows from all four registers and normalises them into one list. Rows are
 * filtered with the same view scopes the registers use, which keeps the archive
 * inside the reader's access scope without a second permission model.
 */
function daluyan_archive_documents(array $user, int $limit = 300): array
{
    $limit = max(1, min(500, $limit));
    $connection = daluyan_db();
    $documents = [];

    $dtnScope = daluyan_dtn_record_predicate($user, 'd', 'archive_dtn');
    $statement = $connection->prepare(
        'SELECT d.id, d.assigned_dtn AS assignedDtn, d.request_code AS code, d.subject,
                d.document_type AS documentType, d.project_title AS projectTitle,
                COALESCE(c.full_title, d.committee_key, \'\') AS committee, d.status,
                d.committee_key AS committeeKey,
                COALESCE(d.reviewed_at, d.created_at) AS decidedAt, d.remarks,
                d.release_sent_at AS releaseSentAt, d.rejection_sent_at AS rejectionSentAt,
                COALESCE(rv.name, \'\') AS reviewer
         FROM dtn_requests d
         LEFT JOIN committees c ON c.committee_key = d.committee_key
         LEFT JOIN users rv ON rv.id = d.reviewed_by
         WHERE d.status IN (\'released\', \'rejected\') AND ' . $dtnScope['sql'] . '
         ORDER BY decidedAt DESC LIMIT :archive_limit'
    );
    foreach ($dtnScope['params'] as $key => $value) {
        $statement->bindValue(':' . $key, $value);
    }
    $statement->bindValue(':archive_limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    $dtnRows = $statement->fetchAll();
    $dtnApprovalFiles = daluyan_dtn_approval_files(array_column($dtnRows, 'id'));
    foreach ($dtnRows as $row) {
        // A failed release/rejection email can still be resent from the archive,
        // because the decided request is no longer listed on the review queue.
        $retryActions = [];
        if (daluyan_user_can_review_dtn($user)) {
            $emailSentAt = $row['status'] === 'released' ? $row['releaseSentAt'] : $row['rejectionSentAt'];
            if ($emailSentAt === null) {
                $retryActions[] = [
                    'kind' => 'dtn-notify',
                    'id' => (int) $row['id'],
                    'type' => $row['status'] === 'released' ? 'release' : 'rejection',
                    'label' => $row['status'] === 'released' ? 'Resend Release Email' : 'Resend Rejection Email'
                ];
            }
        }
        $documents[] = [
            'type' => 'DTN request', 'typeKey' => 'dtn',
            'reference' => (string) ($row['assignedDtn'] ?: $row['code']),
            'subject' => (string) $row['subject'],
            'detail' => trim((string) $row['documentType'] . ((string) $row['projectTitle'] !== '' ? ' · ' . $row['projectTitle'] : '')),
            'committee' => (string) $row['committee'],
            'committeeKey' => (string) ($row['committeeKey'] ?? ''),
            'status' => (string) $row['status'],
            'decidedAt' => (string) $row['decidedAt'],
            'reviewer' => (string) $row['reviewer'],
            'remarks' => (string) ($row['remarks'] ?? ''),
            // The documents attached to a release stay downloadable here too, so
            // the Secretariat can reach them after the request left the queue.
            'links' => array_map(static function (array $file): array {
                $label = trim((string) $file['originalName']);
                return [
                    'href' => 'dtn-approval/' . (int) $file['id'],
                    'label' => $label !== '' ? mb_strimwidth($label, 0, 44, '…') : 'Approval document',
                    'icon' => 'fa-file-arrow-down'
                ];
            }, $dtnApprovalFiles[(int) $row['id']] ?? []),
            'actions' => $retryActions
        ];
    }

    $attendanceScope = daluyan_scope_predicate($user, 'attendance', 'r.officer_id', 'archive_attendance');
    $statement = $connection->prepare(
        'SELECT r.id, u.name, COALESCE(c.full_title, uc.committee_key, \'\') AS committee,
                uc.committee_key AS committeeKey,
                r.event_name AS event, r.venue, r.duty_action AS dutyAction, r.status,
                COALESCE(r.reviewed_at, r.created_at) AS decidedAt,
                COALESCE(rv.name, \'\') AS reviewer
         FROM attendance_entry_requests r
         JOIN users u ON u.id = r.officer_id
         LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1
         LEFT JOIN committees c ON c.committee_key = uc.committee_key
         LEFT JOIN users rv ON rv.id = r.reviewed_by
         WHERE r.status IN (\'approved\', \'rejected\') AND ' . $attendanceScope['sql'] . '
         ORDER BY decidedAt DESC LIMIT :archive_limit'
    );
    foreach ($attendanceScope['params'] as $key => $value) {
        $statement->bindValue(':' . $key, $value);
    }
    $statement->bindValue(':archive_limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    foreach ($statement->fetchAll() as $row) {
        $action = (string) $row['dutyAction'];
        $actionLabel = $action === 'check_in' ? 'Check-In' : ($action === 'check_out' ? 'Check-Out' : 'On Call');
        $documents[] = [
            'type' => 'Attendance', 'typeKey' => 'attendance',
            'reference' => sprintf('DUTY-%05d', (int) $row['id']),
            'subject' => (string) $row['name'],
            'detail' => $actionLabel . ' · ' . (string) $row['event'] . ((string) $row['venue'] !== '' ? ' · ' . $row['venue'] : ''),
            'committee' => (string) $row['committee'],
            'committeeKey' => (string) ($row['committeeKey'] ?? ''),
            'status' => (string) $row['status'],
            'decidedAt' => (string) $row['decidedAt'],
            'reviewer' => (string) $row['reviewer'],
            'remarks' => '',
            'links' => [],
            'actions' => []
        ];
    }

    $leaveScope = daluyan_leave_record_predicate($user, 'l', 'archive_leave');
    $statement = $connection->prepare(
        'SELECT l.id, u.name, COALESCE(c.full_title, l.committee_key) AS committee,
                l.committee_key AS committeeKey,
                l.start_date AS startDate, l.end_date AS endDate, l.status,
                COALESCE(l.reviewed_at, l.created_at) AS decidedAt, l.review_remarks AS remarks,
                COALESCE(rv.name, \'\') AS reviewer
         FROM leave_requests l
         JOIN users u ON u.id = l.officer_id
         LEFT JOIN committees c ON c.committee_key = l.committee_key
         LEFT JOIN users rv ON rv.id = l.reviewed_by
         WHERE l.status IN (\'approved\', \'rejected\') AND ' . $leaveScope['sql'] . '
         ORDER BY decidedAt DESC LIMIT :archive_limit'
    );
    foreach ($leaveScope['params'] as $key => $value) {
        $statement->bindValue(':' . $key, $value);
    }
    $statement->bindValue(':archive_limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    foreach ($statement->fetchAll() as $row) {
        $documents[] = [
            'type' => 'Leave request', 'typeKey' => 'leave',
            'reference' => sprintf('LV-%05d', (int) $row['id']),
            'subject' => (string) $row['name'],
            'detail' => (string) $row['startDate'] . ' to ' . (string) $row['endDate'],
            'committee' => (string) $row['committee'],
            'committeeKey' => (string) ($row['committeeKey'] ?? ''),
            'status' => (string) $row['status'],
            'decidedAt' => (string) $row['decidedAt'],
            'reviewer' => (string) $row['reviewer'],
            'remarks' => (string) ($row['remarks'] ?? ''),
            'links' => [],
            'actions' => []
        ];
    }

    if (daluyan_can_review_fund_requests($user)) {
        $statement = $connection->prepare(
            'SELECT f.id, f.request_code AS code, f.event_name AS event,
                    f.complete_event_name AS completeEvent, f.total_amount AS amount, f.status,
                    COALESCE(f.reviewed_at, f.created_at) AS decidedAt, f.review_remarks AS remarks,
                    f.notification_email_status AS notificationEmailStatus,
                    COALESCE(rv.name, \'\') AS reviewer
             FROM fund_requests f
             LEFT JOIN users rv ON rv.id = f.reviewed_by
             WHERE f.status IN (\'released\', \'rejected\')
             ORDER BY decidedAt DESC LIMIT :archive_limit'
        );
        $statement->bindValue(':archive_limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        foreach ($statement->fetchAll() as $row) {
            $fundId = (int) $row['id'];
            $documents[] = [
                'type' => 'Fund request', 'typeKey' => 'fund',
                'reference' => (string) $row['code'],
                'subject' => (string) $row['event'],
                'detail' => (string) $row['completeEvent'] . ' · PHP ' . number_format((float) $row['amount'], 2),
                'committee' => 'CommFIMA',
                'committeeKey' => 'CommFIMA',
                'status' => (string) $row['status'],
                'decidedAt' => (string) $row['decidedAt'],
                'reviewer' => (string) $row['reviewer'],
                'remarks' => (string) ($row['remarks'] ?? ''),
                'links' => [
                    ['label' => 'Resolution PDF', 'icon' => 'fa-file-pdf', 'href' => 'executive/fund-requests/' . $fundId . '/file/resolution'],
                    ['label' => 'E-signature', 'icon' => 'fa-signature', 'href' => 'executive/fund-requests/' . $fundId . '/file/signature'],
                    ['label' => 'Summary', 'icon' => 'fa-print', 'href' => 'executive/fund-requests/' . $fundId . '/summary']
                ],
                'actions' => $row['notificationEmailStatus'] === 'sent' ? [] : [[
                    'kind' => 'fund-retry',
                    'href' => 'executive/fund-requests/' . $fundId . '/retry-email',
                    'label' => 'Resend Decision Email'
                ]]
            ];
        }
    }

    usort($documents, static fn(array $first, array $second): int => strcmp($second['decidedAt'], $first['decidedAt']));
    return array_slice($documents, 0, $limit);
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
    // Imports are historical record keeping: an inactive (revoked) account is
    // still a registered council account and must be importable.
    $officer = daluyan_find_user_by_email($email);
    if ($officer === null) {
        throw new DomainException('Row ' . $rowNumber . ': the account in ' . $key . ' is not registered in the council database.');
    }
    return $officer;
}

function daluyan_import_amount(array $row, string $key, int $rowNumber): float
{
    $value = daluyan_import_required_text($row, $key, $rowNumber, 15);
    if (!is_numeric($value)) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must be an amount in PHP.');
    }
    $amount = (float) $value;
    if ($amount <= 0 || $amount > 999999999.99) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must be greater than zero and below 1,000,000,000.');
    }
    return round($amount, 2);
}

function daluyan_import_attachment(array $row, string $key, int $rowNumber, array $extensions): string
{
    $value = daluyan_import_required_text($row, $key, $rowNumber, 255);
    // The sheet names the file already on record; a folder path would escape the
    // fund request upload directory when the reviewer opens the attachment.
    $name = basename(str_replace('\\', '/', $value));
    if ($name !== $value || preg_match('/^[A-Za-z0-9][A-Za-z0-9 ._()\-]*$/', $name) !== 1) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must be a plain file name without a folder path.');
    }
    if (!in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), $extensions, true)) {
        throw new DomainException('Row ' . $rowNumber . ': ' . $key . ' must use the ' . implode(', ', $extensions) . ' extension.');
    }
    return $name;
}

function daluyan_fund_request_code(PDO $connection): string
{
    $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $check = $connection->prepare('SELECT 1 FROM fund_requests WHERE request_code = :code');
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $suffix = '';
        for ($index = 0; $index < 4; $index++) {
            $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        $code = 'SSC-FRQ-' . gmdate('Ymd') . '-' . $suffix;
        $check->execute(['code' => $code]);
        $exists = $check->fetchColumn();
        $check->closeCursor();
        if ($exists === false) {
            return $code;
        }
    }
    throw new DomainException('Unable to assign a unique fund request code.');
}

function daluyan_import_require_committee_scope(array $user, array $officer, string $committee, int $rowNumber, string $resource = 'attendance'): void
{
    // Advisers and higher executives hold council-wide scope; everyone else in
    // the executive workspace imports only inside their own committees.
    if (!daluyan_is_executive_workspace_user($user)) {
        throw new DomainException('Row ' . $rowNumber . ': the officer or committee is outside your import scope.');
    }
    $scope = daluyan_workspace_scope($user, $resource);
    if ($scope['type'] === 'all') {
        return;
    }
    if ($scope['type'] !== 'committee'
        || !daluyan_user_has_assignment($user, $committee)
        || !daluyan_user_has_assignment($officer, $committee)) {
        throw new DomainException('Row ' . $rowNumber . ': the officer or committee is outside your import scope.');
    }
}

function daluyan_import_mechanism_records(array $user, string $mechanism, array $rows): array
{
    if (!in_array($mechanism, ['dtn', 'duty', 'leave', 'events', 'fund'], true) || $rows === [] || count($rows) > 100) {
        throw new DomainException('Import must contain between 1 and 100 rows for a supported mechanism.');
    }
    if (!array_is_list($rows)) {
        throw new DomainException('Import rows must be a list of worksheet data rows.');
    }

    $connection = daluyan_db();
    $connection->beginTransaction();
    try {
        $normalizedRows = [];
        // Rows without a filing timestamp are filed at import time, so the count
        // of rows actually written is tracked separately from the input file.
        $skippedRows = 0;
        // Event names are unique in the schedule table, so a file that repeats a
        // name would silently write the same event twice. The first row number
        // is kept to explain which rows clash.
        $eventNameRows = [];
        $fundRequestRows = [];
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            if (!is_array($row)) {
                throw new DomainException('Row ' . $rowNumber . ' is not a valid data row.');
            }

            if ($mechanism === 'dtn') {
                $requestorName = daluyan_register_name(daluyan_import_required_text($row, 'requestorName', $rowNumber, 200));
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
                // Inactive accounts stay importable so past requests can be recorded.
                $requester = daluyan_find_user_by_email($email);
                if ($requester === null) {
                    throw new DomainException('Row ' . $rowNumber . ': requesterEmail is not registered in the council database.');
                }
                if ($committee !== null) {
                    daluyan_import_require_committee_scope($user, $requester, $committee, $rowNumber, 'dtn');
                } elseif (daluyan_workspace_scope($user, 'dtn')['type'] !== 'all') {
                    throw new DomainException('Row ' . $rowNumber . ': only an adviser or higher executive may import a College Governors request.');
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
                if (!daluyan_is_executive_workspace_user($user)
                    || (daluyan_workspace_scope($user, 'attendance')['type'] !== 'all'
                        && array_intersect($user['assignments'] ?? [], $officer['assignments'] ?? []) === [])) {
                    throw new DomainException('Row ' . $rowNumber . ': officer is outside your import scope.');
                }
                $normalizedRows[] = compact('officer', 'event', 'venue', 'action', 'approvalStatus', 'createdAt') + ['rowNumber' => $rowNumber];
                continue;
            }

            if ($mechanism === 'events') {
                $eventName = daluyan_import_required_text($row, 'eventName', $rowNumber, 200);
                $eventDate = daluyan_import_date($row, 'eventDate', $rowNumber);
                $venue = daluyan_import_required_text($row, 'venue', $rowNumber, 200);
                // The time window is optional. A sheet without the two columns
                // sends no keys at all, which leaves an existing window as it is.
                try {
                    $window = array_key_exists('startTime', $row) || array_key_exists('endTime', $row)
                        ? daluyan_duty_event_window(
                            trim((string) ($row['startTime'] ?? '')),
                            trim((string) ($row['endTime'] ?? ''))
                        )
                        : null;
                } catch (DomainException $error) {
                    throw new DomainException('Row ' . $rowNumber . ': ' . $error->getMessage(), 0, $error);
                }
                $nameKey = mb_strtolower($eventName);
                if (isset($eventNameRows[$nameKey])) {
                    throw new DomainException('Row ' . $rowNumber . ': eventName is already used by row ' . $eventNameRows[$nameKey] . ' in this import.');
                }
                $eventNameRows[$nameKey] = $rowNumber;
                $normalizedRows[] = compact('eventName', 'eventDate', 'venue', 'window') + ['rowNumber' => $rowNumber];
                continue;
            }

            if ($mechanism === 'fund') {
                $submitter = daluyan_import_officer($row, 'submitterEmail', $rowNumber);
                $amount = daluyan_import_amount($row, 'totalAmount', $rowNumber);
                $eventName = daluyan_import_required_text($row, 'eventName', $rowNumber, 180);
                $completeEventName = daluyan_import_required_text($row, 'completeEventName', $rowNumber, 255);
                $projectHeadName = daluyan_import_required_text($row, 'projectHeadName', $rowNumber, 200);
                $projectHeadPosition = daluyan_import_required_text($row, 'projectHeadPosition', $rowNumber, 120);
                $resolutionFile = daluyan_import_attachment($row, 'resolutionFile', $rowNumber, ['pdf']);
                // Reviewers open the signature as a download, so a signed PDF on
                // file is as usable as a scanned image.
                $esignatureFile = daluyan_import_attachment($row, 'esignatureFile', $rowNumber, ['png', 'jpg', 'jpeg', 'webp', 'pdf']);
                // The filing timestamp is optional: a sheet without it files the
                // requests at the moment of import instead of failing.
                $submittedAt = trim((string) ($row['submittedAt'] ?? '')) === ''
                    ? gmdate('Y-m-d H:i:s')
                    : daluyan_import_datetime($row, 'submittedAt', $rowNumber);
                // One submitter may hold several events but not the same event
                // twice, so a repeated pair in the file is a transcription error.
                $fundKey = strtolower((string) $submitter['email']) . '|' . mb_strtolower($eventName);
                if (isset($fundRequestRows[$fundKey])) {
                    throw new DomainException('Row ' . $rowNumber . ': eventName is already filed for this submitter on row ' . $fundRequestRows[$fundKey] . ' of this import.');
                }
                $fundRequestRows[$fundKey] = $rowNumber;
                $normalizedRows[] = compact('submitter', 'amount', 'eventName', 'completeEventName', 'projectHeadName', 'projectHeadPosition', 'resolutionFile', 'esignatureFile', 'submittedAt') + ['rowNumber' => $rowNumber];
                continue;
            }

            $officer = daluyan_import_officer($row, 'officerEmail', $rowNumber);
            $committee = daluyan_import_required_text($row, 'committee', $rowNumber, 40);
            $startDate = daluyan_import_date($row, 'startDate', $rowNumber);
            $endDate = daluyan_import_date($row, 'endDate', $rowNumber);
            $reason = daluyan_import_required_text($row, 'reason', $rowNumber, 2000);
            $status = daluyan_import_status($row, 'status', $rowNumber, ['pending', 'approved', 'rejected']);
            $committeeKey = trim($committee) === 'Higher Executives' ? 'Executives' : trim($committee);
            if (!in_array($committeeKey, daluyan_committee_keys(), true)
                || $startDate > $endDate) {
                throw new DomainException('Row ' . $rowNumber . ': committee or leave dates are invalid.');
            }
            if (!daluyan_user_has_assignment($officer, $committeeKey)) {
                throw new DomainException('Row ' . $rowNumber . ': the officer is not assigned to the selected committee.');
            }
            daluyan_import_require_committee_scope($user, $officer, $committeeKey, $rowNumber, 'leave');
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
        } elseif ($mechanism === 'events') {
            // An event name that already exists inside the importer's event scope
            // has its schedule refreshed instead of failing, so re-importing a
            // corrected file is safe. Names held by another executive are left
            // alone: the officer could not edit that event on the events page.
            $eventScope = daluyan_event_scope_predicate($user);
            $lookup = $connection->prepare('SELECT id FROM duty_events WHERE event_name = :event_name');
            $guard = $connection->prepare(
                'SELECT e.id FROM duty_events e WHERE e.id = :event_id AND ' . $eventScope['sql'] . ' FOR UPDATE'
            );
            $insert = $connection->prepare(
                'INSERT INTO duty_events (event_name, event_date, start_time, end_time, venue, created_by, updated_by)
                 VALUES (:event_name, :event_date, :start_time, :end_time, :venue, :created_by, :updated_by)'
            );
            $update = $connection->prepare(
                'UPDATE duty_events SET event_date = :event_date, start_time = :start_time,
                        end_time = :end_time, venue = :venue, updated_by = :updated_by
                 WHERE id = :event_id'
            );
            // Files imported before the time window existed carry no time columns,
            // so the plain statement keeps the stored window instead of clearing it.
            $updateSchedule = $connection->prepare(
                'UPDATE duty_events SET event_date = :event_date, venue = :venue, updated_by = :updated_by
                 WHERE id = :event_id'
            );
            foreach ($normalizedRows as $row) {
                $lookup->execute(['event_name' => $row['eventName']]);
                $existingId = $lookup->fetchColumn();
                $lookup->closeCursor();
                if ($existingId === false) {
                    $insert->execute([
                        'event_name' => $row['eventName'],
                        'event_date' => $row['eventDate'],
                        'start_time' => $row['window']['start'] ?? null,
                        'end_time' => $row['window']['end'] ?? null,
                        'venue' => $row['venue'],
                        'created_by' => $user['id'],
                        'updated_by' => $user['id']
                    ]);
                    continue;
                }
                $guard->execute(['event_id' => (int) $existingId] + $eventScope['params']);
                $visibleId = $guard->fetchColumn();
                $guard->closeCursor();
                if ($visibleId === false) {
                    throw new DomainException('Row ' . $row['rowNumber'] . ': an event with this name already exists outside your event access scope.');
                }
                if ($row['window'] === null) {
                    $updateSchedule->execute([
                        'event_date' => $row['eventDate'],
                        'venue' => $row['venue'],
                        'updated_by' => $user['id'],
                        'event_id' => (int) $existingId
                    ]);
                    continue;
                }
                $update->execute([
                    'event_date' => $row['eventDate'],
                    'start_time' => $row['window']['start'],
                    'end_time' => $row['window']['end'],
                    'venue' => $row['venue'],
                    'updated_by' => $user['id'],
                    'event_id' => (int) $existingId
                ]);
            }
        } elseif ($mechanism === 'fund') {
            // Imported fund requests are backfilled filings: they enter the
            // CommFIMA queue as pending, no notification email is sent, and the
            // file names in the sheet are recorded as the documents on record.
            $duplicate = $connection->prepare(
                'SELECT 1 FROM fund_requests WHERE submitter_id = :submitter_id AND LOWER(event_name) = :event_name LIMIT 1'
            );
            $insert = $connection->prepare(
                'INSERT INTO fund_requests (request_code, submitter_id, submitter_email, total_amount, event_name, complete_event_name,
                 project_head_name, project_head_position, resolution_file, esignature_file, privacy_consent, status,
                 confirmation_email_status, created_at)
                 VALUES (:code, :submitter_id, :submitter_email, :amount, :event_name, :complete_event_name,
                 :project_head_name, :project_head_position, :resolution_file, :esignature_file, 1, \'pending\', \'pending\', :created_at)'
            );
            foreach ($normalizedRows as $row) {
                $duplicate->execute([
                    'submitter_id' => $row['submitter']['id'],
                    'event_name' => mb_strtolower($row['eventName'])
                ]);
                $alreadyFiled = $duplicate->fetchColumn();
                $duplicate->closeCursor();
                // Re-importing a corrected file must not double the queue, so a
                // request the submitter already has for the event is skipped.
                if ($alreadyFiled !== false) {
                    $skippedRows++;
                    continue;
                }
                $insert->execute([
                    'code' => daluyan_fund_request_code($connection),
                    'submitter_id' => $row['submitter']['id'],
                    'submitter_email' => $row['submitter']['email'],
                    'amount' => $row['amount'],
                    'event_name' => $row['eventName'],
                    'complete_event_name' => $row['completeEventName'],
                    'project_head_name' => $row['projectHeadName'],
                    'project_head_position' => $row['projectHeadPosition'],
                    'resolution_file' => $row['resolutionFile'],
                    'esignature_file' => $row['esignatureFile'],
                    'created_at' => $row['submittedAt']
                ]);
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
        return [
            'mechanism' => $mechanism,
            'imported' => count($normalizedRows) - $skippedRows,
            'skipped' => $skippedRows
        ];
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
         WHERE a.check_in_at >= :since AND " . $attendanceScope['sql'] . $attendanceEventFilter . daluyan_attendance_permanent_sql('a')
    );
    $statement->execute($attendanceParams);
    $summary = $statement->fetch() ?: [
        'entries' => 0, 'officers' => 0, 'hours' => 0,
        'completedEntries' => 0, 'openEntries' => 0, 'onCallEntries' => 0
    ];

    // One pass over the three record types the council actually logs. The same
    // rows feed the period totals, the activity trend, the committee breakdown,
    // and the officer count, so a council that has not started the duty tracker
    // still sees its DTN and leave traffic instead of an empty overview.
    $trendAttendanceScope = daluyan_scope_predicate($user, 'attendance', 'trend_attendance.officer_id', 'trend_attendance_scope');
    $trendDtnScope = daluyan_dtn_record_predicate($user, 'trend_dtn', 'trend_dtn_scope');
    $trendLeaveScope = daluyan_leave_record_predicate($user, 'trend_leave', 'trend_leave_scope');
    $trendParams = $trendAttendanceScope['params'] + $trendDtnScope['params'] + $trendLeaveScope['params'] + [
        'trend_attendance_since' => $since,
        'trend_dtn_since' => $since,
        'trend_leave_since' => $since
    ];
    $trendEventFilter = '';
    if ($event !== null) {
        $trendEventFilter = ' AND trend_attendance.event_name = :trend_attendance_event';
        $trendParams['trend_attendance_event'] = $event;
    }
    $statement = $connection->prepare(
        "SELECT 'attendance' AS activity_kind,
                COALESCE(c.committee_key, primary_committee.committee_key, '') AS committee_key,
                trend_attendance.officer_id AS officer_id,
                COALESCE(trend_attendance.hours, 0) AS hours,
                DATE(trend_attendance.check_in_at) AS activity_date
         FROM attendance_records trend_attendance
         LEFT JOIN user_committees primary_committee
             ON primary_committee.user_id = trend_attendance.officer_id AND primary_committee.is_primary = 1
         LEFT JOIN committees c ON c.committee_key = primary_committee.committee_key
         WHERE trend_attendance.check_in_at >= :trend_attendance_since AND " . $trendAttendanceScope['sql'] . $trendEventFilter . daluyan_attendance_permanent_sql('trend_attendance') . "
         UNION ALL
         SELECT 'dtn' AS activity_kind,
                COALESCE(c.committee_key, trend_dtn.committee_key, '') AS committee_key,
                trend_dtn.requester_id AS officer_id,
                0 AS hours,
                DATE(trend_dtn.created_at) AS activity_date
         FROM dtn_requests trend_dtn
         LEFT JOIN committees c ON c.committee_key = trend_dtn.committee_key
         WHERE trend_dtn.created_at >= :trend_dtn_since AND " . $trendDtnScope['sql'] . "
         UNION ALL
         SELECT 'leave' AS activity_kind,
                COALESCE(c.committee_key, trend_leave.committee_key, '') AS committee_key,
                trend_leave.officer_id AS officer_id,
                0 AS hours,
                DATE(trend_leave.created_at) AS activity_date
         FROM leave_requests trend_leave
         LEFT JOIN committees c ON c.committee_key = trend_leave.committee_key
         WHERE trend_leave.created_at >= :trend_leave_since AND " . $trendLeaveScope['sql']
    );
    $statement->execute($trendParams);

    $periodTotals = ['attendance' => 0, 'dtn' => 0, 'leave' => 0];
    $activityByDay = [];
    $committeeActivity = [];
    $activityOfficerIds = [];
    foreach ($statement->fetchAll() as $row) {
        $kind = (string) $row['activity_kind'];
        if (!isset($periodTotals[$kind])) {
            continue;
        }
        $activityDate = (string) $row['activity_date'];
        $committeeKey = (string) $row['committee_key'];
        $officerId = (int) $row['officer_id'];
        $periodTotals[$kind]++;
        $activityByDay[$activityDate][$kind] = ($activityByDay[$activityDate][$kind] ?? 0) + 1;
        if (!isset($committeeActivity[$committeeKey])) {
            $committeeActivity[$committeeKey] = [
                'attendance' => 0, 'dtn' => 0, 'leave' => 0, 'hours' => 0.0, 'officers' => []
            ];
        }
        $committeeActivity[$committeeKey][$kind]++;
        $committeeActivity[$committeeKey]['hours'] += (float) $row['hours'];
        if ($officerId > 0) {
            $committeeActivity[$committeeKey]['officers'][$officerId] = true;
            $activityOfficerIds[$officerId] = true;
        }
    }

    // Keep the axis continuous: pad every day in the period, and widen the range
    // when a record sits outside it (rows are stored in council-local time).
    $trendStart = new DateTimeImmutable(substr($since, 0, 10));
    $trendEnd = new DateTimeImmutable(gmdate('Y-m-d'));
    if ($activityByDay !== []) {
        $firstDate = (string) min(array_keys($activityByDay));
        $lastDate = (string) max(array_keys($activityByDay));
        if ($firstDate < $trendStart->format('Y-m-d')) {
            $trendStart = new DateTimeImmutable($firstDate);
        }
        if ($lastDate > $trendEnd->format('Y-m-d')) {
            $trendEnd = new DateTimeImmutable($lastDate);
        }
    }
    $activityTrend = [];
    for ($day = $trendStart; $day <= $trendEnd; $day = $day->modify('+1 day')) {
        $dateKey = $day->format('Y-m-d');
        $dayAttendance = (int) ($activityByDay[$dateKey]['attendance'] ?? 0);
        $dayDtn = (int) ($activityByDay[$dateKey]['dtn'] ?? 0);
        $dayLeave = (int) ($activityByDay[$dateKey]['leave'] ?? 0);
        $activityTrend[] = [
            'date' => $dateKey,
            'attendance' => $dayAttendance,
            'dtn' => $dayDtn,
            'leave' => $dayLeave,
            'total' => $dayAttendance + $dayDtn + $dayLeave
        ];
    }

    $committeeNames = array_column(daluyan_committee_options(), 'name', 'key');
    $byCommittee = [];
    foreach ($committeeActivity as $committeeKey => $activity) {
        $records = $activity['attendance'] + $activity['dtn'] + $activity['leave'];
        $byCommittee[] = [
            'committee' => $committeeKey,
            'name' => $committeeKey === '' ? 'Unassigned' : ($committeeNames[$committeeKey] ?? $committeeKey),
            'records' => $records,
            'attendance' => $activity['attendance'],
            'dtn' => $activity['dtn'],
            'leave' => $activity['leave'],
            'hours' => round($activity['hours'], 2),
            'officers' => count($activity['officers'])
        ];
    }
    usort($byCommittee, static function (array $first, array $second): int {
        if ($first['records'] !== $second['records']) {
            return $second['records'] <=> $first['records'];
        }
        if ($first['hours'] !== $second['hours']) {
            return $second['hours'] <=> $first['hours'];
        }
        return strcmp($first['name'], $second['name']);
    });

    $statement = $connection->prepare(
        'SELECT DATE(a.check_in_at) AS activityDate, COUNT(*) AS entries, COALESCE(SUM(a.hours), 0) AS hours
         FROM attendance_records a
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . $attendanceEventFilter . daluyan_attendance_permanent_sql('a') . '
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
         WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . $attendanceEventFilter . daluyan_attendance_permanent_sql('a') . '
         GROUP BY a.event_name ORDER BY hours DESC, entries DESC, event ASC LIMIT 8'
    );
    $statement->execute($attendanceParams);
    $topAttendanceEvents = array_map(static fn(array $row): array => [
        'event' => (string) $row['event'],
        'entries' => (int) $row['entries'],
        'officers' => (int) $row['officers'],
        'hours' => round((float) $row['hours'], 2)
    ], $statement->fetchAll());

    // The overview tile is labelled as the leave review queue, so it counts the
    // same rows the leave page lists instead of the officer's own seats; that
    // keeps the overview, the sidebar badge, and the queue on one number.
    $pending = (int) daluyan_leave_review_summary($user)['pending'];
    $leaveScope = daluyan_leave_record_predicate($user, 'l', 'overview_leave');
    $statement = $connection->prepare(
        'SELECT l.id, u.name, u.email, COALESCE(c.full_title, l.committee_key) AS committee,
                l.start_date AS startDate, l.end_date AS endDate, l.reason, l.status, l.created_at AS createdAt
         FROM leave_requests l JOIN users u ON u.id = l.officer_id
         LEFT JOIN committees c ON c.committee_key = l.committee_key
         WHERE ' . $leaveScope['sql'] . '
         ORDER BY l.created_at DESC, l.id DESC LIMIT 100'
    );
    $statement->execute($leaveScope['params']);
    $leaveRequestList = $statement->fetchAll();
    foreach ($leaveRequestList as &$request) {
        $request['id'] = (int) $request['id'];
    }
    unset($request);

    $dtnScope = daluyan_dtn_record_predicate($user, 'd', 'overview_dtn');
    $statement = $connection->prepare(
        'SELECT d.id, d.request_code AS code, d.assigned_dtn AS assignedDtn,
                d.subject, d.document_type AS documentType, d.project_title AS projectTitle,
                d.purpose, d.requestor_name AS requestorName,
                d.requestor_classification AS classification, d.requestor_position AS position,
                COALESCE(c.full_title, d.committee_key, d.requestor_classification) AS committee,
                d.requester_email AS requesterEmail, d.status, d.remarks,
                d.release_sent_at AS releaseSentAt,
                d.created_at AS createdAt
         FROM dtn_requests d
         LEFT JOIN committees c ON c.committee_key = d.committee_key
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
            ['SELECT DISTINCT a.event_name AS event FROM attendance_records a WHERE ' . $attendanceScope['sql'] . daluyan_attendance_permanent_sql('a'), $attendanceScope['params']],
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
             WHERE a.check_in_at >= :since AND ' . $attendanceScope['sql'] . $attendanceEventFilter . daluyan_attendance_permanent_sql('a') . '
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
            'SELECT e.id, e.event_name AS name, e.event_date AS eventDate,
                    e.start_time AS startTime, e.end_time AS endTime, e.venue,
                    (SELECT COUNT(*) FROM duty_event_members assigned_count
                     JOIN users assigned_count_user ON assigned_count_user.id = assigned_count.user_id AND assigned_count_user.active = 1
                     WHERE assigned_count.event_id = e.id AND ' . $assignedCountScope['sql'] . ') AS assigned,
                    (SELECT COUNT(DISTINCT event_attendance.officer_id) FROM attendance_records event_attendance
                     WHERE event_attendance.event_name = e.event_name AND event_attendance.venue = e.venue
                       AND DATE(DATE_ADD(event_attendance.check_in_at, INTERVAL 8 HOUR)) = e.event_date
                       AND event_attendance.status IN (\'checked_in\', \'complete\')
                       AND ' . $eventAttendanceScope['sql'] . daluyan_attendance_permanent_sql('event_attendance') . ') AS presentLate,
                    (SELECT MAX(event_activity.check_in_at) FROM attendance_records event_activity
                     WHERE event_activity.event_name = e.event_name AND event_activity.venue = e.venue
                       AND DATE(DATE_ADD(event_activity.check_in_at, INTERVAL 8 HOUR)) = e.event_date
                       AND ' . $eventActivityScope['sql'] . daluyan_attendance_permanent_sql('event_activity') . ') AS lastActivity
             FROM duty_events e
             WHERE ' . $managedEventScope['sql'] . '
             ORDER BY e.event_date DESC, e.event_name ASC LIMIT 100'
        );
        $statement->execute($eventListParams);
        $eventList = $statement->fetchAll();
        $todayClock = new DateTimeImmutable('now', new DateTimeZone('Asia/Manila'));
        $today = $todayClock->format('Y-m-d');
        $clockNow = $todayClock->format('H:i:s');
        foreach ($eventList as &$eventRecord) {
            $eventRecord['id'] = (int) $eventRecord['id'];
            $eventRecord['assigned'] = (int) $eventRecord['assigned'];
            $eventRecord['presentLate'] = (int) $eventRecord['presentLate'];
            // An event is active while the clock sits inside its schedule window;
            // an event without a window covers the whole day.
            $startTime = $eventRecord['startTime'] !== null ? (string) $eventRecord['startTime'] : null;
            $endTime = $eventRecord['endTime'] !== null ? (string) $eventRecord['endTime'] : null;
            $eventRecord['isActive'] = (string) $eventRecord['eventDate'] === $today
                && ($startTime === null || $startTime <= $clockNow)
                && ($endTime === null || $endTime >= $clockNow);
            $eventRecord['startTime'] = $startTime !== null ? substr($startTime, 0, 5) : null;
            $eventRecord['endTime'] = $endTime !== null ? substr($endTime, 0, 5) : null;
            $eventRecord['managed'] = true;
        }
        unset($eventRecord);

        $legacyAttendanceScope = daluyan_scope_predicate($user, 'attendance', 'a.officer_id', 'legacy_event_scope');
        $statement = $connection->prepare(
            'SELECT a.event_name AS name, DATE(DATE_ADD(a.check_in_at, INTERVAL 8 HOUR)) AS eventDate, a.venue,
                    COUNT(DISTINCT CASE WHEN a.status IN (\'checked_in\', \'complete\') THEN a.officer_id END) AS presentLate,
                    MAX(a.check_in_at) AS lastActivity
             FROM attendance_records a
             WHERE ' . $legacyAttendanceScope['sql'] . daluyan_attendance_permanent_sql('a') . '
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
            $legacyEvent['startTime'] = null;
            $legacyEvent['endTime'] = null;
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
    // The latest activity panel is the only place (besides the Archive) where a
    // decided request is still listed, so it also carries the reviewer and the
    // decision timestamp for advisers and higher executives.
    $activityDtnScope = daluyan_dtn_record_predicate($user, 'd', 'activity_dtn');
    $activityQueries = [
        [
            "SELECT 'Attendance' AS type, COALESCE(u.name, u.email) AS subject, a.event_name AS detail, c.committee_key AS committee, c.committee_key AS committeeKey, a.status,
                    COALESCE(a.check_out_at, a.check_in_at) AS created_at, '' AS reviewer, NULL AS decided_at
             FROM attendance_records a JOIN users u ON u.id = a.officer_id LEFT JOIN user_committees uc ON uc.user_id = u.id AND uc.is_primary = 1 LEFT JOIN committees c ON c.committee_key = uc.committee_key
             WHERE " . $attendanceScope['sql'] . ' ORDER BY created_at DESC LIMIT 100',
            $attendanceScope['params']
        ],
        [
            "SELECT 'DTN request' AS type, d.request_code AS subject, d.subject AS detail, COALESCE(c.full_title, d.committee_key) AS committee, d.committee_key AS committeeKey, d.status, d.created_at,
                    COALESCE(rv.name, '') AS reviewer, d.reviewed_at AS decided_at
             FROM dtn_requests d
             LEFT JOIN committees c ON c.committee_key = d.committee_key
             LEFT JOIN users rv ON rv.id = d.reviewed_by
             WHERE " . $activityDtnScope['sql'] . ' ORDER BY d.created_at DESC LIMIT 100',
            $activityDtnScope['params']
        ],
        [
            "SELECT 'Leave request' AS type, u.email AS subject, CONCAT(l.start_date, ' to ', l.end_date) AS detail, COALESCE(c.full_title, l.committee_key) AS committee, l.committee_key AS committeeKey, l.status, l.created_at,
                    COALESCE(rv.name, '') AS reviewer, l.reviewed_at AS decided_at
             FROM leave_requests l JOIN users u ON u.id = l.officer_id
             LEFT JOIN committees c ON c.committee_key = l.committee_key
             LEFT JOIN users rv ON rv.id = l.reviewed_by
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
                'committeeKey' => (string) ($row['committeeKey'] ?? ''),
                'status' => (string) $row['status'],
                'reviewer' => (string) ($row['reviewer'] ?? ''),
                'decidedAt' => $row['decided_at'] !== null
                    ? (new DateTimeImmutable((string) $row['decided_at'], new DateTimeZone('UTC')))->format(DATE_ATOM)
                    : '',
                'createdAt' => (new DateTimeImmutable((string) $row['created_at'], new DateTimeZone('UTC')))->format(DATE_ATOM)
            ];
        }
    }
    $canReviewFunds = daluyan_can_review_fund_requests($user);
    $pendingFundRequests = 0;
    if ($canReviewFunds) {
        $fundQuery = $connection->query(
            "SELECT 'Fund request' AS type, f.request_code AS subject, CONCAT(f.event_name, ' · PHP ', FORMAT(f.total_amount, 2)) AS detail, 'CommFIMA' AS committee, 'CommFIMA' AS committeeKey, f.status, f.created_at,
                    COALESCE(rv.name, '') AS reviewer, f.reviewed_at AS decided_at
             FROM fund_requests f
             LEFT JOIN users rv ON rv.id = f.reviewed_by
             ORDER BY f.created_at DESC LIMIT 100"
        );
        foreach ($fundQuery->fetchAll() as $row) {
            $activity[] = [
                'type' => (string) $row['type'], 'subject' => (string) $row['subject'],
                'detail' => (string) $row['detail'], 'committee' => (string) $row['committee'],
                'committeeKey' => (string) $row['committeeKey'],
                'status' => (string) $row['status'],
                'reviewer' => (string) ($row['reviewer'] ?? ''),
                'decidedAt' => $row['decided_at'] !== null
                    ? (new DateTimeImmutable((string) $row['decided_at'], new DateTimeZone('UTC')))->format(DATE_ATOM)
                    : '',
                'createdAt' => (new DateTimeImmutable((string) $row['created_at'], new DateTimeZone('UTC')))->format(DATE_ATOM)
            ];
        }
        $pendingFundRequests = (int) $connection->query("SELECT COUNT(*) FROM fund_requests WHERE status = 'pending'")->fetchColumn();
    }
    usort($activity, static fn(array $first, array $second): int => strcmp($second['createdAt'], $first['createdAt']));

    $statement = $connection->prepare("SELECT COUNT(*) FROM dtn_requests d WHERE d.status = 'pending' AND " . $dtnScope['sql']);
    $statement->execute($dtnScope['params']);
    $pendingDtn = (int) $statement->fetchColumn();

    // Next scheduled events, narrowed by the same event scope the tracker uses.
    $upcomingEventScope = daluyan_event_scope_predicate($user);
    $statement = $connection->prepare(
        'SELECT e.id, e.event_name AS name, e.event_date AS eventDate, e.venue,
                (SELECT COUNT(*) FROM duty_event_members members
                 JOIN users member_user ON member_user.id = members.user_id AND member_user.active = 1
                 WHERE members.event_id = e.id) AS assigned
         FROM duty_events e
         WHERE e.event_date >= CURDATE() AND ' . $upcomingEventScope['sql'] . '
         ORDER BY e.event_date ASC, e.event_name ASC LIMIT 5'
    );
    $statement->execute($upcomingEventScope['params']);
    $upcomingEvents = array_map(static fn(array $row): array => [
        'id' => (int) $row['id'],
        'name' => (string) $row['name'],
        'eventDate' => (string) $row['eventDate'],
        'venue' => (string) $row['venue'],
        'assigned' => (int) $row['assigned']
    ], $statement->fetchAll());

    return [
        'period' => ['from' => (new DateTimeImmutable($since, new DateTimeZone('UTC')))->format(DATE_ATOM), 'to' => gmdate(DATE_ATOM)],
        'attendanceEntries' => (int) $summary['entries'], 'activeOfficers' => (int) $summary['officers'],
        'officersWithActivity' => count($activityOfficerIds),
        'dutyHours' => round((float) $summary['hours'], 2), 'pendingLeaves' => $pending,
        'pendingFundRequests' => $pendingFundRequests,
        'dtnRequests' => $pendingDtn,
        'periodAttendance' => $periodTotals['attendance'],
        'periodDtn' => $periodTotals['dtn'],
        'periodLeaves' => $periodTotals['leave'],
        'recordsLogged' => array_sum($periodTotals),
        'activityTrend' => $activityTrend,
        'upcomingEvents' => $upcomingEvents,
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
    $statement = daluyan_db()->prepare('UPDATE users SET password_hash = :password_hash, password_issued = :password_issued, active = 1 WHERE id = :id');
    $statement->execute([
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'password_issued' => daluyan_password_seal($password),
        'id' => $user['id']
    ]);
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
    $statement = daluyan_db()->prepare('INSERT INTO users (name, email, role_key, position, directory_category, directory_visible, password_hash, password_issued, active) VALUES (:name, :email, :role, :position, :category, 0, :password_hash, :password_issued, 1)');
    $statement->execute(['name' => $name, 'email' => strtolower($email), 'role' => $role, 'position' => ucfirst($role), 'category' => ucfirst($role), 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'password_issued' => daluyan_password_seal($password)]);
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
