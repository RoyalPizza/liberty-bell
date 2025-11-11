<?php

/**
 * api/db/subscriptions.php
 * 
 * The db oeprations for subscriptions.
 * DELETE is not allowed.
 */

require_once __DIR__ . '/../_global.php';

function ensureSubscriptionsTableExists($db)
{
    // TODO: subscription_date might not be clear its the date the subscription was charged origionally
    $db->exec('CREATE TABLE IF NOT EXISTS subscriptions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT UNIQUE NOT NULL,
        interval INTEGER NOT NULL,
        auto_renew INTEGER NOT NULL DEFAULT 1,
        active INTEGER NOT NULL DEFAULT 1,
        subscription_date INTEGER NOT NULL
    )');
}

function getSubscription(SQLite3 $db): ?array
{
    $stmt = $db->prepare('SELECT public_id, interval, auto_renew, active, subscription_date FROM subscriptions LIMIT 1');
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();
    if ($row) {
        $row['auto_renew'] = (bool)$row['auto_renew'];
        $row['active'] = (bool)$row['active'];
    }
    return $row ?: null;
}

function createSubscription(SQLite3 $db, int $interval, bool $autoRenew, int $subscriptionDate): string
{
    $publicId = generateUID();

    $stmt = $db->prepare('INSERT INTO subscriptions 
        (public_id, interval, auto_renew, active, subscription_date) 
        VALUES (:public_id, :interval, :auto_renew, :active, :subscription_date)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':interval', $interval, SQLITE3_INTEGER);
    $stmt->bindValue(':auto_renew', $autoRenew ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':active', 1, SQLITE3_INTEGER);
    $stmt->bindValue(':subscription_date', $subscriptionDate, SQLITE3_INTEGER);
    $stmt->execute();

    return $publicId;
}

function updateSubscription(SQLite3 $db, string $publicId, int $interval, bool $autoRenew, bool $active, int $subscriptionDate)
{
    $stmt = $db->prepare('UPDATE subscriptions SET interval = :interval, auto_rewnew = :auto_renew, active = :active, subscription_date = :subscription_date WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':interval', $interval, SQLITE3_INTEGER);
    $stmt->bindValue(':auto_renew', $autoRenew ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':active', $active ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':subscription_date', $subscriptionDate, SQLITE3_INTEGER);
    $stmt->execute();
}
