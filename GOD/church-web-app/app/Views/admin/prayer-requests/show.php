<?php
declare(strict_types=1);

/**
 * Admin Prayer Requests show view.
 *
 * @var array $prayerRequest  Prayer request row
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Prayer Request Detail</h1>
    <a href="/admin/prayer-requests" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Prayer Requests
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h6 mb-0 fw-semibold">
                <i class="bi bi-heart-pulse me-2" aria-hidden="true"></i>
                From: <?= $e((string) ($prayerRequest['name'] ?? '')) ?>
            </h2>
            <div class="d-flex gap-2">
                <?php if (!empty($prayerRequest['is_private'])): ?>
                    <span class="badge bg-secondary">
                        <i class="bi bi-lock-fill me-1" aria-hidden="true"></i>Private
                    </span>
                <?php endif; ?>
                <span class="badge bg-success">
                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Read
                </span>
            </div>
        </div>
    </div>

    <div class="card-body p-4">

        <dl class="row mb-4">
            <dt class="col-sm-3 text-muted">Name</dt>
            <dd class="col-sm-9 fw-semibold"><?= $e((string) ($prayerRequest['name'] ?? '')) ?></dd>

            <dt class="col-sm-3 text-muted">Email</dt>
            <dd class="col-sm-9">
                <?php if (!empty($prayerRequest['email'])): ?>
                    <a href="mailto:<?= $e((string) $prayerRequest['email']) ?>">
                        <?= $e((string) $prayerRequest['email']) ?>
                    </a>
                <?php else: ?>
                    <span class="text-muted">—</span>
                <?php endif; ?>
            </dd>

            <dt class="col-sm-3 text-muted">Phone</dt>
            <dd class="col-sm-9">
                <?php if (!empty($prayerRequest['phone'])): ?>
                    <a href="tel:<?= $e((string) $prayerRequest['phone']) ?>">
                        <?= $e((string) $prayerRequest['phone']) ?>
                    </a>
                <?php else: ?>
                    <span class="text-muted">—</span>
                <?php endif; ?>
            </dd>

            <dt class="col-sm-3 text-muted">Visibility</dt>
            <dd class="col-sm-9">
                <?php if (!empty($prayerRequest['is_private'])): ?>
                    <span class="badge bg-secondary">
                        <i class="bi bi-lock-fill me-1" aria-hidden="true"></i>Private
                    </span>
                <?php else: ?>
                    <span class="badge bg-light text-dark border">Public</span>
                <?php endif; ?>
            </dd>

            <dt class="col-sm-3 text-muted">Submitted At</dt>
            <dd class="col-sm-9 text-muted small"><?= $e((string) ($prayerRequest['submitted_at'] ?? '')) ?></dd>
        </dl>

        <hr>

        <h3 class="h6 fw-semibold mb-3">Prayer Request</h3>
        <div class="bg-light rounded p-3" style="white-space: pre-wrap; word-break: break-word;">
            <?= $e((string) ($prayerRequest['request'] ?? '')) ?>
        </div>

    </div>

    <div class="card-footer bg-white">
        <a href="/admin/prayer-requests" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to all requests
        </a>
        <?php if (!empty($prayerRequest['email'])): ?>
            <a
                href="mailto:<?= $e((string) $prayerRequest['email']) ?>"
                class="btn btn-primary ms-2"
            >
                <i class="bi bi-reply me-1" aria-hidden="true"></i>Reply via Email
            </a>
        <?php endif; ?>
    </div>
</div>
