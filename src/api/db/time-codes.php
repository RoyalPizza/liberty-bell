<?php

/**
 * api/db/time-codes.php
 * 
 * The db operations for time-codes.
 */

require_once __DIR__ . '/../_global.php';

function ensureTimeCodesTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS time_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT UNIQUE NOT NULL,
        name TEXT UNIQUE NOT NULL,
        active INTEGER NOT NULL DEFAULT 1,
        billable INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        created_on INTEGER NOT NULL,
        deleted_on INTEGER
    )');
}

function getTimeCodeId(SQLite3 $db, string $publicId): ?int
{
    $stmt = $db->prepare('SELECT id FROM time_codes WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_NUM);
    $result->finalize();
    return $row ? (int)$row[0] : null;
}

function getTimeCode(SQLite3 $db, string $publicId): ?array
{
    $stmt = $db->prepare('SELECT public_id, name, active, billable, notes, created_on, deleted_on FROM time_codes LIMIT 1');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();

    if ($row) {
        $row["active"] = (bool)$row['active'];
        $row["billable"] = (bool)$row['billable'];
    }

    return $row ?: null;
}

function getAllTimeCodes(SQLite3 $db): array
{
    $timeCodes = [];
    $result = $db->query('SELECT public_id, name, active, billable, notes, created_on, deleted_on FROM time_codes');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $row["active"] = (bool)$row['active'];
        $row["billable"] = (bool)$row['billable'];
        $timeCodes[] = $row;
    }
    $result->finalize();

    return $timeCodes;
}

function createTimeCode(SQLite3 $db, string $name, bool $active, bool $billable, ?string $notes): string
{
    $publicId = generateUID();

    $stmt = $db->prepare('INSERT INTO time_codes 
        (public_id, name, active, billable, notes, created_on) 
        VALUES (:public_id, :name, :active, :billable, :notes, :created_on)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':active', $active ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':billable', $billable ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->bindValue(':created_on', time(), SQLITE3_INTEGER);
    $stmt->execute();

    return $publicId;
}

function updateTimeCode(SQLite3 $db, string $publicId, string $name, bool $active, bool $billable, ?string $notes)
{
    $stmt = $db->prepare('UPDATE time_codes SET name = :name, active = :active, billable = :billable, notes = :notes WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':active', $active ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':billable', $billable ? 1 : 0, SQLITE3_INTEGER);
    $stmt->bindValue(':notes', $notes, SQLITE3_TEXT);
    $stmt->execute();
}

function deleteTimeCode(SQLite3 $db, string $publicId)
{
    $deletedOn = strtotime('today midnight');

    $timeCodeId = getTimeCodeId($db, $publicId);

    $db->exec('BEGIN');
    $stmt = $db->prepare('UPDATE time_codes SET deleted_on = :deleted_on WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':deleted_on', $deletedOn, SQLITE3_INTEGER);
    $stmt->execute();

    $stmt = $db->prepare('UPDATE time_entries SET deleted_on = :deleted_on WHERE time_code_key = :time_code_key');
    $stmt->bindValue(':time_code_key', $timeCodeId, SQLITE3_INTEGER);
    $stmt->bindValue(':deleted_on', $deletedOn, SQLITE3_INTEGER);
    $stmt->execute();
    $db->exec('COMMIT');
}
