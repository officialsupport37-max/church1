<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * PrayerRequestModel — manages the prayer_requests table.
 */
class PrayerRequestModel extends Model
{
    protected string $table = 'prayer_requests';

    /**
     * Count the number of unread prayer requests.
     *
     * @return int  Number of rows where is_read = 0.
     */
    public function countUnread(): int
    {
        $sql  = "SELECT COUNT(*) FROM {$this->table} WHERE is_read = 0";
        $stmt = $this->query($sql);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Mark a single prayer request as read.
     *
     * @param int $id  Primary key of the request to mark.
     */
    public function markRead(int $id): void
    {
        $sql = "UPDATE {$this->table} SET is_read = 1 WHERE id = :id";
        $this->query($sql, [':id' => $id]);
    }

    /**
     * Retrieve a page of prayer requests ordered by submission date descending.
     *
     * @param int $limit   Maximum number of rows to return.
     * @param int $offset  Number of rows to skip.
     * @return array       Array of associative row arrays.
     */
    public function findAllPaginated(int $limit, int $offset): array
    {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY submitted_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->query($sql, [
            ':limit'  => $limit,
            ':offset' => $offset,
        ]);

        return $stmt->fetchAll();
    }
}
