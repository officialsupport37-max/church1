<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * BlogModel — Data-access layer for the `blog_articles` table.
 *
 * All queries target only rows with status = 'published', ensuring that
 * draft articles are never exposed through the public-facing methods.
 */
class BlogModel extends Model
{
    protected string $table = 'blog_articles';

    /**
     * Retrieve published articles ordered by publication date, newest first.
     *
     * @param  int   $limit   Maximum number of rows to return (0 = no limit).
     * @param  int   $offset  Number of rows to skip (used for pagination).
     * @return array          Array of published article rows.
     */
    public function findPublished(int $limit = 0, int $offset = 0): array
    {
        $sql    = "SELECT * FROM {$this->table}
                   WHERE status = 'published'
                   ORDER BY published_at DESC";
        $params = [];

        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        }

        return $this->query($sql)->fetchAll();
    }

    /**
     * Find a single published article by its URL slug.
     *
     * @param  string     $slug  The article slug.
     * @return array|null        Associative row array, or null if not found.
     */
    public function findBySlug(string $slug): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE slug = :slug
                  AND status = 'published'
                LIMIT 1";

        $row = $this->query($sql, [':slug' => $slug])->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Full-text search across title and content columns (published only).
     *
     * @param  string $q  Search term (will be wrapped in % wildcards).
     * @return array      Matching published articles ordered by published_at DESC.
     */
    public function search(string $q): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE status = 'published'
                  AND (title LIKE :q OR content LIKE :q)
                ORDER BY published_at DESC";

        return $this->query($sql, [':q' => '%' . $q . '%'])->fetchAll();
    }

    /**
     * Count the total number of published articles.
     *
     * @return int  Number of published articles.
     */
    public function countPublished(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE status = 'published'";

        return (int) $this->query($sql)->fetchColumn();
    }
}
