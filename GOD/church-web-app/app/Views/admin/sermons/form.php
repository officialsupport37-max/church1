<?php
declare(strict_types=1);

/**
 * Admin Sermons create/edit form.
 *
 * @var array  $sermon  Sermon data (empty array for create, row array for edit)
 * @var string $action  Form action URL
 * @var string $method  HTTP method (always POST)
 * @var array  $errors  Validation errors keyed by field name
 */

$e    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$val  = static fn(string $key): string => htmlspecialchars((string) ($sermon[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$isEdit = !empty($sermon['id']);
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold"><?= $isEdit ? 'Edit Sermon' : 'Add Sermon' ?></h1>
    <a href="/admin/sermons" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Sermons
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $e($action) ?>" enctype="multipart/form-data" novalidate>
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

            <!-- Preacher -->
            <div class="mb-3">
                <label for="preacher" class="form-label fw-semibold">
                    Preacher <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="text"
                       id="preacher"
                       name="preacher"
                       class="form-control <?= isset($errors['preacher']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('preacher') ?>"
                       required
                       maxlength="255">
                <?php if (isset($errors['preacher'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['preacher']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Sermon Date -->
            <div class="mb-3">
                <label for="sermon_date" class="form-label fw-semibold">
                    Sermon Date <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="date"
                       id="sermon_date"
                       name="sermon_date"
                       class="form-control <?= isset($errors['sermon_date']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('sermon_date') ?>"
                       required>
                <?php if (isset($errors['sermon_date'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['sermon_date']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description"
                          name="description"
                          class="form-control"
                          rows="4"
                          maxlength="2000"><?= $val('description') ?></textarea>
            </div>

            <!-- YouTube URL -->
            <div class="mb-3">
                <label for="youtube_url" class="form-label fw-semibold">YouTube URL</label>
                <input type="url"
                       id="youtube_url"
                       name="youtube_url"
                       class="form-control"
                       value="<?= $val('youtube_url') ?>"
                       placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <!-- Audio Upload -->
            <div class="mb-4">
                <label for="audio" class="form-label fw-semibold">Audio File (MP3 / M4A, max 50 MB)</label>
                <?php if ($isEdit && !empty($sermon['audio_url'])): ?>
                    <div class="mb-2 text-muted small">
                        <i class="bi bi-music-note-beamed me-1" aria-hidden="true"></i>
                        Current file: <?= $e(basename((string) $sermon['audio_url'])) ?>
                        <span class="ms-1">(upload a new file to replace)</span>
                    </div>
                <?php endif; ?>
                <input type="file"
                       id="audio"
                       name="audio"
                       class="form-control <?= isset($errors['audio']) ? 'is-invalid' : '' ?>"
                       accept=".mp3,.m4a,audio/mpeg,audio/mp4,audio/x-m4a">
                <?php if (isset($errors['audio'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['audio']) ?></div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <?= $isEdit ? 'Update Sermon' : 'Save Sermon' ?>
                </button>
                <a href="/admin/sermons" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
