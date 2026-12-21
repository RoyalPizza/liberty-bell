<?php

/**
 * api/db/accounts.php
 * 
 * The db operations for accounts using SQLITE3.
 * DELETE is not allowed.
 */

require_once __DIR__ . '/../_global.php';

function ensureAccountsTableExists(SQLite3 $db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS accounts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        account_number TEXT UNIQUE,
        email TEXT UNIQUE NOT NULL,
        street TEXT,
        city TEXT,
        state TEXT,
        zip TEXT,
        phone TEXT,
        active INTEGER NOT NULL DEFAULT 1,
        created_on INTEGER NOT NULL
    )');
}

function getAccount(SQLite3 $db): ?array
{
    // Note: there is only one record in this table ever
    $stmt = $db->prepare('SELECT account_number, email, street, city, state, zip, phone, active, created_on FROM accounts LIMIT 1');
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();

    if ($row) {
        $row['active'] = (bool)$row['active'];
    }

    return $row;
}

function createAccount(SQLite3 $db, string $accountNumber, string $email)
{
    // TODO: there should only ever be one table. Either leave this to programmer error, or throw an exception if a record exists already

    $stmt = $db->prepare('INSERT INTO accounts 
        (account_number, email, created_on) 
        VALUES (:account_number, :email, :created_on)');
    $stmt->bindValue(':account_number', $accountNumber, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();
}

function updateAccount(SQLite3 $db, string $accountNumber, string $email, ?string $street, ?string $city, ?string $state, ?string $zip, ?string $phone, bool $active)
{
    // Note: unlike other tables, public_id is called account_number; and is 5 characters.
    $stmt = $db->prepare('UPDATE accounts 
        SET email = :email,
            street = :street,
            city = :city,
            state = :state,
            zip = :zip,
            phone = :phone,
            active = :active
        WHERE account_number = :account_number');

    $stmt->bindValue(':account_number', $accountNumber, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':street', $street, SQLITE3_TEXT);
    $stmt->bindValue(':city', $city, SQLITE3_TEXT);
    $stmt->bindValue(':state', $state, SQLITE3_TEXT);
    $stmt->bindValue(':zip', $zip, SQLITE3_TEXT);
    $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    $stmt->bindValue(':active', $active ? 1 : 0, SQLITE3_INTEGER);
    $stmt->execute();
}
