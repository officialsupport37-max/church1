<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SiteSettingsModel;
use App\Models\LeadershipModel;

class AboutController extends Controller
{
    public function index(): void
    {
        $settings = (new SiteSettingsModel())->get() ?? [];
        $leaders  = (new LeadershipModel())->findAllOrdered();

        $this->render('public/about', compact('settings', 'leaders'));
    }
}
