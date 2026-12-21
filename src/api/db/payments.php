<?php

/**
 * api/db/payments.php
 * 
 * The db oeprations for payments.
 * DELETE is not allowed.
 */

require_once __DIR__ . '/../_global.php';

function ensurePaymentsTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS payments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT UNIQUE NOT NULL,
        amount REAL NOT NULL,
        tax REAL NOT NULL,
        fee REAL NOT NULL,
        total REAL NOT NULL,
        status INTEGER NOT NULL,
        processed_on INTEGER NOT NULL
    )');
}

function getPayment(SQLite3 $db, string $publicId): ?array
{
    $stmt = $db->prepare('SELECT public_id, ammount, tax, fee, total, status, processed_on FROM payments WHERE public_id = :public_id LIMIT 1');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();
    return $row ?: null;
}

function getAllPayments($db): array
{
    $payments = [];
    $result = $db->query('SELECT public_id, ammount, tax, fee, total, status, processed_on FROM payments');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $payments[] = $row;
    }
    $result->finalize();

    return $payments;
}


function createPayment(SQLite3 $db, float $ammount, float $tax, float $fee, float $total, int $status): string
{
    $publicId = generateUID();

    $stmt = $db->prepare('INSERT INTO payments 
        (public_id, ammount, tax, fee, total, status, processed_on) 
        VALUES (:public_id, :ammount, :tax, :fee, :total, :status, :processed_on)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':ammount', $ammount, SQLITE3_FLOAT);
    $stmt->bindValue(':tax', $tax, SQLITE3_FLOAT);
    $stmt->bindValue(':fee', $fee, SQLITE3_FLOAT);
    $stmt->bindValue(':total', $total, SQLITE3_FLOAT);
    $stmt->bindValue(':status', $status, SQLITE3_INTEGER);
    $stmt->bindValue(':processed_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    return $publicId;
}
