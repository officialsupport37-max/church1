<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\AnnouncementModel;
use App\Models\SiteSettingsModel;

class AnnouncementsController extends Controller
{
    public function index(): void
    {
        $announcements = (new AnnouncementModel())->findPublished();
        $settings      = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/announcements', compact('announcements', 'settings'));
    }
}
