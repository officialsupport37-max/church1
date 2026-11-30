<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * SiteSettingsModel — manages the site_settings table.
 *
 * The table is expected to contain a single row with id = 1.
 */
class SiteSettingsModel extends Model
{
    protected string $table = 'site_settings';

    /**
     * Retrieve the site settings row (id = 1).
     *
     * @return array|null  Associative row array, or null if not found.
     */
    public function get(): ?array
    {
        $sql  = "SELECT * FROM {$this->table} WHERE id = 1 LIMIT 1";
        $stmt = $this->query($sql);
        $row  = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Persist site settings to the single row (id = 1).
     *
     * Attempts an UPDATE first; if no row exists (rowCount = 0), falls back
     * to an INSERT with id = 1 so the singleton row is created automatically.
     *
     * Column names are sanitized to prevent SQL injection via column name
     * manipulation before being interpolated into the query string.
     *
     * @param  array $data  Associative array of column => value pairs to save.
     * @return bool         True if the row was updated or inserted successfully.
     */
    public function save(array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        $setClauses = [];
        $params     = [];

        foreach ($data as $col => $value) {
            $safeCol               = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $col);
            $setClauses[]          = "{$safeCol} = :{$safeCol}";
            $params[":{$safeCol}"] = $value;
        }

        $setList = implode(', ', $setClauses);
        $sql     = "UPDATE {$this->table} SET {$setList} WHERE id = 1";

        $stmt = $this->query($sql, $params);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        // No existing row — INSERT with id = 1
        $data['id'] = 1;
        $columns      = [];
        $placeholders = [];
        $insertParams = [];

        foreach ($data as $col => $value) {
            $safeCol                    = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $col);
            $columns[]                  = $safeCol;
            $placeholders[]             = ":ins_{$safeCol}";
            $insertParams[":ins_{$safeCol}"] = $value;
        }

        $colList = implode(', ', $columns);
        $valList = implode(', ', $placeholders);
        $insertSql = "INSERT INTO {$this->table} ({$colList}) VALUES ({$valList})";

        $this->query($insertSql, $insertParams);

        return (int) $this->pdo->lastInsertId() > 0;
    }
}
