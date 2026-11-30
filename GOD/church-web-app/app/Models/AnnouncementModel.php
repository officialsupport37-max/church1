<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * AnnouncementModel — Handles database operations for the announcements table.
 */
class AnnouncementModel extends Model
{
    protected string $table = 'announcements';

    /**
     * Retrieve published announcements ordered by most recent first.
     *
     * @param  int   $limit   Maximum number of rows to return (0 = no limit).
     * @param  int   $offset  Number of rows to skip.
     * @return array          Array of announcement rows.
     */
    public function findPublished(int $limit = 0, int $offset = 0): array
    {
        $sql    = "SELECT * FROM {$this->table} ORDER BY published_at DESC";
        $params = [];

        if ($limit > 0) {
            $sql              .= ' LIMIT :limit OFFSET :offset';
            $params[':limit']  = $limit;
            $params[':offset'] = $offset;
        }

        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Search announcements by title or body content.
     *
     * @param  string $q  Search term.
     * @return array      Array of matching announcement rows.
     */
    public function search(string $q): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE title LIKE :q OR body LIKE :q
                ORDER BY published_at DESC";

        $wildcard = '%' . $q . '%';

        return $this->query($sql, [':q' => $wildcard])->fetchAll();
    }
}
