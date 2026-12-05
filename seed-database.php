<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$seedPath = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'seed.json';
$people = json_decode((string) file_get_contents($seedPath), true);
if (!is_array($people)) {
    fwrite(STDERR, "The directory seed file is invalid.\n");
    exit(1);
}

$connection = daluyan_db();
$connection->beginTransaction();
try {
    $insertUser = $connection->prepare(
        'INSERT INTO users (seed_key, name, email, role_key, position, directory_category, directory_order, tag_color, icon, directory_visible, active)
         VALUES (:seed_key, :name, :email, :role, :position, :category, :directory_order, :tag_color, :icon, 1, 0)
         ON DUPLICATE KEY UPDATE name = VALUES(name), position = VALUES(position),
             directory_category = VALUES(directory_category), directory_order = VALUES(directory_order),
             tag_color = VALUES(tag_color), icon = VALUES(icon), directory_visible = 1'
    );
    $insertAssignment = $connection->prepare(
        'INSERT INTO user_committees (user_id, committee_key, is_primary)
         SELECT id, :committee_key, :is_primary FROM users WHERE email = :email
         ON DUPLICATE KEY UPDATE is_primary = VALUES(is_primary)'
    );

    $emails = [];
    foreach ($people as $person) {
        $category = (string) $person['category'];
        $email = strtolower((string) $person['email']);
        $emails[] = $email;
        $insertUser->execute([
            'seed_key' => (string) $person['id'],
            'name' => $person['name'],
            'email' => $email,
            'role' => $person['roleKey'],
            'position' => $person['role'],
            'category' => $category,
            'directory_order' => (int) $person['directoryOrder'],
            'tag_color' => $person['tagColor'],
            'icon' => $person['icon']
        ]);
    }

    $deleteAssignments = $connection->prepare(
        'DELETE uc FROM user_committees uc
         JOIN users u ON u.id = uc.user_id
         WHERE u.email IN (' . implode(', ', array_fill(0, count($emails), '?')) . ')'
    );
    $deleteAssignments->execute($emails);

    foreach ($people as $person) {
        $email = strtolower((string) $person['email']);
        foreach ($person['assignments'] as $committeeKey) {
            $insertAssignment->execute([
                'committee_key' => $committeeKey,
                'is_primary' => $committeeKey === $person['committeeKey'] ? 1 : 0,
                'email' => $email
            ]);
        }
    }

    $insertAdviser = $connection->prepare(
        "INSERT INTO users (seed_key, name, email, role_key, position, directory_category, directory_order, tag_color, icon, directory_visible, active)
         VALUES ('adviser-dyemnah-bentir', 'Dr. Dyemnah Inasiah P. Bentir', 'dyemnahinasiah.bentir@g.batstate-u.edu.ph', 'adviser', 'SSC Faculty Adviser', 'Adviser', 75, 'brandAmber', 'fa-user-tie', 1, 0)
         ON DUPLICATE KEY UPDATE directory_order = VALUES(directory_order), directory_visible = 1"
    );
    $insertAdviser->execute();
    $insertAssignment->execute(['committee_key' => 'Adviser', 'is_primary' => 1, 'email' => 'dyemnahinasiah.bentir@g.batstate-u.edu.ph']);

    $connection->commit();
    fwrite(STDOUT, count($people) . " directory accounts and one adviser account are ready for individual password setup.\n");
} catch (Throwable $error) {
    if ($connection->inTransaction()) {
        $connection->rollBack();
    }
    fwrite(STDERR, 'Seeding failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
