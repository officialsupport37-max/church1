<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\SermonsController;
use App\Models\SermonModel;

/**
 * Integration tests for admin CRUD operations on sermons.
 *
 * Flow: admin login → create sermon → verify in listing → delete → verify removed.
 */
class AdminCrudTest extends IntegrationTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE admin_users (
                id            INTEGER PRIMARY KEY AUTOINCREMENT,
                username      TEXT    NOT NULL UNIQUE,
                password_hash TEXT    NOT NULL,
                created_at    TEXT    NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("
            CREATE TABLE rate_limits (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                key          TEXT    NOT NULL UNIQUE,
                attempts     INTEGER NOT NULL DEFAULT 0,
                locked_until TEXT,
                last_attempt TEXT    NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("
            CREATE TABLE sermons (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                title       TEXT    NOT NULL,
                slug        TEXT    NOT NULL UNIQUE,
                preacher    TEXT    NOT NULL DEFAULT '',
                description TEXT    NOT NULL DEFAULT '',
                youtube_url TEXT,
                audio_url   TEXT,
                sermon_date TEXT    NOT NULL DEFAULT '2024-01-01'
            )
        ");

        // Insert admin user
        $hash = password_hash('admin-pass', PASSWORD_BCRYPT);
        $this->pdo->prepare(
            "INSERT INTO admin_users (username, password_hash) VALUES ('admin', :hash)"
        )->execute([':hash' => $hash]);
    }

    private function loginAsAdmin(): void
    {
        $this->withCsrf();
        $_POST['username'] = 'admin';
        $_POST['password'] = 'admin-pass';

        ob_start();
        try {
            (new AuthController())->login();
        } catch (\Throwable $e) {
            // redirect() calls exit()
        }
        ob_end_clean();
    }

    public function testAdminCanCreateSermonAndVerifyInListing(): void
    {
        $this->loginAsAdmin();
        $this->assertNotEmpty($_SESSION['admin_id'], 'Admin should be logged in');

        // Create a sermon via the model directly (bypassing file upload)
        $model = new SermonModel();
        $id    = $model->create([
            'title'       => 'Test Sermon',
            'preacher'    => 'Pastor Test',
            'sermon_date' => '2024-06-01',
            'description' => 'A test sermon',
            'youtube_url' => '',
            'audio_url'   => null,
            'slug'        => 'test-sermon',
        ]);

        $this->assertGreaterThan(0, $id);

        // Verify it appears in the listing
        $sermons = $model->findAll();
        $this->assertCount(1, $sermons);
        $this->assertSame('Test Sermon', $sermons[0]['title']);
    }

    public function testAdminCanDeleteSermonAndVerifyRemoved(): void
    {
        $this->loginAsAdmin();

        $model = new SermonModel();
        $id    = $model->create([
            'title'       => 'Sermon To Delete',
            'preacher'    => 'Pastor Test',
            'sermon_date' => '2024-06-01',
            'description' => '',
            'youtube_url' => '',
            'audio_url'   => null,
            'slug'        => 'sermon-to-delete',
        ]);

        // Verify it exists
        $this->assertNotNull($model->find($id));

        // Delete it
        $deleted = $model->delete($id);
        $this->assertTrue($deleted);

        // Verify it's gone
        $this->assertNull($model->find($id));
        $this->assertCount(0, $model->findAll());
    }

    public function testFullAdminCrudFlow(): void
    {
        $this->loginAsAdmin();

        $model = new SermonModel();

        // Create
        $id = $model->create([
            'title'       => 'Full Flow Sermon',
            'preacher'    => 'Pastor Flow',
            'sermon_date' => '2024-07-01',
            'description' => 'Full CRUD test',
            'youtube_url' => '',
            'audio_url'   => null,
            'slug'        => 'full-flow-sermon',
        ]);

        // Verify in listing
        $all = $model->findAll();
        $this->assertCount(1, $all);
        $this->assertSame('Full Flow Sermon', $all[0]['title']);

        // Update
        $model->update($id, ['title' => 'Updated Sermon']);
        $updated = $model->find($id);
        $this->assertSame('Updated Sermon', $updated['title']);

        // Delete
        $model->delete($id);
        $this->assertCount(0, $model->findAll());
        $this->assertNull($model->find($id));
    }
}
