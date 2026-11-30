<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * EventModel — Data-access layer for the `events` table.
 */
class EventModel extends Model
{
    protected string $table = 'events';

    /**
     * Retrieve upcoming events (event_date >= today), ordered soonest first.
     *
     * @param  int   $limit  Maximum number of rows to return (0 = no limit).
     * @return array         Array of event rows ordered by event_date ASC.
     */
    public function findUpcoming(int $limit = 0): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE event_date >= date('now')
                ORDER BY event_date ASC";

        if ($limit > 0) {
            $sql .= ' LIMIT :limit';

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        }

        return $this->query($sql)->fetchAll();
    }

    /**
     * Retrieve past events (event_date < today), ordered most recent first.
     *
     * @return array  Array of event rows ordered by event_date DESC.
     */
    public function findPast(): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE event_date < date('now')
                ORDER BY event_date DESC";

        return $this->query($sql)->fetchAll();
    }

    /**
     * Full-text search across title and description columns.
     *
     * @param  string $q  Search term (will be wrapped in % wildcards).
     * @return array      Matching rows ordered by event_date DESC.
     */
    public function search(string $q): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE title LIKE :q OR description LIKE :q
                ORDER BY event_date DESC";

        return $this->query($sql, [':q' => '%' . $q . '%'])->fetchAll();
    }

    /**
     * Find a single event by its URL slug.
     *
     * @param  string     $slug  The event slug.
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
}
