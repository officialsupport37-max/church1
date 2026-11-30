<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Paginator;
use App\Models\SermonModel;
use App\Models\SiteSettingsModel;

class SermonsController extends Controller
{
    public function index(): void
    {
        $model    = new SermonModel();
        $search   = trim($_GET['q'] ?? '');
        $preacher = trim($_GET['preacher'] ?? '');
        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $perPage  = 10;

        $total     = $model->count();
        $paginator = new Paginator($total, $perPage, $page);
        $sermons   = $model->findPaginated($perPage, $paginator->offset(), $search, $preacher);
        $settings  = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/sermons/index', compact('sermons', 'search', 'preacher', 'page', 'paginator', 'settings'));
    }

    public function detail(string $slug): void
    {
        $sermon = (new SermonModel())->findBySlug($slug);

        if (!$sermon) {
            throw new \Exception('Not Found', 404);
        }

        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/sermons/detail', compact('sermon', 'settings'));
    }

    public function apiIndex(): void
    {
        $model   = new SermonModel();
        $search  = trim($_GET['q'] ?? '');
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $sermons = $model->findPaginated($perPage, ($page - 1) * $perPage, $search);

        $this->json(['sermons' => $sermons, 'page' => $page]);
    }
}
