<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\AnnouncementModel;
use App\Models\BlogModel;
use App\Models\ContactModel;
use App\Models\DonationModel;
use App\Models\EventModel;
use App\Models\GalleryModel;
use App\Models\SermonModel;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $contact = new ContactModel();

        $stats = [
            'sermons'       => (new SermonModel())->count(),
            'events'        => (new EventModel())->count(),
            'announcements' => (new AnnouncementModel())->count(),
            'blog'          => (new BlogModel())->countPublished(),
            'gallery'       => (new GalleryModel())->count(),
            'unread'        => $contact->countUnread(),
            'donations'     => (new DonationModel())->count(),
        ];

        $recentMessages = $contact->findAllPaginated(5, 0);
        $recentSermons  = (new SermonModel())->findRecent(5);
        $unreadCount    = $stats['unread'];

        $this->render(
            'admin/dashboard',
            compact('stats', 'recentMessages', 'recentSermons', 'unreadCount'),
            'admin'
        );
    }
}
