<?php

/**
 * Admin Password Reset Script
 *
 * Run this whenever you need to regain admin access.
 *
 * Usage (from project root):
 *   php storage/database/reset_admin_password.php
 *
 * Or inside the Docker container:
 *   docker exec -it church_app php storage/database/reset_admin_password.php
 *
 * The script sets the admin password to the value you provide interactively
 * (or the hardcoded default below if running non-interactively in a pipe).
 */

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/Config/config.php';

// -----------------------------------------------------------------------
// Determine new password
// -----------------------------------------------------------------------
$isTTY = defined('STDIN') && stream_isatty(STDIN);

if ($isTTY) {
    // Interactive mode — prompt the user
    echo "=== Church Web App — Admin Password Reset ===\n\n";
    echo "Enter new password (input hidden): ";
    // Disable echo on Unix-like systems; fall back to visible input on Windows
    if (PHP_OS_FAMILY !== 'Windows') {
        system('stty -echo');
        $newPassword = trim((string) fgets(STDIN));
        system('stty echo');
        echo "\n";
    } else {
        $newPassword = trim((string) fgets(STDIN));
    }
} else {
    // Non-interactive (e.g. piped, CI) — use env var or default
    $newPassword = getenv('ADMIN_PASSWORD') !== false
        ? getenv('ADMIN_PASSWORD')
        : 'admin123';
    echo "Non-interactive mode — using password from ADMIN_PASSWORD env or default.\n";
}

if (strlen($newPassword) < 8) {
    fwrite(STDERR, "ERROR: Password must be at least 8 characters.\n");
    exit(1);
}

// -----------------------------------------------------------------------
// Update the database
// -----------------------------------------------------------------------
try {
    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);

    // Show all admin users
    $users = $pdo->query('SELECT id, username, email FROM admin_users')->fetchAll();
    if (empty($users)) {
        echo "No admin users found. Run the seed script first:\n";
        echo "  php storage/database/seed.php\n";
        exit(1);
    }

    echo "\nExisting admin users:\n";
    foreach ($users as $u) {
        echo "  [{$u['id']}] {$u['username']} <{$u['email']}>\n";
    }

    if (count($users) === 1) {
        $userId = (int) $users[0]['id'];
    } else {
        if ($isTTY) {
            echo "\nEnter user ID to reset [default: {$users[0]['id']}]: ";
            $input = trim((string) fgets(STDIN));
            $userId = $input !== '' ? (int) $input : (int) $users[0]['id'];
        } else {
            $userId = (int) $users[0]['id'];
        }
    }

    $stmt = $pdo->prepare('UPDATE admin_users SET password = :pw WHERE id = :id');
    $stmt->execute([':pw' => $hash, ':id' => $userId]);

    if ($stmt->rowCount() > 0) {
        echo "\n✅  Password updated for user ID {$userId}.\n";
        echo "    Log in at /admin/login with username: {$users[0]['username']}\n\n";
    } else {
        echo "\nWARNING: No rows were updated. Check the user ID.\n";
    }

} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
