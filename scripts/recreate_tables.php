<?php
/**
 * Recreate database tables from `database/schema.sql`.
 *
 * Usage (CLI):
 *   php scripts/recreate_tables.php
 *
 * This script will execute the SQL statements in `database/schema.sql` using mysqli->multi_query.
 * It will disable foreign key checks while running so tables with FKs can be created/dropped safely.
 */

// Only run from CLI
if (php_sapi_name() !== 'cli') {
    echo "Please run this script from the command line: php scripts/recreate_tables.php\n";
    exit(1);
}

require_once __DIR__ . '/../app/autoload.php';

$config = require __DIR__ . '/../config/database.php';
$dbConfig = $config['connections']['mysql'];

$sqlFile = __DIR__ . '/../database/schema.sql';
if (!file_exists($sqlFile)) {
    echo "Cannot find schema file at: $sqlFile\n";
    exit(1);
}

echo "This will execute the SQL in 'database/schema.sql' against the configured database.\n";
echo "Host: {$dbConfig['host']}\nDatabase: {$dbConfig['database']}\nUser: {$dbConfig['username']}\n";
echo "Type 'yes' to continue: ";
$handle = fopen('php://stdin', 'r');
$line = trim(fgets($handle));
if (strtolower($line) !== 'yes') {
    echo "Aborted. No changes made.\n";
    exit(0);
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    echo "Failed to read schema file.\n";
    exit(1);
}

// Create mysqli connection
$mysqli = new mysqli($dbConfig['host'], $dbConfig['username'], $dbConfig['password']);
if ($mysqli->connect_errno) {
    echo "MySQL connection failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error . "\n";
    exit(1);
}

// Ensure we use the right database
if (!$mysqli->select_db($dbConfig['database'])) {
    // Try to create the database if CREATE DATABASE exists in schema, otherwise fail
    echo "Selecting database failed: " . $mysqli->error . "\n";
    // continue — schema.sql contains CREATE DATABASE and USE statements
}

// Disable foreign key checks and run multi-query
if (!$mysqli->query("SET foreign_key_checks = 0")) {
    echo "Failed to set foreign_key_checks: " . $mysqli->error . "\n";
}

// Execute the entire SQL using multi_query
if ($mysqli->multi_query($sql)) {
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
        // flush multi_query
    } while ($mysqli->more_results() && $mysqli->next_result());

    if ($mysqli->errno) {
        echo "Errors occurred while executing SQL: (" . $mysqli->errno . ") " . $mysqli->error . "\n";
    } else {
        echo "Schema executed successfully.\n";
    }
} else {
    echo "multi_query failed: (" . $mysqli->errno . ") " . $mysqli->error . "\n";
    exit(1);
}

if (!$mysqli->query("SET foreign_key_checks = 1")) {
    echo "Failed to re-enable foreign_key_checks: " . $mysqli->error . "\n";
}

$mysqli->close();
echo "Done.\n";
