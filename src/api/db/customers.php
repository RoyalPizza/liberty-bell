<?php

/**
 * api/db/customers.php
 * 
 * The db operations for customers using SQLITE3.
 */

require_once '../_global.php';

function ensureCustomersTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS customers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        name TEXT NOT NULL,
        representative TEXT,
        email TEXT,
        street TEXT,
        city TEXT,
        state TEXT,
        zip TEXT,
        phone TEXT,
        billable INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        created_on INTEGER NOT NULL
    )');
}

function getCustomer($accountNumber, $publicId)
{
    $db = getAccountDB($accountNumber);

    // fetch single customer
    $stmt = $db->prepare('SELECT name, representative, email, street, city, state, zip, phone, bilable, notes, created_on FROM customers WHERE public_id = :public_id LIMIT 1');
    $result = $stmt->execute([':public_id' => $publicId]);
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();
    $db->close();

    if (!$row) {
        return null;
    }

    return [
        'public_id' => $publicId,
        'name' => $row['name'],
        'representative' => $row['representative'],
        'email' => $row['email'],
        'street' => $row['street'],
        'city' => $row['city'],
        'state' => $row['state'],
        'zip' => $row['zip'],
        'phone' => $row['phone'],
        'bilable' => $row['bilable'],
        'notes' => $row['notes'],
        'created_on' => $row['created_on']
    ];
}

function createCustomer($accountNumber, $name, $representative, $email, $street, $city, $state, $zip, $phone, $billable, $notes)
{
    $db = getAccountDB($accountNumber);

    // ensure customer name doesnt already exist
    $stmt = $db->prepare("SELECT name FROM customers WHERE name = :name LIMIT 1");
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();
    $result->finalize();
    if ($row) {
        $db->close();
        return false;
    }

    // create a unique ID
    $publicId = generateUID();

    // insert the customer
    $stmt = $db->prepare('INSERT INTO customers (public_id, name, representative, email, street, city, state, zip, phone, billable, notes, created_on) VALUES (:public_id, :name, :representative, :email, :street, :city, :state, :zip, :phone, :billable, :notes, :created_on)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':representative', $representative, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':street', $street, SQLITE3_TEXT);
    $stmt->bindValue(':city', $city, SQLITE3_TEXT);
    $stmt->bindValue(':state', $state, SQLITE3_TEXT);
    $stmt->bindValue(':zip', $zip, SQLITE3_TEXT);
    $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    $stmt->bindValue(':billable', $billable, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    $db->close();
    return true;
}

function updateCustomer($accountNumber, $publicId, $name, $representative, $email, $street, $city, $state, $zip, $phone, $billable, $notes)
{
    $db = getAccountDB($accountNumber);

    // ensure customer name doesnt already exist
    $stmt = $db->prepare("SELECT public_id, name FROM customers WHERE public_id != :public_id AND name = :name LIMIT 1");
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();
    $result->finalize();
    if ($row) {
        $db->close();
        return false;
    }

    // update the customer
    $stmt = $db->prepare('UPDATE customers SET 
        name = :name, 
        representative = :representative, 
        email = :email, 
        street = :street, 
        city = :city, 
        state = :state, 
        zip = :zip, 
        phone = :phone, 
        billable = :billable, 
        notes = :notes
        WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':representative', $representative, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':street', $street, SQLITE3_TEXT);
    $stmt->bindValue(':city', $city, SQLITE3_TEXT);
    $stmt->bindValue(':state', $state, SQLITE3_TEXT);
    $stmt->bindValue(':zip', $zip, SQLITE3_TEXT);
    $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    $stmt->bindValue(':billable', $billable, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->execute();

    $db->close();
    return true;
}

function deleteCustomer($accountNumber, $publicId)
{
    // TODO: ask Tim how we ant to handle this
    return false;
}
