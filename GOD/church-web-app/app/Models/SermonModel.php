<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * SermonModel — Data-access layer for the `sermons` table.
 */
class SermonModel extends Model
{
    protected string $table = 'sermons';

    /**
     * Full-text search across title and preacher columns.
     *
     * @param  string $q  Search term (will be wrapped in % wildcards).
     * @return array      Matching rows ordered by sermon_date DESC.
     */
    public function search(string $q): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE title LIKE :q OR preacher LIKE :q
                ORDER BY sermon_date DESC";

        return $this->query($sql, [':q' => '%' . $q . '%'])->fetchAll();
    }

    /**
     * Find a single sermon by its URL slug.
     *
     * @param  string     $slug  The sermon slug.
     * @return array|null        Associative row array, or null if not found.
     */
    public function findBySlug(string $slug): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE slug = :slug
                LIMIT 1";

        $row = $this->query($sql, [':slug' => $slug])->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Retrieve the most recent sermons.
     *
     * @param  int   $limit  Maximum number of rows to return (default 3).
     * @return array         Array of sermon rows ordered by sermon_date DESC.
     */
    public function findRecent(int $limit = 3): array
    {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY sermon_date DESC
                LIMIT :limit";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Retrieve a paginated list of sermons with optional filters.
     *
     * @param  int    $limit    Number of rows per page.
     * @param  int    $offset   Number of rows to skip.
     * @param  string $search   Optional keyword to filter by title or preacher.
     * @param  string $preacher Optional exact preacher name filter.
     * @return array            Array of matching sermon rows.
     */
    public function findPaginated(int $limit, int $offset, string $search = '', string $preacher = ''): array
    {
        $conditions = [];
        $params     = [];

        if ($search !== '') {
            $conditions[] = '(title LIKE :search OR preacher LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        if ($preacher !== '') {
            $conditions[] = 'preacher = :preacher';
            $params[':preacher'] = $preacher;
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $sql = "SELECT * FROM {$this->table}
                {$where}
                ORDER BY sermon_date DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
