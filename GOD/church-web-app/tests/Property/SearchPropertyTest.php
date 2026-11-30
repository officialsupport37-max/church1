<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Models\SermonModel;
use Eris\Generator;

/**
 * Property-based tests for SermonModel::search().
 *
 * **Validates: Requirements — Search result relevance**
 */
class SearchPropertyTest extends PropertyModelTestCase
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
                sermon_date TEXT    NOT NULL DEFAULT '2024-01-01'
            )
        ");
    }

    /**
     * For any query q of length >= 2:
     *   every returned sermon contains q in title or preacher (case-insensitive).
     */
    public function testEveryResultContainsQueryInTitleOrPreacher(): void
    {
        $this
            ->forAll(
                // Generate short alphabetic strings of length 2-6 as search terms
                Generator\map(
                    function (int $len) {
                        $chars = 'abcdefghijklmnopqrstuvwxyz';
                        $s     = '';
                        for ($i = 0; $i < $len; $i++) {
                            $s .= $chars[rand(0, 25)];
                        }
                        return $s;
                    },
                    Generator\choose(2, 6)
                )
            )
            ->then(function (string $q) {
                $this->pdo->exec('DELETE FROM sermons');

                // Insert a matching sermon (title contains $q)
                $slug = 'sermon-' . uniqid();
                $this->pdo->prepare(
                    "INSERT INTO sermons (title, slug, preacher, sermon_date)
                     VALUES (:t, :s, 'Preacher', '2024-01-01')"
                )->execute([':t' => "Sermon about {$q} today", ':s' => $slug]);

                // Insert a non-matching sermon
                $slug2 = 'other-' . uniqid();
                $this->pdo->prepare(
                    "INSERT INTO sermons (title, slug, preacher, sermon_date)
                     VALUES ('Completely Unrelated ZZZZZZ', :s, 'Nobody', '2024-01-01')"
                )->execute([':s' => $slug2]);

                $model   = new SermonModel();
                $results = $model->search($q);

                foreach ($results as $sermon) {
                    $inTitle    = stripos($sermon['title'],    $q) !== false;
                    $inPreacher = stripos($sermon['preacher'], $q) !== false;
                    $this->assertTrue(
                        $inTitle || $inPreacher,
                        "Sermon '{$sermon['title']}' does not contain query '{$q}'"
                    );
                }
            });
    }
}
