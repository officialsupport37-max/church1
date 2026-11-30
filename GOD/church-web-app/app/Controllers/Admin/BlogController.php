<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\SlugGenerator;
use App\Models\BlogModel;

class BlogController extends Controller
{
    private BlogModel $model;

    public function __construct()
    {
        $this->model = new BlogModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $offset  = ($page - 1) * $perPage;
        $total   = $this->model->count();
        $posts   = $this->model->findAll($perPage, $offset);
        $pages   = (int) ceil($total / $perPage);
        $unreadCount = 0;

        $this->render('admin/blog/index', compact('posts', 'page', 'pages', 'total', 'unreadCount'), 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();

        $post        = [];
        $action      = '/admin/blog';
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/blog/form', compact('post', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = $this->validatePost($_POST);

        if (!empty($errors)) {
            $post        = $_POST;
            $action      = '/admin/blog';
            $method      = 'POST';
            $unreadCount = 0;
            $this->render('admin/blog/form', compact('post', 'action', 'method', 'errors', 'unreadCount'), 'admin');
            return;
        }

        $slug   = (new SlugGenerator())->generateUnique((string) ($_POST['title'] ?? ''), 'blog_articles');
        $status = in_array($_POST['status'] ?? '', ['draft', 'published'], true) ? $_POST['status'] : 'draft';

        $this->model->create([
            'title'        => trim($_POST['title']),
            'content'      => trim($_POST['content']),
            'author'       => trim($_POST['author']),
            'slug'         => $slug,
            'status'       => $status,
            'published_at' => trim($_POST['published_at'] ?? ''),
        ]);

        $this->redirect('/admin/blog');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();

        $post = $this->model->find($id);
        if ($post === null) {
            $this->redirect('/admin/blog');
        }

        $action      = "/admin/blog/{$id}";
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/blog/form', compact('post', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $post = $this->model->find($id);
        if ($post === null) {
            $this->redirect('/admin/blog');
        }

        $errors = $this->validatePost($_POST);

        if (!empty($errors)) {
            $postData    = array_merge($post, $_POST);
            $action      = "/admin/blog/{$id}";
            $method      = 'POST';
            $unreadCount = 0;
            $this->render('admin/blog/form', ['post' => $postData, 'action' => $action, 'method' => $method, 'errors' => $errors, 'unreadCount' => $unreadCount], 'admin');
            return;
        }

        $status = in_array($_POST['status'] ?? '', ['draft', 'published'], true) ? $_POST['status'] : 'draft';

        $this->model->update($id, [
            'title'        => trim($_POST['title']),
            'content'      => trim($_POST['content']),
            'author'       => trim($_POST['author']),
            'status'       => $status,
            'published_at' => trim($_POST['published_at'] ?? ''),
        ]);

        $this->redirect('/admin/blog');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $this->model->delete($id);
        $this->redirect('/admin/blog');
    }

    private function validatePost(array $post): array
    {
        $errors = [];

        if (empty(trim($post['title'] ?? ''))) {
            $errors['title'] = 'Title is required.';
        }
        if (empty(trim($post['content'] ?? ''))) {
            $errors['content'] = 'Content is required.';
        }
        if (empty(trim($post['author'] ?? ''))) {
            $errors['author'] = 'Author is required.';
        }

        return $errors;
    }
}
