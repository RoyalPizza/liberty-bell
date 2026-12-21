<?php
require_once '../_global.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $directories = [];
    $directories[] = 'WEB_DIR:<code>' . WEB_DIR . '</code>';
    $directories[] = 'DATA_DIR:<code>' . DATA_DIR . '</code>';
    $directories[] = 'LOGS_DIR:<code>' . LOGS_DIR . '</code>';
    $directories[] = 'CONFIG_DIR:<code>' . CONFIG_DIR . '</code>';

    header('Content-Type: application/json');
    echo json_encode($directories);
} else {
    http_response_code(405);
    exit;
}