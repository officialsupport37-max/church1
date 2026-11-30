<?php
declare(strict_types=1);

/**
 * Admin login form view.
 *
 * @var string      $csrfField  CSRF hidden input HTML
 * @var string|null $error      Error message to display (null = none)
 * @var bool        $locked     Whether the account is currently rate-limited/locked
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="container-sm" style="max-width: 420px; width: 100%;">
    <div class="card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5">

            <!-- LOGO / BRAND -->
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;" aria-hidden="true"></i>
                <h1 class="h4 fw-bold mt-2 mb-0">Admin Login</h1>
                <p class="text-muted small">Church Management Panel</p>
            </div>

            <!-- LOCKOUT MESSAGE -->
            <?php if ($locked): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-lock-fill flex-shrink-0" aria-hidden="true"></i>
                    <div>
                        Too many failed login attempts. Your account has been temporarily locked.
                        Please try again in <?= \App\Core\RateLimiter::LOCKOUT_MINUTES ?> minutes.
                    </div>
                </div>
            <?php endif; ?>

            <!-- ERROR MESSAGE -->
            <?php if ($error !== null && !$locked): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
                    <div><?= $e($error) ?></div>
                </div>
            <?php endif; ?>

            <!-- LOGIN FORM -->
            <?php if (!$locked): ?>
                <form method="POST" action="/admin/login" novalidate aria-label="Admin login form">
                    <?= $csrfField ?>

                    <div class="mb-3">
                        <label for="login-username" class="form-label fw-semibold">
                            Username
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person" aria-hidden="true"></i>
                            </span>
                            <input
                                type="text"
                                id="login-username"
                                name="username"
                                class="form-control"
                                required
                                maxlength="100"
                                autocomplete="username"
                                autofocus
                                aria-required="true"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="login-password" class="form-label fw-semibold">
                            Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-key" aria-hidden="true"></i>
                            </span>
                            <input
                                type="password"
                                id="login-password"
                                name="password"
                                class="form-control"
                                required
                                autocomplete="current-password"
                                aria-required="true"
                            >
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>
                            Sign In
                        </button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>

    <p class="text-center text-muted small mt-3">
        <a href="/" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to website
        </a>
    </p>
</div>
