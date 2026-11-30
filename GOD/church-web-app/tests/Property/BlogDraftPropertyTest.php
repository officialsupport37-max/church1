<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Models\BlogModel;
use Eris\Generator;

/**
 * Property-based tests for BlogModel draft exclusion.
 *
 * **Validates: Requirements — Draft articles are never published**
 */
class BlogDraftPropertyTest extends PropertyModelTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE blog_articles (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                title        TEXT    NOT NULL,
                slug         TEXT    NOT NULL UNIQUE,
                content      TEXT    NOT NULL DEFAULT '',
                status       TEXT    NOT NULL DEFAULT 'draft',
                published_at TEXT
            )
        ");
    }

    /**
     * For any blog article with status='draft':
     *   it does not appear in findPublished() results.
     */
    public function testDraftArticlesNeverAppearInFindPublished(): void
    {
        $this
            ->forAll(
                Generator\choose(1, 10) // number of draft articles to insert
            )
            ->then(function (int $count) {
                $this->pdo->exec('DELETE FROM blog_articles');

                for ($i = 0; $i < $count; $i++) {
                    $slug = 'draft-' . $i . '-' . uniqid();
                    $this->pdo->prepare(
                        "INSERT INTO blog_articles (title, slug, status, published_at)
                         VALUES (:t, :s, 'draft', NULL)"
                    )->execute([':t' => "Draft Article {$i}", ':s' => $slug]);
                }

                $model   = new BlogModel();
                $results = $model->findPublished();

                $this->assertEmpty(
                    $results,
                    "findPublished() should return no results when all articles are drafts"
                );
            });
    }

    /**
     * Draft articles are excluded even when mixed with published ones.
     */
    public function testDraftArticlesExcludedFromMixedResults(): void
    {
        $this
            ->forAll(
                Generator\choose(1, 5),
                Generator\choose(1, 5)
            )
            ->then(function (int $draftCount, int $publishedCount) {
                $this->pdo->exec('DELETE FROM blog_articles');

                for ($i = 0; $i < $draftCount; $i++) {
                    $slug = 'draft-' . $i . '-' . uniqid();
                    $this->pdo->prepare(
                        "INSERT INTO blog_articles (title, slug, status) VALUES (:t, :s, 'draft')"
                    )->execute([':t' => "Draft {$i}", ':s' => $slug]);
                }

                for ($i = 0; $i < $publishedCount; $i++) {
                    $slug = 'pub-' . $i . '-' . uniqid();
                    $this->pdo->prepare(
                        "INSERT INTO blog_articles (title, slug, status, published_at)
                         VALUES (:t, :s, 'published', '2024-01-01 00:00:00')"
                    )->execute([':t' => "Published {$i}", ':s' => $slug]);
                }

                $model   = new BlogModel();
                $results = $model->findPublished();

                $this->assertCount($publishedCount, $results);

                foreach ($results as $article) {
                    $this->assertSame('published', $article['status']);
                }
            });
    }
}
