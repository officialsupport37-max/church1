<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\FileUploader;
use App\Core\SlugGenerator;
use App\Models\SermonModel;

class SermonsController extends Controller
{
    private SermonModel $model;

    public function __construct()
    {
        $this->model = new SermonModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $offset  = ($page - 1) * $perPage;
        $total   = $this->model->count();
        $sermons = $this->model->findPaginated($perPage, $offset);
        $pages   = (int) ceil($total / $perPage);
        $unreadCount = 0;

        $this->render('admin/sermons/index', compact('sermons', 'page', 'pages', 'total', 'unreadCount'), 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();

        $sermon      = [];
        $action      = '/admin/sermons';
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/sermons/form', compact('sermon', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = $this->validateSermon($_POST);

        if (!empty($errors)) {
            $sermon      = $_POST;
            $action      = '/admin/sermons';
            $method      = 'POST';
            $unreadCount = 0;
            $this->render('admin/sermons/form', compact('sermon', 'action', 'method', 'errors', 'unreadCount'), 'admin');
            return;
        }

        $slug     = (new SlugGenerator())->generateUnique((string) ($_POST['title'] ?? ''), 'sermons');
        $audioUrl = null;

        if (!empty($_FILES['audio']['name'])) {
            try {
                $audioUrl = (new FileUploader())->upload($_FILES['audio'], 'sermon_audio');
            } catch (\RuntimeException $e) {
                $errors['audio'] = $e->getMessage();
                $sermon          = $_POST;
                $action          = '/admin/sermons';
                $method          = 'POST';
                $unreadCount     = 0;
                $this->render('admin/sermons/form', compact('sermon', 'action', 'method', 'errors', 'unreadCount'), 'admin');
                return;
            }
        }

        $this->model->create([
            'title'       => trim($_POST['title']),
            'preacher'    => trim($_POST['preacher']),
            'sermon_date' => trim($_POST['sermon_date']),
            'description' => trim($_POST['description'] ?? ''),
            'youtube_url' => trim($_POST['youtube_url'] ?? ''),
            'audio_path'  => $audioUrl,
            'slug'        => $slug,
        ]);

        $this->redirect('/admin/sermons');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();

        $sermon = $this->model->find($id);
        if ($sermon === null) {
            $this->redirect('/admin/sermons');
        }

        $action      = "/admin/sermons/{$id}";
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/sermons/form', compact('sermon', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $sermon = $this->model->find($id);
        if ($sermon === null) {
            $this->redirect('/admin/sermons');
        }

        $errors = $this->validateSermon($_POST);

        if (!empty($errors)) {
            $sermonData  = array_merge($sermon, $_POST);
            $action      = "/admin/sermons/{$id}";
            $method      = 'POST';
            $unreadCount = 0;
            $this->render('admin/sermons/form', ['sermon' => $sermonData, 'action' => $action, 'method' => $method, 'errors' => $errors, 'unreadCount' => $unreadCount], 'admin');
            return;
        }

        $data = [
            'title'       => trim($_POST['title']),
            'preacher'    => trim($_POST['preacher']),
            'sermon_date' => trim($_POST['sermon_date']),
            'description' => trim($_POST['description'] ?? ''),
            'youtube_url' => trim($_POST['youtube_url'] ?? ''),
        ];

        if (!empty($_FILES['audio']['name'])) {
            try {
                $data['audio_path'] = (new FileUploader())->upload($_FILES['audio'], 'sermon_audio');
                // Delete old audio file if it exists
                if (!empty($sermon['audio_path'])) {
                    $oldPath = UPLOAD_DIR . ltrim(str_replace('uploads/', '', $sermon['audio_path']), '/');
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            } catch (\RuntimeException $e) {
                $errors['audio'] = $e->getMessage();
                $sermonData      = array_merge($sermon, $_POST);
                $action          = "/admin/sermons/{$id}";
                $method          = 'POST';
                $unreadCount     = 0;
                $this->render('admin/sermons/form', ['sermon' => $sermonData, 'action' => $action, 'method' => $method, 'errors' => $errors, 'unreadCount' => $unreadCount], 'admin');
                return;
            }
        }

        $this->model->update($id, $data);
        $this->redirect('/admin/sermons');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $sermon = $this->model->find($id);
        if ($sermon !== null) {
            if (!empty($sermon['audio_path'])) {
                $path = UPLOAD_DIR . ltrim(str_replace('uploads/', '', $sermon['audio_path']), '/');
                if (is_file($path)) {
                    unlink($path);
                }
            }
            $this->model->delete($id);
        }

        $this->redirect('/admin/sermons');
    }

    private function validateSermon(array $post): array
    {
        $errors = [];

        if (empty(trim($post['title'] ?? ''))) {
            $errors['title'] = 'Title is required.';
        }
        if (empty(trim($post['preacher'] ?? ''))) {
            $errors['preacher'] = 'Preacher is required.';
        }
        if (empty(trim($post['sermon_date'] ?? ''))) {
            $errors['sermon_date'] = 'Sermon date is required.';
        }

        return $errors;
    }
}
