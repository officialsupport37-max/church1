<?php
declare(strict_types=1);

/**
 * Admin Messages show view.
 *
 * @var array $message  Contact message row
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Message Detail</h1>
    <a href="/admin/messages" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Messages
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h6 mb-0 fw-semibold">
                <i class="bi bi-envelope me-2" aria-hidden="true"></i>
                From: <?= $e((string) ($message['name'] ?? '')) ?>
            </h2>
            <span class="badge bg-success">
                <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Read
            </span>
        </div>
    </div>
    <div class="card-body p-4">

        <dl class="row mb-4">
            <dt class="col-sm-3 text-muted">Sender Name</dt>
            <dd class="col-sm-9 fw-semibold"><?= $e((string) ($message['name'] ?? '')) ?></dd>

            <dt class="col-sm-3 text-muted">Email Address</dt>
            <dd class="col-sm-9">
                <a href="mailto:<?= $e((string) ($message['email'] ?? '')) ?>">
                    <?= $e((string) ($message['email'] ?? '')) ?>
                </a>
            </dd>

            <dt class="col-sm-3 text-muted">Submitted At</dt>
            <dd class="col-sm-9 text-muted small"><?= $e((string) ($message['submitted_at'] ?? '')) ?></dd>
        </dl>

        <hr>

        <h3 class="h6 fw-semibold mb-3">Message</h3>
        <div class="bg-light rounded p-3" style="white-space: pre-wrap; word-break: break-word;">
            <?= $e((string) ($message['message'] ?? '')) ?>
        </div>

    </div>
    <div class="card-footer bg-white">
        <a href="/admin/messages" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to all messages
        </a>
        <a href="mailto:<?= $e((string) ($message['email'] ?? '')) ?>"
           class="btn btn-primary ms-2">
            <i class="bi bi-reply me-1" aria-hidden="true"></i>Reply via Email
        </a>
    </div>
</div>
