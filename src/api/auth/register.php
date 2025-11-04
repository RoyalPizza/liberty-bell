<?php

require_once '../_global.php';
require_once '_auth.php';

/**
 * Validates a company input.
 *
 * @param string $company The company to validate
 * @return array ['valid' => bool, 'message' => string]
 */
function validateCompanyInput($company)
{
    if (empty($company)) {
        return ['valid' => false, 'message' => 'Company is required.'];
    }

    return ['valid' => true, 'message' => 'Company is valid.'];
}

header('Content-Type: application/json');

// get user input and validate it
$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$company = trim($input['company'] ?? '');

$validEmail = validateEmailInput($email);
if (!$validEmail['valid']) {
    echo json_encode(['error' => 'Invalid email.']);
    exit;
}

$validCompany = validateCompanyInput($company);
if (!$validCompany['valid']) {
    echo json_encode(['error' => 'Invalid company.']);
    exit;
}

// generate a unique account number without an existing database
$accountNumber = '';
do {
    $accountNumber = substr(strval(random_int(10000, 99999)), 0, 5);
} while(databaseExists($accountNumber));

// create this new database
try {
    ensureDatabaseExists($accountNumber);
} catch (Exception $e) {
    echo json_encode(['error' => 'Unable to create account database.']);
    exit;
}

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
