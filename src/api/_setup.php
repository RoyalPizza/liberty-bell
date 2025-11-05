<?php

/**
 * _setup.php
 * 
 * This script will setup a server to run our website.
 * Creates the master DB, sets up directories, config, etc...
 */

require '_global.php';

// 0755 is a folder permission octal. (rwxr-xr-x)
DEFINE('DIR_PERMISSIONS', 0755);

function printDiagnostics()
{
    echo 'Attempting to open: ' . DATA_DIR . '<br>';
    echo 'Running as: ' . get_current_user() . '<br>';
    echo 'Effective user: ' . (getenv('USER') ?: getenv('USERNAME') ?: 'unknown') . '<br>';
    echo 'System user (whoami): ' . shell_exec('whoami') . '<br>';

    echo 'WEB_DIR: ' . WEB_DIR . ' ' . (file_exists(WEB_DIR) ? 'Yes' : 'No') . '<br>';
    echo 'DATA_DIR: ' . DATA_DIR . ' ' . (file_exists(DATA_DIR) ? 'Yes' : 'No') . '<br>';
    echo 'LOGS_DIR: ' . LOGS_DIR . ' ' . (file_exists(LOGS_DIR) ? 'Yes' : 'No') . '<br>';
    echo 'CONFIG_DIR: ' . CONFIG_DIR . ' ' . (file_exists(CONFIG_DIR) ? 'Yes' : 'No') . '<br>';

    echo 'Folder writable? ' . (is_writable(dirname(DATA_DIR)) ? 'Yes' : 'No') . '<br>';
}

function ensureDirectoriesExists()
{
    $dirs = [
        WEB_DIR,
        DATA_DIR,
        LOGS_DIR,
        CONFIG_DIR
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, DIR_PERMISSIONS, true);
        }
    }
}

function ensureConfigExists()
{
    // TODO: implement default configuration file
}

function ensureMasterDatabaseExists()
{
    $db = new Sqlite3(MASTER_DB_PATH, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
    $db->enableExceptions(true);

    $db->exec('CREATE TABLE IF NOT EXISTS registrations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        company TEXT,
        email TEXT,
        subscription INTEGER,
        status INTEGER,
        email_confirm_code TEXT,
        created_on INTEGER NOT NULL
    )');

    $db->close();
}

// TODO: this will need to be moved
function ensureDatabaseExists($accountNumber)
{
    $dbPath = buildDatabasePath($accountNumber);
    $db = new Sqlite3($dbPath, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
    $db->enableExceptions(true);

    $db->exec('CREATE TABLE IF NOT EXISTS accounts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        account_number TEXT,
        email TEXT UNIQUE NOT NULL,
        street TEXT,
        city TEXT,
        state TEXT,
        zip TEXT,
        phone TEXT,
        active INTEGER,
        created_on INTEGER NOT NULL
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS time_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        customer_key INTEGER NOT NULL REFERENCES customers(id) ON DELETE CASCADE,
        active INTEGER NOT NULL DEFAULT 1,
        billable INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        created_on INTEGER NOT NULL
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS customers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        representative TEXT,
        email TEXT,
        street TEXT,
        city TEXT,
        state TEXT,
        zip TEXT,
        phone TEXT,
        billable INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        created_on INTEGER NOT NULL
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_number TEXT,
        email TEXT,
        first_name TEXT NOT NULL,
        middle_name TEXT,
        last_name TEXT NOT NULL,
        position TEXT,
        department TEXT,
        hourly_cost INTEGER,
        role INTEGER,
        active INTEGER NOT NULL DEFAULT 1,
        notes TEXT,
        created_on INTEGER NOT NULL,
        last_login INTEGER
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS time_entries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_key INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        time_code_key INTEGER NOT NULL REFERENCES time_codes(id) ON DELETE CASCADE,
        start_time INTEGER NOT NULL,
        end_time INTEGER NOT NULL,
        description TEXT,
        billable INTEGER NOT NULL,
        locked INTEGER NOT NULL DEFAULT 0,
        created_on INTEGER NOT NULL,
        updated_on INTEGER NOT NULL
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS payments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ammount NUMERIC NOT NULL,
        tax NUMERIC NOT NULL,
        fee NUMERIC NOT NULL,
        total NUMERIC NOT NULL,
        status INTEGER NOT NULL,
        processed_on INTEGER NOT NULL,
    )');

    // TODO: subscription_date might not be clear its the date the subscription was charged origionally
    $db->exec('CREATE TABLE IF NOT EXISTS subscriptions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        interval INTEGER NOT NULL,
        auto_renew INTEGER NOT NULL DEFAULT 1,
        active INTEGER NOT NULL DEFAULT 1
        subscription_date INTEGER NOT NULL
    )');

    $db->exec('CREATE TABLE IF NOT EXISTS configurations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        key TEXT NOT NULL,
        value TEXT NOT NULL
    )');

    $db->close();
}

try {
    printDiagnostics();
    ensureDirectoriesExists();
    ensureConfigExists();
    ensureMasterDatabaseExists();
    echo 'Setup Complete' . '<br>';
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . '<br>';
} finally {
    if (isset($db)) {
        $db->close();
    }
}
