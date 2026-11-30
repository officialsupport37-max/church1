<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\PrayerRequestModel;
use App\Models\SiteSettingsModel;

class PrayerRequestController extends Controller
{
    private PrayerRequestModel $model;

    public function __construct()
    {
        $this->model = new PrayerRequestModel();
    }

    /**
     * Show the public prayer request form.
     */
    public function index(): void
    {
        $settings = (new SiteSettingsModel())->get() ?? [];
        $sent     = isset($_GET['sent']);
        $errors   = [];
        $old      = [];

        $this->render('public/prayer-request', compact('settings', 'sent', 'errors', 'old'), 'public');
    }

    /**
     * Handle the prayer request form submission.
     */
    public function submit(): void
    {
        $this->validateCsrf();

        $name      = trim($_POST['name']      ?? '');
        $email     = trim($_POST['email']     ?? '');
        $phone     = trim($_POST['phone']     ?? '');
        $request   = trim($_POST['request']   ?? '');
        $isPrivate = isset($_POST['is_private']) ? 1 : 0;

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Your name is required.';
        }
        if ($request === '') {
            $errors['request'] = 'Please enter your prayer request.';
        }

        if (!empty($errors)) {
            $settings = (new SiteSettingsModel())->get() ?? [];
            $sent     = false;
            $old      = $_POST;
            $this->render('public/prayer-request', compact('settings', 'sent', 'errors', 'old'), 'public');
            return;
        }

        $this->model->create([
            'name'       => $name,
            'email'      => $email !== '' ? $email : null,
            'phone'      => $phone !== '' ? $phone : null,
            'request'    => $request,
            'is_private' => $isPrivate,
        ]);

        $this->redirect('/prayer-request?sent=1');
    }
}
