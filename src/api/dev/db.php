<?php

/**
 * dev/db.php
 * 
 * A dev script for doing diagnostics and dev functions with the DB.
 * Do not ship this with the project.
 */

require_once '../_global.php';
require_once '../_utility.php';

$method = $_SERVER['REQUEST_METHOD'];

function getDatabseFilenames()
{
    $dbnames = [];
    $files = scandir(DB_DIR);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        if (pathinfo($file, PATHINFO_EXTENSION) === 'sqlite') {
            $dbname = pathinfo($file, PATHINFO_FILENAME);
            $dbnames[] = $dbname;
        }
    }
    return $dbnames;
}

function getDatabseInfo($dbname)
{
    if ($dbname === 'master') {
        return '...';
    } else {
        $db = getAccountDB($dbname);
        $query = "SELECT email, created_on FROM accounts LIMIT 1";
        $result = $db->query($query);
        $info = '';
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $time = gmdate('Y-m-d H:i:s', $row['created_on']);
            $info = $row['email'] . ', ' . $time;
        }
        $result->finalize();
        $db->close();
        return $info;
    }
}

function deleteDatabases()
{
    $files = scandir(DB_DIR);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        if (pathinfo($file, PATHINFO_EXTENSION) === 'sqlite') {
            $dbname = pathinfo($file, PATHINFO_FILENAME);
            $dbpath = buildDatabasePath($dbname);
            if (!unlink($dbpath)) {
                return false;
            }
        }
    }

    return true;
}

// gets all databases
if ($method === 'GET') {
    $dbnames = getDatabseFilenames();
    $dbinfos = []; // array of strings
    foreach ($dbnames as $dbname) {
        $info = getDatabseInfo($dbname);
        $dbinfos[] = ['dbname' => $dbname, 'info' => $info];
    }
    header('Content-Type: application/json');
    echo json_encode($dbinfos);
    exit;
}

// deletes all databases and recreates master database
else if ($method === 'DELETE') {
    $deleteResult = deleteDatabases();
    $masterResult = ensureMasterDatabaseExists();
    $ok = $deleteResult && $masterResult;
    if (!$ok) error_log('delete: ' . $deleteResult . ' master: ' . $masterResult);
    http_response_code($ok ? 205 : 500);
    exit;
}

// generates a new random account database
else if ($method === 'POST') {
    // TODO: change this to not look like "users" and be orgs instead
    $accountNumber = generateAccountNumber();
    $onePieceEmails = [
        'threeswords@goingmerry.com',        // Zoro
        'rubberman@thousand-sunny.com',      // Luffy
        'catburglar@goingmerry.com',         // Nami
        'cyborg@thousand-sunny.com',         // Franky
        'sogeking@goingmerry.com',           // Usopp
        'blackleg@baratie.com',              // Sanji
        'doctor@drum-island.com',            // Chopper
        'archaeologist@ohara.com',           // Robin
        'helmsman@thousand-sunny.com',       // Jinbe
        'musician@brooklyn.com'              // Brook
    ];
    $email = $onePieceEmails[array_rand($onePieceEmails)];
    $ok = ensureAccountDatabaseExists($accountNumber, $email);
    if (!$ok) error_log('account: ' . $accountNumber . ' email: ' . $email);
    http_response_code($ok ? 205 : 500);
    exit;
}

else {
    http_response_code(405);
    exit;
}