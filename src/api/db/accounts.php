<?php

/**
 * api/db/accounts.php
 * 
 * The db operations for accounts.
 */

require_once '../_global.php';

function ensureAccountsTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS accounts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        account_number TEXT,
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

function createAccount($accountNumber, $email)
{
    $db = getAccountDB($accountNumber);
    if (!$db) {
        return false;
    }

    // insert the account info
    $stmt = $db->prepare('INSERT INTO accounts (account_number, email, created_on) VALUES (:account_number, :email, :created_on)');
    $stmt->bindValue(':account_number', $accountNumber, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    return true;
}

function udpateAccount()
{
    // TODO: implement
    return false;
}
