<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\DonationModel;
use App\Models\SiteSettingsModel;

class GivingController extends Controller
{
    public function index(): void
    {
        $settings = (new SiteSettingsModel())->get() ?? [];
        $sent     = isset($_GET['sent']);
        $errors   = [];
        $old      = [];
        $this->render('public/giving', compact('settings', 'sent', 'errors', 'old'));
    }

    public function submit(): void
    {
        $this->validateCsrf();

        $v      = new Validator();
        $name   = $v->sanitizeString($_POST['name']   ?? '');
        $email  = $v->sanitizeEmail($_POST['email']   ?? '');
        $amount = $_POST['amount'] ?? '';

        $v->required('name', $name)
          ->required('email', $email)
          ->required('amount', $amount)
          ->email('email', $email)
          ->positiveNumber('amount', $amount);

        if (!$v->passes()) {
            $settings = (new SiteSettingsModel())->get() ?? [];
            $sent     = false;
            $errors   = $v->errors();
            $old      = $_POST;
            $this->render('public/giving', compact('settings', 'sent', 'errors', 'old'));
            return;
        }

        (new DonationModel())->create([
            'name'   => $name,
            'email'  => $email,
            'amount' => (float) $amount,
        ]);

        $this->redirect('/giving?sent=1');
    }

    public function apiSubmit(): void
    {
        $this->submit();
    }
}
