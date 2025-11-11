<?php

/**
 * api/admin/user-creation.php
 */

require_once '../_global.php';
require_once '../db/users.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $action = $_GET['action'];
    if ($action === 'single') {
        // return single record, but we expect publicId pased to us too
    } else if ($action === 'all') {
        // return all records
        $db = getAccountDB($accountNumber);
        $users = getAllUsers($db);
        header('Content-Type: application/json');
        echo json_encode($users);
    }
} else if ($method === 'POST') {
    $action = $_POST['action'];
    if ($action === 'validate') {
        // run validation logic and return result
    } else if ($action === 'create') {
        // run create logic
        $input = json_decode(file_get_contents('php://input'), true);
    }
}

// etc..