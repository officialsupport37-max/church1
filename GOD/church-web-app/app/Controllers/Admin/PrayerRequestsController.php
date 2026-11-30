<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\PrayerRequestModel;

class PrayerRequestsController extends Controller
{
    private PrayerRequestModel $model;

    public function __construct()
    {
        $this->model = new PrayerRequestModel();
    }

    /**
     * Paginated list of all prayer requests.
     */
    public function index(): void
    {
        $this->requireAuth();

        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $perPage  = 15;
        $offset   = ($page - 1) * $perPage;
        $total    = $this->model->count();
        $requests = $this->model->findAllPaginated($perPage, $offset);
        $pages    = (int) ceil($total / $perPage);
        $unreadCount = $this->model->countUnread();

        $this->render(
            'admin/prayer-requests/index',
            compact('requests', 'page', 'pages', 'total', 'unreadCount'),
            'admin'
        );
    }

    /**
     * Show the detail view for a single prayer request.
     */
    public function show(int $id): void
    {
        $this->requireAuth();

        $prayerRequest = $this->model->find($id);
        if ($prayerRequest === null) {
            $this->redirect('/admin/prayer-requests');
        }

        $this->model->markRead($id);
        $unreadCount = $this->model->countUnread();

        $this->render(
            'admin/prayer-requests/show',
            compact('prayerRequest', 'unreadCount'),
            'admin'
        );
    }
}
