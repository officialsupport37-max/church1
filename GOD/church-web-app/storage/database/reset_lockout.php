<?php
/**
 * One-time script to clear all rate limit lockouts.
 * Run once from the project root, then delete this file.
 *
 * Usage:
 *   php storage/database/reset_lockout.php
 */

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/Config/config.php';

$pdo = new PDO('sqlite:' . DB_PATH, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$pdo->exec("DELETE FROM rate_limits");

echo "All rate limit records cleared. You can now log in." . PHP_EOL;
echo "Delete this file after use: storage/database/reset_lockout.php" . PHP_EOL;
