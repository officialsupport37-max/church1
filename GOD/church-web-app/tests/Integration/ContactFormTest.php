<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Controllers\ContactController;
use App\Models\ContactModel;

/**
 * Integration tests for the contact form flow.
 *
 * Tests the full path: POST data → ContactController::submit() → ContactModel::create()
 */
class ContactFormTest extends IntegrationTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE contact_messages (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                name         TEXT    NOT NULL,
                email        TEXT    NOT NULL,
                message      TEXT    NOT NULL,
                is_read      INTEGER NOT NULL DEFAULT 0,
                submitted_at TEXT    NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("
            CREATE TABLE site_settings (
                id    INTEGER PRIMARY KEY AUTOINCREMENT,
                key   TEXT    NOT NULL UNIQUE,
                value TEXT    NOT NULL DEFAULT ''
            )
        ");
    }

    public function testValidSubmissionStoresRecordAndReturnsSuccess(): void
    {
        $this->withCsrf();
        $_POST['name']    = 'John Doe';
        $_POST['email']   = 'john@example.com';
        $_POST['message'] = 'Hello, I have a question.';

        ob_start();
        try {
            (new ContactController())->submit();
        } catch (\Throwable $e) {
            // Controller calls exit() after json() — caught here
        }
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertNotNull($response);
        $this->assertTrue($response['success']);

        // Verify the record was stored
        $model    = new ContactModel();
        $messages = $model->findAll();
        $this->assertCount(1, $messages);
        $this->assertSame('John Doe', $messages[0]['name']);
        $this->assertSame('john@example.com', $messages[0]['email']);
    }

    public function testInvalidSubmissionReturns422WithErrors(): void
    {
        $this->withCsrf();
        $_POST['name']    = '';       // required — missing
        $_POST['email']   = 'bad';    // invalid email
        $_POST['message'] = '';       // required — missing

        ob_start();
        try {
            (new ContactController())->submit();
        } catch (\Throwable $e) {
            // exit() caught
        }
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertNotNull($response);
        $this->assertFalse($response['success']);
        $this->assertArrayHasKey('errors', $response);
        $this->assertArrayHasKey('name',    $response['errors']);
        $this->assertArrayHasKey('message', $response['errors']);

        // Verify nothing was stored
        $model = new ContactModel();
        $this->assertCount(0, $model->findAll());
    }
}
