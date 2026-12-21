<?php

/**
 * dev/token.php
 * 
 * A dev script for doing diagnostics and dev functions with the DB.
 * Do not ship this with the project.
 */

require_once '../_global.php';
require_once '../_utility.php';

$method = $_SERVER['REQUEST_METHOD'];

// gets all cookies
if ($method === 'GET') {
    $refreshToken = !empty($_COOKIE['refreshToken']) ? $_COOKIE['refreshToken'] : "-";
    $accessToken = !empty($_COOKIE['accessToken']) ? $_COOKIE['accessToken'] : "-";
    $tokens = ['refreshToken' => $refreshToken, 'accessToken' => $accessToken];
    header('Content-Type: application/json');
    echo json_encode($tokens);
    exit;
}

// deletes all cookies
else if ($method === 'DELETE') {
    foreach ($_COOKIE as $name => $value) {
        setcookie($name, '', time() - 3600, '/');
        unset($_COOKIE[$name]);
    }
    http_response_code(205);
    exit;
}

else {
    http_response_code(405);
    exit;
}