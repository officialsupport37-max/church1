<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\FileUploader;
use App\Models\GalleryModel;

class GalleryController extends Controller
{
    private GalleryModel $model;

    public function __construct()
    {
        $this->model = new GalleryModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 12;
        $offset  = ($page - 1) * $perPage;
        $total   = $this->model->count();
        $items   = $this->model->findAll($perPage, $offset);
        $pages   = (int) ceil($total / $perPage);
        $unreadCount = 0;

        $this->render('admin/gallery/index', compact('items', 'page', 'pages', 'total', 'unreadCount'), 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();

        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/gallery/form', compact('errors', 'unreadCount'), 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = [];

        // Image upload path
        if (!empty($_FILES['image']['name'])) {
            try {
                $path = (new FileUploader())->upload($_FILES['image'], 'gallery_image');
                $this->model->create([
                    'type'       => 'image',
                    'file_path'  => $path,
                    'caption'    => trim($_POST['caption'] ?? ''),
                ]);
            } catch (\RuntimeException $e) {
                $errors['image'] = $e->getMessage();
                $unreadCount     = 0;
                $this->render('admin/gallery/form', compact('errors', 'unreadCount'), 'admin');
                return;
            }
        } elseif (!empty(trim($_POST['embed_url'] ?? ''))) {
            // Video embed path
            $this->model->create([
                'type'      => 'video',
                'embed_url' => trim($_POST['embed_url']),
                'caption'   => trim($_POST['caption'] ?? ''),
            ]);
        } else {
            $errors['general'] = 'Please upload an image or provide a video embed URL.';
            $unreadCount       = 0;
            $this->render('admin/gallery/form', compact('errors', 'unreadCount'), 'admin');
            return;
        }

        $this->redirect('/admin/gallery');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $item = $this->model->find($id);
        if ($item !== null) {
            if ($item['type'] === 'image' && !empty($item['file_path'])) {
                $path = UPLOAD_DIR . ltrim(str_replace('uploads/', '', $item['file_path']), '/');
                if (is_file($path)) {
                    unlink($path);
                }
            }
            $this->model->delete($id);
        }

        $this->redirect('/admin/gallery');
    }
}
