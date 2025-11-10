<?php

/**
 * api/db/time-codes.php
 * 
 * The db operations for time-codes.
 */

function ensureTimeCodesTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS time_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        name TEXT NOT NULL,
        customer_key INTEGER NOT NULL REFERENCES customers(id) ON DELETE CASCADE,
        active INTEGER NOT NULL DEFAULT 1,
        billable INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        created_on INTEGER NOT NULL
    )');
}

function getTimeCode($db, $publicId, $includeId = false)
{
    // TODO
}
