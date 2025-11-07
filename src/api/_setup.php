<?php

/**
 * _setup.php
 * 
 * This script will setup a server to run our website.
 * Creates the master DB, sets up directories, config, etc...
 */

require '_utility.php';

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
