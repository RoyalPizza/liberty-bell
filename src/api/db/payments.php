<?php

/**
 * api/db/payments.php
 * 
 * The db oeprations for payments.
 */

function ensurePaymentsTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS payments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        amount NUMERIC NOT NULL,
        tax NUMERIC NOT NULL,
        fee NUMERIC NOT NULL,
        total NUMERIC NOT NULL,
        status INTEGER NOT NULL,
        processed_on INTEGER NOT NULL
    )');
}
