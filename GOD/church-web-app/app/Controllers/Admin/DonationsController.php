<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\DonationModel;

class DonationsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $model   = new DonationModel();
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 20;
        $offset  = ($page - 1) * $perPage;
        $total   = $model->count();
        $pages   = (int) ceil($total / $perPage);

        // Get paginated donations ordered by submitted_at DESC
        $stmt = \App\Core\Database::getInstance()->prepare(
            "SELECT * FROM donations ORDER BY submitted_at DESC LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit',  $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  \PDO::PARAM_INT);
        $stmt->execute();
        $donations = $stmt->fetchAll();

        // Calculate total amount
        $totalAmount = \App\Core\Database::getInstance()
            ->query("SELECT COALESCE(SUM(amount), 0) FROM donations")
            ->fetchColumn();

        $unreadCount = 0;

        $this->render(
            'admin/donations/index',
            compact('donations', 'page', 'pages', 'total', 'totalAmount', 'unreadCount'),
            'admin'
        );
    }
}
