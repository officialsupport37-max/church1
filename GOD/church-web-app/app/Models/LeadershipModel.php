<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * LeadershipModel — manages the leadership_members table.
 */
class LeadershipModel extends Model
{
    protected string $table = 'leadership_members';

    /**
     * Retrieve all leadership members ordered by sort_order then name.
     *
     * @return array  Array of associative row arrays.
     */
    public function findAllOrdered(): array
    {
        $sql  = "SELECT * FROM {$this->table} ORDER BY sort_order ASC, name ASC";
        $stmt = $this->query($sql);

        return $stmt->fetchAll();
    }
}
