<?php
declare(strict_types=1);

/**
 * Admin Settings — Add Admin User form.
 *
 * @var array $user    Submitted user data (empty array on first load)
 * @var array $errors  Validation errors keyed by field name
 */

$e   = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$val = static fn(string $key): string => htmlspecialchars((string) ($user[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Add Admin User</h1>
    <a href="/admin/settings" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Settings
    </a>
</div>

<div class="card border-0 shadow-sm" style="max-width:540px;">
    <div class="card-body p-4">
        <form method="POST" action="/admin/settings/users" novalidate>
            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">
                    Username <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('username') ?>"
                       required
                       maxlength="100"
                       autocomplete="username">
                <?php if (isset($errors['username'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['username']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    Email <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('email') ?>"
                       required
                       maxlength="255"
                       autocomplete="email">
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">
                    Password <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       required
                       minlength="8"
                       autocomplete="new-password">
                <div class="form-text">Minimum 8 characters.</div>
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-check me-1" aria-hidden="true"></i>Create User
                </button>
                <a href="/admin/settings" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
