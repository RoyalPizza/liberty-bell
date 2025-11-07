<?php
// this says we plan to return JSON to the browser
header('Content-Type: application/json');

// this is an example of how to parse data received from javscript
$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'];
$company = $input['company'];

// DB creation code would go here
$db = new Sqlite3(MASTER_DB_PATH, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
$db->enableExceptions(true);

$db->exec('CREATE TABLE IF NOT EXISTS example (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT
    )');

$db->close();

// return some JSON to the browser
echo json_encode([
    'success' => true,
    'message' => 'Database created successfully'
]);

echo json_encode(['success' => true]);