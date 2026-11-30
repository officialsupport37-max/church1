<?php
declare(strict_types=1);

/**
 * Admin Events create/edit form.
 *
 * @var array  $event   Event data (empty array for create, row array for edit)
 * @var string $action  Form action URL
 * @var string $method  HTTP method (always POST)
 * @var array  $errors  Validation errors keyed by field name
 */

$e    = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$val  = static fn(string $key): string => htmlspecialchars((string) ($event[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$isEdit = !empty($event['id']);
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold"><?= $isEdit ? 'Edit Event' : 'Add Event' ?></h1>
    <a href="/admin/events" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Events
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

            <div class="row g-3 mb-3">
                <!-- Event Date -->
                <div class="col-sm-6">
                    <label for="event_date" class="form-label fw-semibold">
                        Event Date <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input type="date"
                           id="event_date"
                           name="event_date"
                           class="form-control <?= isset($errors['event_date']) ? 'is-invalid' : '' ?>"
                           value="<?= $val('event_date') ?>"
                           required>
                    <?php if (isset($errors['event_date'])): ?>
                        <div class="invalid-feedback"><?= $e($errors['event_date']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Event Time -->
                <div class="col-sm-6">
                    <label for="event_time" class="form-label fw-semibold">Event Time</label>
                    <input type="time"
                           id="event_time"
                           name="event_time"
                           class="form-control"
                           value="<?= $val('event_time') ?>">
                </div>
            </div>

            <!-- Location -->
            <div class="mb-3">
                <label for="location" class="form-label fw-semibold">Location</label>
                <input type="text"
                       id="location"
                       name="location"
                       class="form-control"
                       value="<?= $val('location') ?>"
                       maxlength="255">
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description"
                          name="description"
                          class="form-control"
                          rows="5"
                          maxlength="3000"><?= $val('description') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <?= $isEdit ? 'Update Event' : 'Save Event' ?>
                </button>
                <a href="/admin/events" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
