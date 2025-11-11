<?php

/**
 * api/db/time-entries.php
 * 
 * The db operations for time-entries using SQLITE3.
 */

require_once __DIR__ . '/../_global.php';

function ensureTimeEntriesTableExists($db)
{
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
        updated_on INTEGER,
        deleted_on INTEGER
    )');
}

// TODO: implement GET, GET ALL. These require "views" to translate the id to public_id.

function createTimeEntry(SQLite3 $db, int $userId, int $timeCodeId, int $startTime, int $endTime, ?string $description, bool $billable, float $hourlyCost): string
{
    $publicId = generateUID();

    $stmt = $db->prepare('INSERT INTO time_entries (public_id, user_key, time_code_key, start_time, end_time, description, billable, hourly_cost, created_on) VALUES (:public_id, :user_key, :time_code_key, :start_time, :end_time, :description, :billable, :hourly_cost, :created_on)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':user_key', $userId, SQLITE3_INTEGER);
    $stmt->bindValue(':time_code_key', $timeCodeId, SQLITE3_INTEGER);
    $stmt->bindValue(':start_time', $startTime, SQLITE3_INTEGER);
    $stmt->bindValue(':end_time', $endTime, SQLITE3_INTEGER);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':billable', $billable, SQLITE3_INTEGER);
    $stmt->bindValue(':hourly_cost', $hourlyCost, SQLITE3_FLOAT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    return $publicId;
}

function updateTimeEntry(SQLite3 $db, string $publicId, int $timeCodeId, int $startTime, int $endTime, ?string $description, bool $billable, float $hourlyCost)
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

    $stmt = $db->prepare("UPDATE time_entries SET
        time_code_key = :time_code_key, 
        start_time = :start_time, 
        end_time = :end_time, 
        description = :description, 
        billable = :billable, 
        hourly_cost = :hourly_cost, 
        updated_on = :updated_on
        WHERE public_id = :public_id");


    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':time_code_key', $timeCodeId, SQLITE3_INTEGER);
    $stmt->bindValue(':start_time', $startTime, SQLITE3_INTEGER);
    $stmt->bindValue(':end_time', $endTime, SQLITE3_INTEGER);
    $stmt->bindValue(':description', $description, SQLITE3_TEXT);
    $stmt->bindValue(':billable', $billable, SQLITE3_INTEGER);
    $stmt->bindValue(':hourly_cost', $hourlyCost, SQLITE3_FLOAT);
    $stmt->bindValue(':updated_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    return $publicId;
}

function deleteTimeEntry(SQLite3 $db, string $publicId)
{
    $deletedOn = strtotime('today midnight');

    $stmt = $db->prepare('UPDATE time_entries SET deleted_on = :deleted_on WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':deleted_on', $deletedOn, SQLITE3_INTEGER);
    $stmt->execute();
}
