<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;
use App\Models\SermonModel;
use App\Models\SiteSettingsModel;

class HomeController extends Controller
{
    public function index(): void
    {
        $events   = (new EventModel())->findUpcoming(3);
        $sermons  = (new SermonModel())->findRecent(3);
        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/home', compact('events', 'sermons', 'settings'));
    }
}
