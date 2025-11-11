<?php

/**
 * api/db/users.php
 * 
 * The db operations for users SQLITE3.
 */

require_once __DIR__ . '/../_global.php';

function ensureUserTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT UNIQUE NOT NULL,
        email TEXT UNIQUE NOT NULL,
        first_name TEXT,
        middle_name TEXT,
        last_name TEXT,
        position TEXT,
        department TEXT,
        hourly_cost REAL NOT NULL DEFAULT 0,
        role INTEGER NOT NULL,
        active INTEGER NOT NULL DEFAULT 1,
        notes TEXT,
        created_on INTEGER NOT NULL,
        last_login INTEGER,
        deleted_on INTEGER
    )');
}

function getUserId(SQLite3 $db, string $publicId): ?int
{
    $stmt = $db->prepare('SELECT id FROM users WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_NUM);
    $result->finalize();
    return $row ? (int)$row[0] : null;
}

function getUser(SQLite3 $db, string $publicId): ?array
{
    $stmt = $db->prepare("SELECT public_id, id, email, first_name, middle_name, last_name, position, department, hourly_cost, role, active, notes, created_on FROM users WHERE public_id = :public_id LIMIT 1");
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();
    $result->finalize();

    if ($row) {
        $row['active'] = (bool)$row['active'];
    }

    return $row ?: null;
}

function getAllUsers(SQLite3 $db): array
{
    $users = [];
    $result = $db->query('SELECT public_id, email, first_name, middle_name, last_name, position, department, hourly_cost, role, active, notes, created_on FROM users');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $row['active'] = (bool)$row['active'];
        $users[] = $row;
    }
    $result->finalize();

    return $users;
}

function createUser(SQLite3 $db, string $email, string $firstName, ?string $middleName, ?string $lastName, ?string $position, ?string $department, int $hourlyCost, int $role, ?string $notes): string
{
    $publicId = generateUID();

    $stmt = $db->prepare('INSERT INTO accounts (public_id, email, first_name, middle_name, last_name, position, department, hourly_cost, role, notes, created_on)
     VALUES (:public_id, :email, :first_name, :middle_name, :last_name, :position, :department, :hourly_cost, :role, :notes, :created_on)');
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

    return $publicId;
}

function updateUser(SQLite3 $db, string $publicId, string $email, string $firstName, ?string $middleName, ?string $lastName, ?string $position, ?string $department, float $hourlyCost, int $role, bool $active, ?string $notes)
{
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
    $stmt->bindValue(':active', $active ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->execute();
}

function deleteUser(SQLite3 $db, string $publicId)
{
    $deletedOn = strtotime('today midnight');

    $userId = getUserId($db, $publicId);

    $db->exec('BEGIN');
    $stmt = $db->prepare('UPDATE users SET deleted_on = :deleted_on WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':deleted_on', $deletedOn, SQLITE3_INTEGER);
    $stmt->execute();

    $stmt = $db->prepare('UPDATE time_entries SET deleted_on = :deleted_on WHERE user_key = :user_key');
    $stmt->bindValue(':user_key', $userId, SQLITE3_INTEGER);
    $stmt->bindValue(':deleted_on', $deletedOn, SQLITE3_INTEGER);
    $stmt->execute();
    $db->exec('COMMIT');
}
