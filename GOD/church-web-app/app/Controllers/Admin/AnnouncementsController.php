<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\AnnouncementModel;

class AnnouncementsController extends Controller
{
    private AnnouncementModel $model;

    public function __construct()
    {
        $this->model = new AnnouncementModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page          = max(1, (int) ($_GET['page'] ?? 1));
        $perPage       = 10;
        $offset        = ($page - 1) * $perPage;
        $total         = $this->model->count();
        $announcements = $this->model->findPublished($perPage, $offset);
        $pages         = (int) ceil($total / $perPage);
        $unreadCount   = 0;

        $this->render('admin/announcements/index', compact('announcements', 'page', 'pages', 'total', 'unreadCount'), 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();

        $announcement = [];
        $action       = '/admin/announcements';
        $method       = 'POST';
        $errors       = [];
        $unreadCount  = 0;

        $this->render('admin/announcements/form', compact('announcement', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = $this->validateAnnouncement($_POST);

        if (!empty($errors)) {
            $announcement = $_POST;
            $action       = '/admin/announcements';
            $method       = 'POST';
            $unreadCount  = 0;
            $this->render('admin/announcements/form', compact('announcement', 'action', 'method', 'errors', 'unreadCount'), 'admin');
            return;
        }

        $this->model->create([
            'title'        => trim($_POST['title']),
            'body'         => trim($_POST['body']),
            'published_at' => trim($_POST['published_at']),
            'is_important' => isset($_POST['is_important']) ? 1 : 0,
        ]);

        $this->redirect('/admin/announcements');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();

        $announcement = $this->model->find($id);
        if ($announcement === null) {
            $this->redirect('/admin/announcements');
        }

        $action      = "/admin/announcements/{$id}";
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/announcements/form', compact('announcement', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $announcement = $this->model->find($id);
        if ($announcement === null) {
            $this->redirect('/admin/announcements');
        }

        $errors = $this->validateAnnouncement($_POST);

        if (!empty($errors)) {
            $announcementData = array_merge($announcement, $_POST);
            $action           = "/admin/announcements/{$id}";
            $method           = 'POST';
            $unreadCount      = 0;
            $this->render('admin/announcements/form', ['announcement' => $announcementData, 'action' => $action, 'method' => $method, 'errors' => $errors, 'unreadCount' => $unreadCount], 'admin');
            return;
        }

        $this->model->update($id, [
            'title'        => trim($_POST['title']),
            'body'         => trim($_POST['body']),
            'published_at' => trim($_POST['published_at']),
            'is_important' => isset($_POST['is_important']) ? 1 : 0,
        ]);

        $this->redirect('/admin/announcements');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $this->model->delete($id);
        $this->redirect('/admin/announcements');
    }

    private function validateAnnouncement(array $post): array
    {
        $errors = [];

        if (empty(trim($post['title'] ?? ''))) {
            $errors['title'] = 'Title is required.';
        }
        if (empty(trim($post['body'] ?? ''))) {
            $errors['body'] = 'Body is required.';
        }
        if (empty(trim($post['published_at'] ?? ''))) {
            $errors['published_at'] = 'Published date is required.';
        }

        return $errors;
    }
}
