<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\FileUploader;
use App\Models\AdminUserModel;
use App\Models\SiteSettingsModel;

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $settings    = (new SiteSettingsModel())->get() ?? [];
        $errors      = [];
        $success     = $_GET['saved'] ?? null;
        $unreadCount = 0;

        $this->render('admin/settings/index', compact('settings', 'errors', 'success', 'unreadCount'), 'admin');
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = [];

        if (empty(trim($_POST['church_name'] ?? ''))) {
            $errors['church_name'] = 'Church name is required.';
        }

        if (!empty($errors)) {
            $settings    = $_POST;
            $success     = null;
            $unreadCount = 0;
            $this->render('admin/settings/index', compact('settings', 'errors', 'success', 'unreadCount'), 'admin');
            return;
        }

        $data = [
            'church_name'      => trim($_POST['church_name'] ?? ''),
            'tagline'          => trim($_POST['tagline'] ?? ''),
            'contact_email'    => trim($_POST['contact_email'] ?? ''),
            'contact_phone'    => trim($_POST['contact_phone'] ?? ''),
            'address'          => trim($_POST['address'] ?? ''),
            'maps_embed'       => trim($_POST['maps_embed'] ?? ''),
            'facebook_url'     => trim($_POST['facebook_url'] ?? ''),
            'twitter_url'      => trim($_POST['twitter_url'] ?? ''),
            'instagram_url'    => trim($_POST['instagram_url'] ?? ''),
            'youtube_url'      => trim($_POST['youtube_url'] ?? ''),
            'history_text'     => trim($_POST['history_text'] ?? ''),
            'mission_text'     => trim($_POST['mission_text'] ?? ''),
            'vision_text'      => trim($_POST['vision_text'] ?? ''),
            'youtube_live_url'         => trim($_POST['youtube_live_url'] ?? ''),
            'youtube_live_description' => trim($_POST['youtube_live_description'] ?? ''),
            'youtube_live_start'       => trim($_POST['youtube_live_start'] ?? ''),
            'tiktok_live_url'          => trim($_POST['tiktok_live_url'] ?? ''),
            'tiktok_live_description'  => trim($_POST['tiktok_live_description'] ?? ''),
            'tiktok_live_start'        => trim($_POST['tiktok_live_start'] ?? ''),
            'google_meet_url'          => trim($_POST['google_meet_url'] ?? ''),
            'google_meet_passcode'     => trim($_POST['google_meet_passcode'] ?? ''),
        ];

        if (!empty($_FILES['logo']['name'])) {
            try {
                $data['logo_path'] = (new FileUploader())->upload($_FILES['logo'], 'logo');
            } catch (\RuntimeException $e) {
                $errors['logo'] = $e->getMessage();
                $settings       = array_merge((new SiteSettingsModel())->get() ?? [], $_POST);
                $success        = null;
                $unreadCount    = 0;
                $this->render('admin/settings/index', compact('settings', 'errors', 'success', 'unreadCount'), 'admin');
                return;
            }
        }

        (new SiteSettingsModel())->save($data);
        $this->redirect('/admin/settings?saved=1');
    }

    public function createUser(): void
    {
        $this->requireAuth();

        $user        = [];
        $errors      = [];
        $unreadCount = 0;

        $this->render('admin/settings/user_form', compact('user', 'errors', 'unreadCount'), 'admin');
    }

    public function storeUser(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $errors = [];

        if (empty(trim($_POST['username'] ?? ''))) {
            $errors['username'] = 'Username is required.';
        }
        if (empty(trim($_POST['email'] ?? ''))) {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (empty($_POST['password'] ?? '')) {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($_POST['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (!empty($errors)) {
            $user        = $_POST;
            $unreadCount = 0;
            $this->render('admin/settings/user_form', compact('user', 'errors', 'unreadCount'), 'admin');
            return;
        }

        (new AdminUserModel())->create([
            'username' => trim($_POST['username']),
            'email'    => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]),
        ]);

        $this->redirect('/admin/settings');
    }
}
