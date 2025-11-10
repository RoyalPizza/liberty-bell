<?php

/**
 * api/db/subscriptions.php
 * 
 * The db oeprations for subscriptions.
 */

function ensureSubscriptionsTableExists($db)
{
    // TODO: subscription_date might not be clear its the date the subscription was charged origionally
    $db->exec('CREATE TABLE IF NOT EXISTS subscriptions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        interval INTEGER NOT NULL,
        auto_renew INTEGER NOT NULL DEFAULT 1,
        active INTEGER NOT NULL DEFAULT 1,
        subscription_date INTEGER NOT NULL
    )');
}
