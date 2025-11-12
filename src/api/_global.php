<?php

/**
 * _global.php
 * 
 * Contains global defines and functions to be used in almost every PHP file.
 */

define('PRODUCT_NAME', 'liberty-bell');

// TODO: update these links
define('ROUTE_HOME', '/home.html');
define('ROUTE_LOGIN', '/login.html');

if (PHP_OS_FAMILY === 'Linux') {
    // see https://refspecs.linuxfoundation.org/FHS_3.0/fhs/index.html
    define('WEB_DIR', '/var/www/' . PRODUCT_NAME);
    define('DATA_DIR', '/var/lib/' . PRODUCT_NAME);
    define('LOGS_DIR', '/var/log/' . PRODUCT_NAME);
    define('CONFIG_DIR', '/etc/' . PRODUCT_NAME);
} elseif (PHP_OS_FAMILY === 'Windows') {
    // see https://learn.microsoft.com/en-us/windows/deployment/usmt/usmt-recognized-environment-variables
    define('WEB_DIR', rtrim(getenv('ProgramFiles'), '\\') . '\\' . PRODUCT_NAME);
    define('DATA_DIR', rtrim(getenv('ALLUSERSPROFILE'), '\\') . '\\' . PRODUCT_NAME);
    define('LOGS_DIR', rtrim(getenv('ALLUSERSPROFILE'), '\\') . '\\' . PRODUCT_NAME . '\\logs');
    // TODO: add CONFIG_DIR path
} elseif (PHP_OS_FAMILY === 'Darwin') {
    // see https://developer.apple.com/library/archive/documentation/MacOSX/Conceptual/BPFileSystem/BPFileSystem.html
    define('WEB_DIR', '/Library/Application Support/' . PRODUCT_NAME);
    define('DATA_DIR', '/Library/Application Support/' . PRODUCT_NAME);
    define('LOGS_DIR', '/Library/Logs/' . PRODUCT_NAME);
    // TODO: add CONFIG_DIR path
} else {
    // is BSD, Solaris, or Unknown. Assume its unix style.
    define('WEB_DIR', '/var/www/' . PRODUCT_NAME);
    define('DATA_DIR', '/var/lib/' . PRODUCT_NAME);
    define('LOGS_DIR', '/var/log/' . PRODUCT_NAME);
    define('CONFIG_DIR', '/etc/' . PRODUCT_NAME);
}

// TODO: decide if we want a folder to hold the databases or not
//define('DB_DIR', DATA_DIR . DIRECTORY_SEPARATOR . 'db');
define('DB_DIR', DATA_DIR);
define('MASTER_DB_PATH', DB_DIR . DIRECTORY_SEPARATOR . 'master.sqlite');

// enums (we are on php v7 and I prefer this to classes)
define('SUBSCRIPTION_TRIAL',    1);
define('SUBSCRIPTION_MONTHLY',  2);
define('SUBSCRIPTION_ANNUALLY', 3);

define('REGISTRATION_CONFIRMING_EMAIL', 1);
define('REGISTRATION_EMAIL_CONFIRMED', 2);
define('REGISTRATION_PENDING_PAYMENT',  2);
define('REGISTRATION_PAYMENT_SUCCESS',  3);
define('REGISTRATION_PAYMENT_FAILED',   4);

define('SQLITE_CONSTRAINT_UNIQUE', 2067);

define('DEV_ACCOUNT_NUMBER', "12345");
define('DEV_USER_EMAIL', "example@example.com");

const ROLES = [
    'user'  => 1,
    'admin' => 2,
    'manager' => 3,
];

function generateUID() {
    $id = substr(bin2hex(random_bytes(8)), 0, 16);
    return $id;
}

function buildDatabasePath($accountNumber)
{
    return (DB_DIR . DIRECTORY_SEPARATOR . $accountNumber . '.sqlite');
}

function databaseExists($accountNumber)
{
    $dbPath = buildDatabasePath($accountNumber);
    return file_exists($dbPath);
}

function getMasterDB()
{
    $db = new Sqlite3(MASTER_DB_PATH, SQLITE3_OPEN_READWRITE);
    return $db;
}

function getAccountDB($accountNumber): SQLite3
{
    $dbPath = buildDatabasePath($accountNumber);
    $db = new Sqlite3($dbPath, SQLITE3_OPEN_READWRITE);
    return $db;
}


function generateAccountNumber()
{
    $accountNumber = '';
    do {
        $accountNumber = str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT);
    } while (databaseExists($accountNumber));
    return $accountNumber;
}
