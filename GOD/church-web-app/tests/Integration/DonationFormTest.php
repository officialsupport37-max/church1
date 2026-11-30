<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Controllers\GivingController;
use App\Models\DonationModel;

/**
 * Integration tests for the donation form flow.
 */
class DonationFormTest extends IntegrationTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE donations (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                name         TEXT    NOT NULL,
                email        TEXT    NOT NULL,
                amount       REAL    NOT NULL,
                donated_at   TEXT    NOT NULL DEFAULT (datetime('now'))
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

    public function testValidDonationStoresRecord(): void
    {
        $this->withCsrf();
        $_POST['name']   = 'Jane Smith';
        $_POST['email']  = 'jane@example.com';
        $_POST['amount'] = '50.00';

        ob_start();
        try {
            (new GivingController())->submit();
        } catch (\Throwable $e) {
            // exit() caught
        }
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertNotNull($response);
        $this->assertTrue($response['success']);

        $model     = new DonationModel();
        $donations = $model->findAll();
        $this->assertCount(1, $donations);
        $this->assertSame('Jane Smith', $donations[0]['name']);
        $this->assertSame(50.0, (float) $donations[0]['amount']);
    }

    public function testInvalidAmountReturns422(): void
    {
        $this->withCsrf();
        $_POST['name']   = 'Jane Smith';
        $_POST['email']  = 'jane@example.com';
        $_POST['amount'] = '-10'; // invalid: negative

        ob_start();
        try {
            (new GivingController())->submit();
        } catch (\Throwable $e) {
            // exit() caught
        }
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertNotNull($response);
        $this->assertFalse($response['success']);
        $this->assertArrayHasKey('errors', $response);
        $this->assertArrayHasKey('amount', $response['errors']);

        // Nothing stored
        $model = new DonationModel();
        $this->assertCount(0, $model->findAll());
    }

    public function testZeroAmountReturns422(): void
    {
        $this->withCsrf();
        $_POST['name']   = 'Jane Smith';
        $_POST['email']  = 'jane@example.com';
        $_POST['amount'] = '0';

        ob_start();
        try {
            (new GivingController())->submit();
        } catch (\Throwable $e) {
            // exit() caught
        }
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertFalse($response['success']);
        $this->assertArrayHasKey('amount', $response['errors']);
    }
}
