<?php
// this says we plan to return JSON to the browser
header('Content-Type: application/json');

// this is an example of how to parse data received from javscript
$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'];
$company = $input['company'];

// DB creation code would go here

// return some JSON to the browser
echo json_encode([
    'success' => true,
    'message' => 'Database created successfully'
]);