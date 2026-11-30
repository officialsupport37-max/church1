<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * DonationModel — manages the donations table.
 *
 * All CRUD operations are inherited from the base Model class.
 */
class DonationModel extends Model
{
    protected string $table = 'donations';
}
