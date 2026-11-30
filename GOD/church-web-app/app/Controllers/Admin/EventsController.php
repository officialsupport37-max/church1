<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\SlugGenerator;
use App\Models\EventModel;

class EventsController extends Controller
{
    private EventModel $model;

    public function __construct()
    {
        $this->model = new EventModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 10;
        $offset  = ($page - 1) * $perPage;
        $total   = $this->model->count();
        $events  = $this->model->findAll($perPage, $offset);
        $pages   = (int) ceil($total / $perPage);
        $unreadCount = 0;

        $this->render('admin/events/index', compact('events', 'page', 'pages', 'total', 'unreadCount'), 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();

        $event       = [];
        $action      = '/admin/events';
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/events/form', compact('event', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = $this->validateEvent($_POST);

        if (!empty($errors)) {
            $event       = $_POST;
            $action      = '/admin/events';
            $method      = 'POST';
            $unreadCount = 0;
            $this->render('admin/events/form', compact('event', 'action', 'method', 'errors', 'unreadCount'), 'admin');
            return;
        }

        $slug = (new SlugGenerator())->generateUnique((string) ($_POST['title'] ?? ''), 'events');

        $this->model->create([
            'title'       => trim($_POST['title']),
            'event_date'  => trim($_POST['event_date']),
            'event_time'  => trim($_POST['event_time'] ?? ''),
            'location'    => trim($_POST['location'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'slug'        => $slug,
        ]);

        $this->redirect('/admin/events');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();

        $event = $this->model->find($id);
        if ($event === null) {
            $this->redirect('/admin/events');
        }

        $action      = "/admin/events/{$id}";
        $method      = 'POST';
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/events/form', compact('event', 'action', 'method', 'errors', 'unreadCount'), 'admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $event = $this->model->find($id);
        if ($event === null) {
            $this->redirect('/admin/events');
        }

        $errors = $this->validateEvent($_POST);

        if (!empty($errors)) {
            $eventData   = array_merge($event, $_POST);
            $action      = "/admin/events/{$id}";
            $method      = 'POST';
            $unreadCount = 0;
            $this->render('admin/events/form', ['event' => $eventData, 'action' => $action, 'method' => $method, 'errors' => $errors, 'unreadCount' => $unreadCount], 'admin');
            return;
        }

        $this->model->update($id, [
            'title'       => trim($_POST['title']),
            'event_date'  => trim($_POST['event_date']),
            'event_time'  => trim($_POST['event_time'] ?? ''),
            'location'    => trim($_POST['location'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ]);

        $this->redirect('/admin/events');
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $this->model->delete($id);
        $this->redirect('/admin/events');
    }

    private function validateEvent(array $post): array
    {
        $errors = [];

        if (empty(trim($post['title'] ?? ''))) {
            $errors['title'] = 'Title is required.';
        }
        if (empty(trim($post['event_date'] ?? ''))) {
            $errors['event_date'] = 'Event date is required.';
        }

        return $errors;
    }
}
