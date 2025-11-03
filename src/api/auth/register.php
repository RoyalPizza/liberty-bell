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

// create data to insert into DB
$passwordHash = password_hash($password, PASSWORD_BCRYPT);
$uuid = bin2hex(random_bytes(16));

// verify email doesnt already exist and insert new user
try {
    $db = new SQLite3(DB_PATH);
    $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $result = $stmt->execute();

    if ($result->fetchArray()[0] > 0) {
        $db->close();
        echo json_encode(['invalid' => 'email already exists']);
        exit;
    }

    $stmt = $db->prepare('INSERT INTO users (email, password, user_id) VALUES (:email, :password, :user_id)');
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':password', $passwordHash, SQLITE3_TEXT);
    $stmt->bindValue(':user_id', $uuid, SQLITE3_TEXT);
    $stmt->execute();

    $db->close();
} catch (Exception $e) {
    if (isset($db)) {
        $db->close();
    }
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
    exit;
}

$accessTokenResult = buildAccessToken($dbUUID);
$refreshTokenResult = buildRefreshToken($dbUUID);

if (isset($accessTokenResult['error']) || isset($refreshTokenResult['error'])) {
    error_log('failed to build token');
    echo json_encode(['error' => 'Failed to login']);
    exit;
}

createAuthCookies($accessTokenResult['token'], $accessTokenResult['exp'], $refreshTokenResult['token'], $refreshTokenResult['exp']);

echo json_encode(['success' => 'User logged in.']);
exit;