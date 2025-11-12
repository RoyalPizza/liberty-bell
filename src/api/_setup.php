<?php

/**
 * api/_setup.php
 * 
 * A script for running install functions.
 */

require_once __DIR__ . '/_global.php';
require_once __DIR__ . '/_utility.php';

try {
    printDiagnostics();
    echo 'Diag Printed' . '<br>';
    ensureDirectoriesExists();
    echo 'Direcotires Setup' . '<br>';
    ensureConfigExists();
    echo 'Configs Setup' . '<br>';
    ensureMasterDatabaseExists();
    echo 'Master DB Setup' . '<br>';
    ensureAccountDatabaseExists(DEV_ACCOUNT_NUMBER, DEV_USER_EMAIL);
    echo 'Setup Complete' . '<br>';
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . '<br>';
} finally {
    if (isset($db)) {
        $db->close();
    }
}
