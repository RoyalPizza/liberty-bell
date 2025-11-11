<?php

/**
 * _setup.php
 * 
 * This script will setup a server to run our website.
 * Creates the master DB, sets up directories, config, etc...
 */

require_once '_global.php';
require_once 'db/accounts.php';
require_once 'db/configurations.php';
require_once 'db/customers.php';
require_once 'db/payments.php';
require_once 'db/subscriptions.php';
require_once 'db/time-codes.php';
require_once 'db/time-entries.php';
require_once 'db/users.php';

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
    return true;
}


function ensureAccountDatabaseExists($accountNumber, $email)
{
    $accountNumber = generateAccountNumber();

    // create db file
    $dbPath = buildDatabasePath($accountNumber);
    $db = new Sqlite3($dbPath, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
    $db->enableExceptions(true);

    // add all tables
    ensureAccountsTableExists($db);
    ensureConfigurationsTableExists($db);
    ensureSubscriptionsTableExists($db);
    ensurePaymentsTableExists($db);
    ensureTimeCodesTableExists($db);
    ensureUserTableExists($db);
    ensureTimeEntriesTableExists($db);

    // ensure org account info is entered
    createAccount($db, $accountNumber, $email);
    $db->close();

    return true;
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
