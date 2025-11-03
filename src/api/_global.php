<?php
define('COMPANY_NAME', 'RoyalPizza');
define('PRODUCT_NAME', 'SomeWebsite');

define('ROUTE_HOME', '/home.html');
define('ROUTE_LOGIN', '/login.html');

// Setup data directory. This is where the db and all files external to the binaries live.
$os = strtoupper(PHP_OS);
if ($os === 'WINNT') {
    define('DATA_DIR', 'C:\\ProgramData\\' . COMPANY_NAME . '\\' . PRODUCT_NAME);
} elseif ($os === 'DARWIN') {
    define('DATA_DIR', '/Users/Shared/' . COMPANY_NAME . '/' . PRODUCT_NAME );
} else {
    define('DATA_DIR', '/var/lib/' . COMPANY_NAME . '/' . PRODUCT_NAME);
}

define ('DB_DIR', DATA_DIR);
define('DB_PATH', DATA_DIR . DIRECTORY_SEPARATOR . 'db.sqlite');

define ('LOGS_DIR', DATA_DIR . DIRECTORY_SEPARATOR . 'logs');