<?php
define('PRODUCT_NAME', 'liberty-bell');

define('ROUTE_HOME', '/home.html');
define('ROUTE_LOGIN', '/login.html');

$os = strtoupper(PHP_OS);
if ($os === 'WINNT') {
    // TODO: change this to figure out if its C drive or not
    define('DATA_DIR', 'C:\\ProgramData\\' . PRODUCT_NAME);
    define ('LOGS_DIR', 'C:\\ProgramData\\' . PRODUCT_NAME . '\\logs');
} elseif ($os === 'DARWIN') {
    // TODO: not sure if this is correct for macos
    define('DATA_DIR', '/Users/Shared/' . PRODUCT_NAME );
    define('LOGS_DIR', '/Users/Shared/' . PRODUCT_NAME . '/logs' );
} else {
    define('DATA_DIR', '/var/lib/' . PRODUCT_NAME);
    define('LOGS_DIR', '/var/log/' . PRODUCT_NAME);
}

define ('DB_DIR', DATA_DIR);
define('DB_PATH', DATA_DIR . DIRECTORY_SEPARATOR . 'db.sqlite');