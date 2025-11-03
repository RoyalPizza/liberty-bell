<?php
require_once '../_global.php';
require_once '../auth/_auth.php';

// verify user has access to this page
if (!verifyAccess()) {
    http_response_code(401);
    exit;
}

header('Content-Type: application/json');

$uuid = getTokenUUID();
$email = '';

try {
    $db = new SQLite3(DB_PATH);
    $stmt = $db->prepare('SELECT email FROM users WHERE user_id = :uuid LIMIT 1');
    $stmt->bindValue(':uuid', $uuid, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $db->close();

    if (!$row) {
        echo json_encode(['error' => 'User not found']);
        //http_response_code(404);
        //echo 'FAILURE';
        exit;
    }
    $email = $row['email'];

} catch (Exception $e) {
    if (isset($db)) {
        $db->close();
    }
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    //echo 'FAILURE';
}

echo json_encode(['email' => $email]);
//echo json_encode(['email' => htmlspecialchars($email)]);
//echo htmlspecialchars($email);

exit;