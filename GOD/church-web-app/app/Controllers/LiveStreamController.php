<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SiteSettingsModel;

class LiveStreamController extends Controller
{
    /**
     * Show the public live stream page.
     */
    public function index(): void
    {
        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/livestream', compact('settings'), 'public');
    }
}
