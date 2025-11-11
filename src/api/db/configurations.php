<?php

/**
 * api/db/configurations.php
 * 
 * The db oeprations for configurations using SQLITE3.
 * DELETE is not allowed.
 */

require_once '../_global.php';

function ensureConfigurationsTableExists(SQLite3 $db)
{
    // TODO: this table has no foreign dependencies. Consider only having key/value and removing id/public_id
    $db->exec('CREATE TABLE IF NOT EXISTS configurations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT UNIQUE NOT NULL,
        key TEXT UNIQUE NOT NULL,
        value TEXT NOT NULL
    )');
}

function getConfiguration(SQLite3 $db, string $publicId)
{
    $stmt = $db->prepare('SELECT key, value FROM configurations WHERE public_id = :public_id LIMIT 1');
    $result = $stmt->execute([':public_id' => $publicId]);
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();

    if (!$row) {
        return null;
    }

    return ['public_id' => $publicId, 'key' => $row['key'], 'value' => $row['value']];
}

function getAllConfigurations(SQLite3 $db)
{
    $configs = [];
    $result = $db->query('SELECT public_id, key, value FROM configurations');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $configs[] = ['public_id' => $row['public_id'], 'key' => $row['key'], 'value' => $row['value']];
    }
    $result->finalize();

    return $configs;
}

function createConfiguration(SQLite3 $db, string $key, string $value)
{
    $publicId = generateUID();

    $stmt = $db->prepare('INSERT INTO configurations (public_id, key, value) VALUES (:public_id, :key, :value)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':key', $key, SQLITE3_TEXT);
    $stmt->bindValue(':value', $value, SQLITE3_TEXT);
    $stmt->execute();
}

function updateConfiguration(SQLITE3 $db, string $publicId, string $value)
{
    $stmt = $db->prepare('UPDATE configurations SET value = :value WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':value', $value, SQLITE3_TEXT);
    $stmt->execute();

    $db->close();
    return true;
}
