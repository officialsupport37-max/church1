<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\SermonModel;

class SermonModelTest extends ModelTestCase
{
    protected function createSchema(): void
    {
        $this->pdo->exec("
            CREATE TABLE sermons (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                title       TEXT    NOT NULL,
                slug        TEXT    NOT NULL UNIQUE,
                preacher    TEXT    NOT NULL DEFAULT '',
                description TEXT    NOT NULL DEFAULT '',
                youtube_url TEXT,
                audio_url   TEXT,
                sermon_date TEXT    NOT NULL
            )
        ");
    }

    private function insertSermon(string $title, string $slug, string $preacher, string $date = '2024-01-01'): void
    {
        $this->pdo->prepare(
            "INSERT INTO sermons (title, slug, preacher, sermon_date)
             VALUES (:title, :slug, :preacher, :date)"
        )->execute([
            ':title'    => $title,
            ':slug'     => $slug,
            ':preacher' => $preacher,
            ':date'     => $date,
        ]);
    }

    public function testSearchReturnsSermonsMatchingTitle(): void
    {
        $this->insertSermon('Grace and Truth', 'grace-and-truth', 'Pastor John');
        $this->insertSermon('Faith Matters',   'faith-matters',   'Pastor Jane');

        $model   = new SermonModel();
        $results = $model->search('Grace');

        $this->assertCount(1, $results);
        $this->assertSame('Grace and Truth', $results[0]['title']);
    }

    public function testSearchReturnsSermonsMatchingPreacher(): void
    {
        $this->insertSermon('Sermon One', 'sermon-one', 'Pastor John');
        $this->insertSermon('Sermon Two', 'sermon-two', 'Elder Mary');

        $model   = new SermonModel();
        $results = $model->search('Elder Mary');

        $this->assertCount(1, $results);
        $this->assertSame('Elder Mary', $results[0]['preacher']);
    }

    public function testFindBySlugReturnsCorrectSermon(): void
    {
        $this->insertSermon('The Good Shepherd', 'the-good-shepherd', 'Pastor John');
        $this->insertSermon('Other Sermon',      'other-sermon',      'Pastor Jane');

        $model  = new SermonModel();
        $result = $model->findBySlug('the-good-shepherd');

        $this->assertNotNull($result);
        $this->assertSame('The Good Shepherd', $result['title']);
    }
}
