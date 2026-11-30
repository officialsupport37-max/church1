<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\BlogModel;

class BlogModelTest extends ModelTestCase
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

    private function insertArticle(string $title, string $slug, string $status, string $publishedAt = '2024-01-01 00:00:00'): void
    {
        $this->pdo->prepare(
            "INSERT INTO blog_articles (title, slug, content, status, published_at)
             VALUES (:title, :slug, '', :status, :published_at)"
        )->execute([
            ':title'        => $title,
            ':slug'         => $slug,
            ':status'       => $status,
            ':published_at' => $publishedAt,
        ]);
    }

    public function testFindPublishedExcludesDrafts(): void
    {
        $this->insertArticle('Published Post', 'published-post', 'published');
        $this->insertArticle('Draft Post',     'draft-post',     'draft');

        $model   = new BlogModel();
        $results = $model->findPublished();

        $this->assertCount(1, $results);
        $this->assertSame('Published Post', $results[0]['title']);
    }

    public function testFindBySlugReturnsCorrectArticle(): void
    {
        $this->insertArticle('My Article', 'my-article', 'published');
        $this->insertArticle('Other',      'other',      'published');

        $model  = new BlogModel();
        $result = $model->findBySlug('my-article');

        $this->assertNotNull($result);
        $this->assertSame('My Article', $result['title']);
    }
}
