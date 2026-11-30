<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\SiteSettingsModel;

class EventsController extends Controller
{
    public function index(): void
    {
        $model    = new EventModel();
        $upcoming = $model->findUpcoming();
        $past     = $model->findPast();
        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/events/index', compact('upcoming', 'past', 'settings'));
    }

    public function detail(string $slug): void
    {
        $event = (new EventModel())->findBySlug($slug);

        if (!$event) {
            throw new \Exception('Not Found', 404);
        }

        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/events/detail', compact('event', 'settings'));
    }
}
