<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Paginator;
use App\Models\GalleryModel;
use App\Models\SiteSettingsModel;

class GalleryController extends Controller
{
    public function index(): void
    {
        $model   = new GalleryModel();
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 20;

        $total     = $model->countImages();
        $paginator = new Paginator($total, $perPage, $page);
        $images    = $model->findImages($perPage, $paginator->offset());
        $videos    = $model->findVideos();
        $settings  = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/gallery', compact('images', 'videos', 'paginator', 'settings'));
    }
}
