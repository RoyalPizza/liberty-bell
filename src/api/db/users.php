<?php

/**
 * api/db/users.php
 * 
 * The db operations for users SQLITE3.
 */

function ensureUserTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        email TEXT,
        first_name TEXT NOT NULL,
        middle_name TEXT,
        last_name TEXT NOT NULL,
        position TEXT,
        department TEXT,
        hourly_cost INTEGER,
        role INTEGER,
        active INTEGER NOT NULL DEFAULT 1,
        notes TEXT,
        created_on INTEGER NOT NULL,
        last_login INTEGER
    )');
}

function getUser($accountNumber, $publicId, $includeId = false)
{
    $db = getAccountDB($accountNumber);

    // fetch single user
    $stmt = $db->prepare("SELECT id, email, first_name, middle_name, last_name, position, department, hourly_cost, role, active, notes, created_on FROM users WHERE public_id = :public_id LIMIT 1");
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();
    $result->finalize();
    $db->close();

    if ($row) {
        return NULL;
    }

    $user = [
        'public_id' => $publicId,
        'email' => $row['email'],
        'first_name' => $row['first_name'],
        'middle_name' => $row['middle_name'],
        'last_name' => $row['last_name'],
        'position' => $row['position'],
        'department' => $row['department'],
        'hourly_cost' => $row['hourly_cost'],
        'role' => $row['role'],
        'active' => $row['active'],
        'created_on' => $row['created_on'],
        'last_login' => $row['last_login'],
    ];

    if ($includeId) $user['id'] = (int)$row['id'];

    return $user;
}

function getAllUsers($accountNumber)
{
    $db = getAccountDB($accountNumber);

    // fetch all users
    $users = [];
    $result = $db->query('SELECT public_id, email, first_name, middle_name, last_name, position, department, hourly_cost, role, active, notes, created_on FROM users');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $users[] = [
            'public_id' => $row['public_id'],
            'email' => $row['email'],
            'first_name' => $row['first_name'],
            'middle_name' => $row['middle_name'],
            'last_name' => $row['last_name'],
            'position' => $row['position'],
            'department' => $row['department'],
            'hourly_cost' => $row['hourly_cost'],
            'role' => $row['role'],
            'active' => $row['active'],
            'created_on' => $row['created_on'],
            'last_login' => $row['last_login'],
        ];
    }
    $result->finalize();
    $db->close();

    return $users;
}

function createUser($accountNumber, $publicId, $email, $firstName, $middleName, $lastName, $position, $department, $hourlyCost, $role, $notes)
{
    $db = getAccountDB($accountNumber);

    // ensure user doesnt already exist
    $stmt = $db->prepare("SELECT email FROM users WHERE public_id = :public_id AND email = :email LIMIT 1");
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();
    $result->finalize();
    if ($row) {
        $db->close();
        return false;
    }

    // create a unique ID
    $publicId = generateUID();

    // insert the user
    $stmt = $db->prepare('INSERT INTO accounts (public_id, email, first_name, middle_name, last_name, position, department, hourly_cost, role, notes, created_on) VALUES (:public_id, :email, :first_name, :middle_name, :last_name, :position, :department, :hourly_cost, :role, :notes, :created_on)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':first_name', $firstName, SQLITE3_TEXT);
    $stmt->bindValue(':middle_name', $middleName, SQLITE3_TEXT);
    $stmt->bindValue(':last_name', $lastName, SQLITE3_TEXT);
    $stmt->bindValue(':position', $position, SQLITE3_TEXT);
    $stmt->bindValue(':department', $department, SQLITE3_TEXT);
    $stmt->bindValue(':hourly_cost', $hourlyCost, SQLITE3_FLOAT);
    $stmt->bindValue(':role', $role, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    $db->close();
    return true;
}

function updateUser($accountNumber, $publicId, $email, $firstName, $middleName, $lastName, $position, $department, $hourlyCost, $role, $active, $notes)
{
    $db = getAccountDB($accountNumber);

    // Ensure user exists
    $stmt = $db->prepare("SELECT 1 FROM users WHERE public_id = :public_id LIMIT 1");
    $stmt->bindValue(':user_number', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $result->finalize();
    if (!$result->fetchArray()) {
        $db->close();
        return false; // user not found
    }

    // ensure email is not duplicate
    $stmt = $db->prepare("SELECT public_id, email FROM users WHERE public_id != :public_id AND email = :email LIMIT 1");
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $result->finalize();
    if (!$result->fetchArray()) {
        $db->close();
        return false; // duplicate email detected
    }

    // Update user
    $stmt = $db->prepare("UPDATE users SET 
        email = :email,
        first_name = :first_name,
        middle_name = :middle_name,
        last_name = :last_name,
        position = :position,
        department = :department,
        hourly_cost = :hourly_cost,
        role = :role,
        active = :active,
        notes = :notes
        WHERE public_id = :public_id");

    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':first_name', $firstName, SQLITE3_TEXT);
    $stmt->bindValue(':middle_name', $middleName, SQLITE3_TEXT);
    $stmt->bindValue(':last_name', $lastName, SQLITE3_TEXT);
    $stmt->bindValue(':position', $position, SQLITE3_TEXT);
    $stmt->bindValue(':department', $department, SQLITE3_TEXT);
    $stmt->bindValue(':hourly_cost', $hourlyCost, SQLITE3_FLOAT);
    $stmt->bindValue(':role', $role, SQLITE3_INTEGER);
    $stmt->bindValue(':active', $active, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->execute();
    $db->close();

    return true;
}

function deleteUser($accountNumber)
{
    // TODO: ask Tim how to handle this
    return false;
}
