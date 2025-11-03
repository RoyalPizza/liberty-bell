<?php
require_once '../_global.php';
require_once '_auth.php';

header('Content-Type: application/json');

// get user input and validate it
$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$password = trim($input['password'] ?? '');

$validEmail = validateEmailInput($email);
if (!$validEmail['valid']) {
    echo json_encode(['error' => 'Invalid email.']);
    exit;
}

$validPassword = validatePasswordInput($password);
if (!$validPassword['valid']) {
    echo json_encode(['error' => 'Invalid password.']);
    exit;
}

// query user from database
$dbUUID = '';
$dbPasswordHash = '';
try {
    $db = new SQLite3(DB_PATH);
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);

    if ($row) {
        $dbUUID = $row['user_id'];
        $dbPasswordHash = $row['password'];
    }

    $db->close();
} catch (Exception $e) {
    if (isset($db)) { $db->close(); }
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
    exit;
}

// verify user was found
if ($dbUUID === '' || $dbPasswordHash === '') {
    echo json_encode(['error' => 'Invalid credentials.']);
    exit;
}

// verify password and create tokens
if (password_verify($password, $dbPasswordHash)) {
    $accessTokenResult = buildAccessToken($dbUUID);
    $refreshTokenResult = buildRefreshToken($dbUUID);

    if (isset($accessTokenResult['error']) || isset($refreshTokenResult['error'])) {
        error_log('failed to build token');
        echo json_encode(['error' => 'Failed to login']);
        exit;
    }

    createAuthCookies($accessTokenResult['token'], $accessTokenResult['exp'], $refreshTokenResult['token'], $refreshTokenResult['exp']);
} else {
    echo json_encode(['error' => 'Invalid credentials.']);
    exit;
}

echo json_encode(['success' => 'User logged in.']);
exit;