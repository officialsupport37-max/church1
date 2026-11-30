<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SermonModel;
use App\Models\EventModel;
use App\Models\BlogModel;
use App\Models\AnnouncementModel;
use App\Models\SiteSettingsModel;

class SearchController extends Controller
{
    public function index(): void
    {
        $q       = trim($_GET['q'] ?? '');
        $results = [];
        $error   = '';

        if (mb_strlen($q) < 2) {
            $error = mb_strlen($q) > 0 ? 'Please enter at least 2 characters.' : '';
        } else {
            $results = $this->doSearch($q);
        }

        $settings = (new SiteSettingsModel())->get() ?? [];

        $this->render('public/search', compact('q', 'results', 'error', 'settings'));
    }

    public function apiSearch(): void
    {
        $q = trim($_GET['q'] ?? '');

        if (mb_strlen($q) < 2) {
            $this->json(['error' => 'Query too short'], 422);
        }

        $this->json($this->doSearch($q));
    }

    private function doSearch(string $q): array
    {
        return [
            'sermons'       => (new SermonModel())->search($q),
            'events'        => (new EventModel())->search($q),
            'blog'          => (new BlogModel())->search($q),
            'announcements' => (new AnnouncementModel())->search($q),
        ];
    }
}
