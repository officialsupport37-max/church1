<?php

/**
 * Database Seed Script
 *
 * Initialises the SQLite database by running schema.sql and inserting
 * default rows for site_settings and admin_users.
 *
 * Usage (from project root):
 *   php storage/database/seed.php
 *
 * Safe to run multiple times — all inserts use INSERT OR IGNORE.
 */

// ---------------------------------------------------------------------------
// Bootstrap
// ---------------------------------------------------------------------------

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/Config/config.php';

// ---------------------------------------------------------------------------
// Main
// ---------------------------------------------------------------------------

try {
    // 1. Open PDO connection to the SQLite database defined in config.php
    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    echo "Connected to database: " . DB_PATH . PHP_EOL;

    // 2. Read and execute schema.sql to create all tables
    $schemaPath = __DIR__ . '/schema.sql';
    $schemaSql  = file_get_contents($schemaPath);

    if ($schemaSql === false) {
        throw new RuntimeException("Could not read schema file: {$schemaPath}");
    }

    $pdo->exec($schemaSql);
    echo "Schema applied successfully." . PHP_EOL;

    // 3. Insert default site_settings row (id = 1)
    $stmt = $pdo->prepare(
        "INSERT OR IGNORE INTO site_settings (id, church_name, tagline)
         VALUES (1, :church_name, :tagline)"
    );
    $stmt->execute([
        ':church_name' => 'Grace Community Church',
        ':tagline'     => 'Worship. Grow. Serve.',
    ]);

    if ($stmt->rowCount() > 0) {
        echo "Default site settings inserted." . PHP_EOL;
    } else {
        echo "Site settings row already exists — skipped." . PHP_EOL;
    }

    // 4. Insert default admin user
    $passwordHash = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]);

    $stmt = $pdo->prepare(
        "INSERT OR IGNORE INTO admin_users (username, email, password)
         VALUES (:username, :email, :password)"
    );
    $stmt->execute([
        ':username' => 'admin',
        ':email'    => 'admin@church.local',
        ':password' => $passwordHash,
    ]);

    if ($stmt->rowCount() > 0) {
        echo "Default admin user created (username: admin)." . PHP_EOL;
    } else {
        echo "Admin user already exists — skipped." . PHP_EOL;
    }

    // 5. Add new site_settings columns if they don't exist (safe to run multiple times)
    $newColumns = [
        'ALTER TABLE site_settings ADD COLUMN youtube_live_url TEXT',
        'ALTER TABLE site_settings ADD COLUMN tiktok_live_url TEXT',
        'ALTER TABLE site_settings ADD COLUMN google_meet_url TEXT',
        'ALTER TABLE site_settings ADD COLUMN youtube_live_description TEXT',
        'ALTER TABLE site_settings ADD COLUMN youtube_live_start TEXT',
        'ALTER TABLE site_settings ADD COLUMN tiktok_live_description TEXT',
        'ALTER TABLE site_settings ADD COLUMN tiktok_live_start TEXT',
        'ALTER TABLE site_settings ADD COLUMN google_meet_passcode TEXT',
    ];
    foreach ($newColumns as $sql) {
        try {
            $pdo->exec($sql);
        } catch (\PDOException $e) {
            // Column already exists — ignore
        }
    }
    echo "Site settings columns checked/added." . PHP_EOL;

    echo "Seeding complete." . PHP_EOL;

} catch (Throwable $e) {
    fwrite(STDERR, "Seed error: " . $e->getMessage() . PHP_EOL);
    fwrite(STDERR, $e->getTraceAsString() . PHP_EOL);
    exit(1);
}
