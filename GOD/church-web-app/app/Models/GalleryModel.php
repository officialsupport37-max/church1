<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * GalleryModel — Data-access layer for the `gallery_items` table.
 *
 * Provides targeted queries for images and videos stored in the gallery,
 * all using PDO prepared statements.
 */
class GalleryModel extends Model
{
    protected string $table = 'gallery_items';

    /**
     * Retrieve gallery images with optional pagination.
     *
     * @param  int   $limit   Maximum number of rows to return (0 = no limit).
     * @param  int   $offset  Number of rows to skip.
     * @return array          Array of image rows ordered by created_at DESC.
     */
    public function findImages(int $limit = 0, int $offset = 0): array
    {
        $sql    = "SELECT * FROM {$this->table}
                   WHERE type = :type
                   ORDER BY created_at DESC";
        $params = [':type' => 'image'];

        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':type', 'image');
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        }

        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Retrieve all gallery videos ordered by creation date.
     *
     * @return array  Array of video rows ordered by created_at DESC.
     */
    public function findVideos(): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE type = :type
                ORDER BY created_at DESC";

        return $this->query($sql, [':type' => 'video'])->fetchAll();
    }

    /**
     * Count the total number of images in the gallery.
     *
     * @return int  Total image count.
     */
    public function countImages(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE type = :type";

        $stmt = $this->query($sql, [':type' => 'image']);

        return (int) $stmt->fetchColumn();
    }
}
