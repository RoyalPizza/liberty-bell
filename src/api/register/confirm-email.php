<?php
/**
 * confirm-email.php
 * 
 * Handles creating a registration record in the master databse and sending
 * a email to confirm an email address for registration.
 */

require_once '../_global.php';
require_once '../_validate.php';

header('Content-Type: application/json');

// get user input and validate it
$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$company = trim($input['company'] ?? '');
$subscription = (int)($input['subscription'] ?? -1);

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

$validSubscription = isValidSubscription($subscription);
if (!$validSubscription) {
    echo json_encode(['error' => 'Invalid subscription chosen.']);
    exit;
}

$email_confirm_code = sprintf("%06d", random_int(0, 999999));

// update master database with pending registration
try {
    $db = ensureMasterDatabaseExists();
    // Note: it was decided that we will allow any number of accounts for a single email.

    $stmt = $db->prepare('INSERT INTO registrations (company, email, subscription, status, email_confirm_code) VALUES (:company, :email, :subscription, :status, :email_confirm_code)');
    $stmt->bindValue(':company', $company, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':subscription', $subscription, SQLITE3_TEXT);
    $stmt->bindValue(':status', REGISTRATION_CONFIRMING_EMAIL, SQLITE3_TEXT);
    $stmt->bindValue(':subscription', $subscription, SQLITE3_TEXT);
    $stmt->bindValue(':email_confirm_code', $email_confirm_code, SQLITE3_TEXT);
    $stmt->execute();
    $db->close();
} catch (Exception $e) {
    if (isset($db)) {
        $db->close();
    }
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
    exit;
}

// TODO: send confirmation email to server

// TODO: remove the confirm code from the return. its for testing only.
echo json_encode(['success' => $email_confirm_code]);
exit;
