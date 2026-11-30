<?php
declare(strict_types=1);

/**
 * Admin Blog create/edit form.
 *
 * @var array  $post    Blog post data (empty array for create, row array for edit)
 * @var string $action  Form action URL
 * @var string $method  HTTP method (always POST)
 * @var array  $errors  Validation errors keyed by field name
 */

$e    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$val  = static fn(string $key): string => htmlspecialchars((string) ($post[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$isEdit = !empty($post['id']);
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold"><?= $isEdit ? 'Edit Post' : 'New Post' ?></h1>
    <a href="/admin/blog" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Blog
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

            <!-- Author -->
            <div class="mb-3">
                <label for="author" class="form-label fw-semibold">
                    Author <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="text"
                       id="author"
                       name="author"
                       class="form-control <?= isset($errors['author']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('author') ?>"
                       required
                       maxlength="255">
                <?php if (isset($errors['author'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['author']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Content -->
            <div class="mb-3">
                <label for="content" class="form-label fw-semibold">
                    Content <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <textarea id="content"
                          name="content"
                          class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>"
                          rows="12"
                          required><?= $val('content') ?></textarea>
                <?php if (isset($errors['content'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['content']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row g-3 mb-4">
                <!-- Status -->
                <div class="col-sm-6">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="draft" <?= ($post['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>

                <!-- Published At -->
                <div class="col-sm-6">
                    <label for="published_at" class="form-label fw-semibold">Publish Date</label>
                    <input type="date"
                           id="published_at"
                           name="published_at"
                           class="form-control"
                           value="<?= $val('published_at') ?>">
                    <div class="form-text">Leave blank to use today's date when publishing.</div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <?= $isEdit ? 'Update Post' : 'Save Post' ?>
                </button>
                <a href="/admin/blog" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
