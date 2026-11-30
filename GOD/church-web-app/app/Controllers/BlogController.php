<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Paginator;
use App\Models\BlogModel;
use App\Models\SiteSettingsModel;

class BlogController extends Controller
{
    public function index(): void
    {
        $model   = new BlogModel();
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;

        $total     = $model->countPublished();
        $paginator = new Paginator($total, $perPage, $page);
        $articles  = $model->findPublished($perPage, $paginator->offset());
        $settings  = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/blog/index', compact('articles', 'paginator', 'settings'));
    }

    public function detail(string $slug): void
    {
        $article = (new BlogModel())->findBySlug($slug);

        if (!$article) {
            throw new \Exception('Not Found', 404);
        }

        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/blog/detail', compact('article', 'settings'));
    }
}
