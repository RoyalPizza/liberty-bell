<?php

/**
 * api/admin/user-creation.php
 */

require_once '../_global.php';
require_once '../db/users.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // return all records
    $db = getAccountDB(DEV_ACCOUNT_NUMBER);
    $users = getAllUsers($db);
    $db->close();
    header('Content-Type: application/json');
    echo json_encode($users);
} else if ($method === 'POST') {
    $db = getAccountDB(DEV_ACCOUNT_NUMBER);
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);

    $email       = $input['email']       ?? '';
    $firstName   = $input['firstName']   ?? '';
    $middleName  = $input['middleName']  ?? null;
    $lastName    = $input['lastName']    ?? '';
    $position    = $input['position']    ?? '';
    $department  = $input['department']  ?? '';
    $notes       = $input['notes']       ?? null;
    $role        = $input['role']        ?? 'user';

    $hourlyCost = $input['hourlyCost'] ?? null;
    $userID     = $input['userID'] ?? null;

    $hourlyCost = is_numeric($hourlyCost) ? (float)$hourlyCost : null;
    $userID     = $userID === null ? null : (int)$userID;

    if (!isset(ROLES[$role])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid role: ' . $role]);
        exit;
    }

    $roleId = ROLES[$role];

    if (empty($email) || empty($firstName) || empty($lastName) || $hourlyCost === null) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    $publicId = createUser(
        $db,
        $email,
        $firstName,
        $middleName,
        $lastName,
        $position,
        $department,
        $hourlyCost,
        $roleId,
        $notes,
        $userID
    );

    $db->close();

    // TODO: return success code, nothing else.
}
