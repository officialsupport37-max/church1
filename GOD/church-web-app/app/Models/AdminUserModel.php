<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * AdminUserModel — manages the admin_users table.
 */
class AdminUserModel extends Model
{
    protected string $table = 'admin_users';

    /**
     * Find a single admin user by username.
     *
     * @param  string     $username  The username to look up.
     * @return array|null            Associative row array, or null if not found.
     */
    public function findByUsername(string $username): ?array
    {
        $sql  = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
        $stmt = $this->query($sql, [':username' => $username]);
        $row  = $stmt->fetch();

        return $row !== false ? $row : null;
    }
}
