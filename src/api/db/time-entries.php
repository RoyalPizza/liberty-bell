<?php

/**
 * api/db/time-entries.php
 * 
 * The db operations for time-entries using SQLITE3.
 */

require_once '../_global.php';
require_once 'users.php';
require_once 'time-codes.php';

function ensureTimeEntriesTableExists($db)
{
    // Note: user is a key so that names are just links. This saves data.
    // Note: time code is a key. This means time code updates will be update on reporting, but that is fine.

    $db->exec('CREATE TABLE IF NOT EXISTS time_entries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        user_key INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        time_code_key INTEGER NOT NULL REFERENCES time_codes(id) ON DELETE CASCADE,
        start_time INTEGER NOT NULL,
        end_time INTEGER NOT NULL,
        description TEXT,
        billable INTEGER NOT NULL,
        locked INTEGER NOT NULL DEFAULT 0,
        hourly_cost REAL NOT NULL DEFAULT 0,
        created_on INTEGER NOT NULL,
        updated_on INTEGER
    )');
}

// TODO: decide what getters we need for time entries

function createTimeEntry($accountNumber, $userPublicId, $timeCodePublicId, $startTime, $endTime, $description, $billable, $hourlyCost)
{
    // TODO: decide if I prefer to keep full returns like this, or have specific functions
    // the pro/con is that the standard crud functions all make their own db.
    // I could isntead make $db be a param and only acquire it if null.
    // That way one operation is one db open, instead of multiple like this.
    $user = getUser($accountNumber, $userPublicId, true);
    $timeCode = getTimeCode($accountNumber, $timeCodePublicId, true);

    if (!$user || !$timeCode) {
        return false;
    }

    if ($hourlyCost <= 0) {
        $hourlyCost = $user['hourly_cost'];
    }

    $db = getAccountDB($accountNumber);

    // create a unique ID
    $publicId = generateUID();

    // insert the time entry
    $stmt = $db->prepare('INSERT INTO time_entries (public_id, user_key, time_code_key, start_time, end_time, description, billable, hourly_cost, created_on) VALUES (:public_id, :user_key, :time_code_key, :start_time, :end_time, :description, :billable, :hourly_cost, :created_on)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':user_key', $user['id'], SQLITE3_INTEGER);
    $stmt->bindValue(':time_code_key', $timeCode['id'], SQLITE3_INTEGER);
    $stmt->bindValue(':start_time', $startTime, SQLITE3_INTEGER);
    $stmt->bindValue(':end_time', $endTime, SQLITE3_INTEGER);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':billable', $billable, SQLITE3_INTEGER);
    $stmt->bindValue(':hourly_cost', $hourlyCost, SQLITE3_FLOAT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    $db->close();
    return true;
}
