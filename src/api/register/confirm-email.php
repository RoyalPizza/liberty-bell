<?php
/***
 * confirm-email.php
 * 
 * This confirms an email code provided by the client.
 */


require_once '../_global.php';
require_once '../_validate.php';

header('Content-Type: application/json');

// get user input and validate it
$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$emailCode = trim($input['emailCode'] ?? '');

$validEmail = validateEmailInput($email);
if (!$validEmail['valid']) {
    echo json_encode(['error' => 'Invalid email.']);
    exit;
}

// TODO: add real code validation. Basicaly just sanitizing the input.
$validCode = true;
if (!$validCode) {
    echo json_encode(['error' => 'Invalid email code']);
    exit;
}

try{
    $db = getMasterDB();
    $updateStmt = $db->prepare("UPDATE registrations SET status = :status, email_confirm_code = NULL WHERE email = :email AND email_confirm_code = :email_confirm_code AND status < :status");
    $updateStmt->bindValue(':status', REGISTRATION_EMAIL_CONFIRMED, SQLITE3_INTEGER);
    $updateStmt->bindValue(':email', $email, SQLITE3_TEXT);
    $updateStmt->bindValue(':email_confirm_code', $emailCode, SQLITE3_TEXT);
    $updateStmt->execute();
    $updated = $db->changes() === 1;
    error_log("email=$email, code=$emailCode, status=" . REGISTRATION_EMAIL_CONFIRMED);
    $db->close();

    if (!$updated) {
        echo json_encode(['invalid' => 'failed to validate ' . $updated]);
    }

} catch (Exception $e) {
    if (isset($db)) {
        $db->close();
    }
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
    exit;
}

// TODO: remove the confirm code from the return. its for testing only.
echo json_encode(['success' => 'please proceed to payment']);
exit;
