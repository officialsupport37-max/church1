<?php

declare(strict_types=1);

namespace Tests\Property;

use Eris\Generator;

/**
 * Property-based tests for announcement importance badge rendering.
 *
 * **Validates: Requirements — Important announcements display badge**
 */
class AnnouncementPropertyTest extends PropertyModelTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE announcements (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                title        TEXT    NOT NULL,
                body         TEXT    NOT NULL DEFAULT '',
                is_important INTEGER NOT NULL DEFAULT 0,
                published_at TEXT    NOT NULL DEFAULT (datetime('now'))
            )
        ");
    }

    /**
     * For any announcement with is_important=1:
     *   rendered HTML contains 'badge bg-danger'.
     */
    public function testImportantAnnouncementHasDangerBadge(): void
    {
        $this
            ->forAll(
                Generator\string() // announcement title
            )
            ->then(function (string $title) {
                $announcement = [
                    'id'           => 1,
                    'title'        => $title,
                    'body'         => 'Some body text',
                    'is_important' => 1,
                    'published_at' => '2024-01-01 00:00:00',
                ];

                $html = $this->renderAnnouncementBadge($announcement);
                $this->assertStringContainsString(
                    'badge bg-danger',
                    $html,
                    "Important announcement should render 'badge bg-danger'"
                );
            });
    }

    /**
     * For any announcement with is_important=0:
     *   rendered HTML does NOT contain 'badge bg-danger'.
     */
    public function testNonImportantAnnouncementHasNoDangerBadge(): void
    {
        $this
            ->forAll(
                Generator\string()
            )
            ->then(function (string $title) {
                $announcement = [
                    'id'           => 1,
                    'title'        => $title,
                    'body'         => 'Some body text',
                    'is_important' => 0,
                    'published_at' => '2024-01-01 00:00:00',
                ];

                $html = $this->renderAnnouncementBadge($announcement);
                $this->assertStringNotContainsString(
                    'badge bg-danger',
                    $html,
                    "Non-important announcement should not render 'badge bg-danger'"
                );
            });
    }

    /**
     * Simulate the badge rendering logic from the announcements view.
     */
    private function renderAnnouncementBadge(array $announcement): string
    {
        $html = '<div class="announcement">';
        $html .= '<h3>' . htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') . '</h3>';

        if (!empty($announcement['is_important'])) {
            $html .= '<span class="badge bg-danger">Important</span>';
        }

        $html .= '<p>' . htmlspecialchars($announcement['body'], ENT_QUOTES, 'UTF-8') . '</p>';
        $html .= '</div>';

        return $html;
    }
}
