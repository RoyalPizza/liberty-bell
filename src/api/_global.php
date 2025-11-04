<?php
define('PRODUCT_NAME', 'liberty-bell');

// TODO: update these links
define('ROUTE_HOME', '/home.html');
define('ROUTE_LOGIN', '/login.html');

if (PHP_OS_FAMILY === 'Linux') {
    // see https://refspecs.linuxfoundation.org/FHS_3.0/fhs/index.html
    define('BINARY_DIR', '/usr/local/bin/' . PRODUCT_NAME);
    define('DATA_DIR', '/var/lib/' . PRODUCT_NAME);
    define('LOGS_DIR', '/var/log/' . PRODUCT_NAME);
}
elseif (PHP_OS_FAMILY === 'Windows') {
    // see https://learn.microsoft.com/en-us/windows/deployment/usmt/usmt-recognized-environment-variables
    define('BINARY_DIR', rtrim(getenv('ProgramFiles'), '\\') . '\\' . PRODUCT_NAME);
    define('DATA_DIR', rtrim(getenv('ALLUSERSPROFILE'), '\\') . '\\' . PRODUCT_NAME);
    define('LOGS_DIR', rtrim(getenv('ALLUSERSPROFILE'), '\\') . '\\' . PRODUCT_NAME . '\\logs');
} elseif (PHP_OS_FAMILY === 'Darwin') {
    // see https://developer.apple.com/library/archive/documentation/MacOSX/Conceptual/BPFileSystem/BPFileSystem.html
    define('BINARY_DIR', '/Library/Application Support/' . PRODUCT_NAME);
    define('DATA_DIR', '/Library/Application Support/' . PRODUCT_NAME);
    define('LOGS_DIR', '/Library/Logs/' . PRODUCT_NAME);
} else {
    // is BSD, Solaris, or Unknown. Assume its unix style.
    define('BINARY_DIR', '/usr/local/bin/' . PRODUCT_NAME);
    define('DATA_DIR', '/var/lib/' . PRODUCT_NAME);
    define('LOGS_DIR', '/var/log/' . PRODUCT_NAME);
}

define('DB_DIR', DATA_DIR . DIRECTORY_SEPARATOR . 'db');

function buildDatabasePath($accountNumber) {
    return (DB_DIR . DIRECTORY_SEPARATOR . $accountNumber . '.db');
}

function databaseExists($accountNumber) {
    $dbPath = buildDatabasePath($accountNumber);
    // TODO: check if file exists
    return false;
}

function ensureDatabaseExists($accountNumber) {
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
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )');

    return $db;
}