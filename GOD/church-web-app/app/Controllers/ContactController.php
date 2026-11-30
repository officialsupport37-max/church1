<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\ContactModel;
use App\Models\SiteSettingsModel;

class ContactController extends Controller
{
    public function index(): void
    {
        $settings = (new SiteSettingsModel())->get() ?? [];
        $sent     = isset($_GET['sent']);
        $errors   = [];
        $old      = [];
        $this->render('public/contact', compact('settings', 'sent', 'errors', 'old'));
    }

    public function submit(): void
    {
        $this->validateCsrf();

        $v       = new Validator();
        $name    = $v->sanitizeString($_POST['name']    ?? '');
        $email   = $v->sanitizeEmail($_POST['email']    ?? '');
        $phone   = $v->sanitizeString($_POST['phone']   ?? '');
        $message = $v->sanitizeString($_POST['message'] ?? '');

        $v->required('name', $name)
          ->required('email', $email)
          ->required('message', $message)
          ->email('email', $email);

        if (!$v->passes()) {
            $settings = (new SiteSettingsModel())->get() ?? [];
            $sent     = false;
            $errors   = $v->errors();
            $old      = $_POST;
            $this->render('public/contact', compact('settings', 'sent', 'errors', 'old'));
            return;
        }

        $fullMessage = $message;
        if (!empty($phone)) {
            $fullMessage = "Phone: {$phone}\n\n{$message}";
        }

        (new ContactModel())->create([
            'name'    => $name,
            'email'   => $email,
            'message' => $fullMessage,
        ]);

        $this->redirect('/contact?sent=1');
    }

    public function apiSubmit(): void
    {
        $this->submit();
    }
}
