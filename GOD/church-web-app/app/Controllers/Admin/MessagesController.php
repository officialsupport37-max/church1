<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ContactModel;

class MessagesController extends Controller
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $perPage  = 15;
        $offset   = ($page - 1) * $perPage;
        $total    = $this->model->count();
        $messages = $this->model->findAllPaginated($perPage, $offset);
        $pages    = (int) ceil($total / $perPage);
        $unreadCount = $this->model->countUnread();

        $this->render('admin/messages/index', compact('messages', 'page', 'pages', 'total', 'unreadCount'), 'admin');
    }

    public function show(int $id): void
    {
        $this->requireAuth();

        $message = $this->model->find($id);
        if ($message === null) {
            $this->redirect('/admin/messages');
        }

        $this->model->markRead($id);
        $unreadCount = $this->model->countUnread();

        $this->render('admin/messages/show', compact('message', 'unreadCount'), 'admin');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $this->model->delete($id);
        $this->redirect('/admin/messages');
    }
}
