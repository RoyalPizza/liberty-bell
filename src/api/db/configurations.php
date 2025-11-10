<?php

/**
 * api/db/configurations.php
 * 
 * The db oeprations for configurations using SQLITE3.
 * DELETE for configurations is not allowed.
 */

require_once '../_global.php';

function ensureConfigurationsTableExists($db)
{
    $db->exec('CREATE TABLE IF NOT EXISTS configurations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        public_id TEXT NOT NULL,
        key TEXT NOT NULL,
        value TEXT NOT NULL
    )');
}

function getConfiguration($accountNumber, $publicId)
{
    $db = getAccountDB($accountNumber);

    // fetch single configuration
    $stmt = $db->prepare('SELECT key, value FROM configurations WHERE public_id = :public_id LIMIT 1');
    $result = $stmt->execute([':public_id' => $publicId]);
    $row = $result->fetchArray(SQLITE3_ASSOC);
    $result->finalize();
    $db->close();

    if (!$row) {
        return null;
    }

    return ['public_id' => $publicId, 'key' => $row['key'], 'value' => $row['value']];
}

function getAllConfigurations($accountNumber)
{
    $db = getAccountDB($accountNumber);

    // fetch all configurations
    $configs = [];
    $result = $db->query('SELECT public_id, key, value FROM configurations');
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $configs[] = ['public_id' => $row['public_id'], 'key' => $row['key'], 'value' => $row['value']];
    }
    $result->finalize();
    $db->close();

    return $configs;
}

function createConfiguration($accountNumber, $key, $value)
{
    $db = getAccountDB($accountNumber);

    // ensure key doesnt already exist
    $stmt = $db->prepare("SELECT key FROM configurations WHERE key = :key LIMIT 1");
    $stmt->bindValue(':key', $key, SQLITE3_TEXT);
    $result = $stmt->execute();
    $row = $result->fetchArray();
    $result->finalize();
    if ($row) {
        $db->close();
        return false;
    }

    // create a unique ID
    $publicId = generateUID();

    // insert the new configuration
    $stmt = $db->prepare('INSERT INTO configurations (public_id, key, value) VALUES (:public_id, :key, :value)');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':key', $key, SQLITE3_TEXT);
    $stmt->bindValue(':value', $value, SQLITE3_TEXT);
    $stmt->execute();

    $db->close();
    return true;
}

function updateConfiguration($accountNumber, $publicId, $value)
{
    $db = getAccountDB($accountNumber);

    // update record
    $stmt = $db->prepare('UPDATE configurations SET value = :value WHERE public_id = :public_id');
    $stmt->bindValue(':public_id', $publicId, SQLITE3_TEXT);
    $stmt->bindValue(':value', $value, SQLITE3_TEXT);
    $stmt->execute();

    $db->close();
    return true;
}
