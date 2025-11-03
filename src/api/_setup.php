<?php
// TODO: Revaluate this script and how it should be handled.
// Likely not here in PHP.

require '_global.php';

try {
    // ensure folders exist
    $dirs = [
        DATA_DIR,
        DB_DIR,
        LOGS_DIR
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
    echo 'directories verified <br>';

    // some old debug stuff
    if (false) {
        echo 'Attempting to open: ' . DB_PATH . '<br>';
        echo 'Running as: ' . get_current_user() . '<br>';
        echo 'Effective user: ' . getenv('USERNAME') . '<br>';
        echo 'System user (whoami): ' . shell_exec('whoami') . '<br>';

        echo 'DB_PATH: ' . DB_PATH . '<br>';
        echo 'Exists? ' . (file_exists(DB_PATH) ? 'Yes' : 'No') . '<br>';
        echo 'Folder writable? ' . (is_writable(dirname(DB_PATH)) ? 'Yes' : 'No') . '<br>';
    }
    

    // ensure db exist
    $db = new SQLite3(DB_PATH, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
    $db->enableExceptions(true);

    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        user_id TEXT UNIQUE NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        last_login DATETIME
    )');

    echo 'database initalized <br>';
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . '<br>';
} finally {
    if (isset($db)) {
        $db->close();
    }
}
