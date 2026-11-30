<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Models\AdminUserModel;

/**
 * Admin AuthController — handles admin login and logout.
 */
class AuthController extends Controller
{
    public function loginForm(): void
    {
        // If already logged in, redirect to admin dashboard
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect('/admin');
        }

        $this->render('admin/auth/login', [
            'csrfField' => $this->csrfField(),
            'error'     => null,
            'locked'    => false,
        ], 'admin_login');
    }

    public function login(): void
    {
        try {
            $this->validateCsrf();
        } catch (\Exception $e) {
            $this->render('admin/auth/login', [
                'csrfField' => $this->csrfField(),
                'error'     => 'Invalid security token. Please try again.',
                'locked'    => false,
            ], 'admin_login');
            return;
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $rateLimiter = new RateLimiter();
        $key         = 'login:' . $username;

        // Check if already locked before doing anything
        if ($rateLimiter->isLocked($key)) {
            $this->render('admin/auth/login', [
                'csrfField' => $this->csrfField(),
                'error'     => null,
                'locked'    => true,
            ], 'admin_login');
            return;
        }

        // Verify credentials
        $model = new AdminUserModel();
        $user  = $model->findByUsername($username);

        if ($user !== null && password_verify($password, (string) $user['password'])) {
            // Successful login — reset limiter, regenerate session, redirect
            $rateLimiter->reset($key);
            session_regenerate_id(true);
            $_SESSION['admin_id']       = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $this->redirect('/admin');
            return;
        }

        // Failed login — record the attempt, then check if now locked
        $rateLimiter->attempt($key);
        $locked = $rateLimiter->isLocked($key);

        $this->render('admin/auth/login', [
            'csrfField' => $this->csrfField(),
            'error'     => $locked ? null : 'Invalid username or password.',
            'locked'    => $locked,
        ], 'admin_login');
    }

    public function logout(): void
    {
        try {
            $this->validateCsrf();
        } catch (\Exception $e) {
            $this->redirect('/admin/login');
            return;
        }

        Session::destroy();
        $this->redirect('/admin/login');
    }
}
