<?php
declare(strict_types=1);

/**
 * Admin Announcements create/edit form.
 *
 * @var array  $announcement  Announcement data (empty array for create, row array for edit)
 * @var string $action        Form action URL
 * @var string $method        HTTP method (always POST)
 * @var array  $errors        Validation errors keyed by field name
 */

$e    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$val  = static fn(string $key): string => htmlspecialchars((string) ($announcement[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$isEdit = !empty($announcement['id']);
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold"><?= $isEdit ? 'Edit Announcement' : 'Add Announcement' ?></h1>
    <a href="/admin/announcements" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Announcements
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $e($action) ?>" novalidate>
            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label fw-semibold">
                    Title <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('title') ?>"
                       required
                       maxlength="255">
                <?php if (isset($errors['title'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['title']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Body -->
            <div class="mb-3">
                <label for="body" class="form-label fw-semibold">
                    Body <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <textarea id="body"
                          name="body"
                          class="form-control <?= isset($errors['body']) ? 'is-invalid' : '' ?>"
                          rows="6"
                          required><?= $val('body') ?></textarea>
                <?php if (isset($errors['body'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['body']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Published At -->
            <div class="mb-3">
                <label for="published_at" class="form-label fw-semibold">
                    Published Date <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="date"
                       id="published_at"
                       name="published_at"
                       class="form-control <?= isset($errors['published_at']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('published_at') ?>"
                       required>
                <?php if (isset($errors['published_at'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['published_at']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Is Important -->
            <div class="mb-4">
                <div class="form-check">
                    <input type="checkbox"
                           id="is_important"
                           name="is_important"
                           class="form-check-input"
                           value="1"
                           <?= !empty($announcement['is_important']) ? 'checked' : '' ?>>
                    <label for="is_important" class="form-check-label fw-semibold">
                        Mark as Important
                    </label>
                    <div class="form-text">Important announcements are highlighted with a badge.</div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <?= $isEdit ? 'Update Announcement' : 'Save Announcement' ?>
                </button>
                <a href="/admin/announcements" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
