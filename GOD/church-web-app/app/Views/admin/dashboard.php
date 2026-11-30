<?php
declare(strict_types=1);

/**
 * Admin Dashboard view.
 *
 * @var array  $stats          Associative array of counts
 * @var array  $recentMessages Recent contact messages
 * @var array  $recentSermons  Recent sermons
 * @var int    $unreadCount    Unread message count
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Dashboard</h1>
    <span class="text-muted small"><?= date('l, F j, Y') ?></span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #0d6efd !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-mic-fill text-primary fs-4" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) $stats['sermons'] ?></div>
                    <div class="text-muted small">Sermons</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/sermons" class="text-decoration-none small">Manage sermons &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #198754 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-calendar-event-fill text-success fs-4" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) $stats['events'] ?></div>
                    <div class="text-muted small">Events</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/events" class="text-decoration-none small">Manage events &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-megaphone-fill text-warning fs-4" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) $stats['announcements'] ?></div>
                    <div class="text-muted small">Announcements</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/announcements" class="text-decoration-none small">Manage announcements &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #6f42c1 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-opacity-10 p-3" style="background-color: rgba(111,66,193,.1);">
                    <i class="bi bi-pencil-square fs-4" style="color:#6f42c1;" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) $stats['blog'] ?></div>
                    <div class="text-muted small">Published Posts</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/blog" class="text-decoration-none small">Manage blog &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #0dcaf0 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 p-3">
                    <i class="bi bi-images text-info fs-4" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) $stats['gallery'] ?></div>
                    <div class="text-muted small">Gallery Items</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/gallery" class="text-decoration-none small">Manage gallery &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                    <i class="bi bi-envelope-fill text-danger fs-4" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) $stats['unread'] ?></div>
                    <div class="text-muted small">Unread Messages</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/messages" class="text-decoration-none small">View messages &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #20c997 !important;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle p-3" style="background:rgba(32,201,151,.1);">
                    <i class="bi bi-heart-fill fs-4" style="color:#20c997;" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int) ($stats['donations'] ?? 0) ?></div>
                    <div class="text-muted small">Donations</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/donations" class="text-decoration-none small">View donations &rarr;</a>
            </div>
        </div>
    </div>

</div>

<div class="row g-4">

    <!-- Recent Contact Messages -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-semibold">
                    <i class="bi bi-envelope me-2" aria-hidden="true"></i>Recent Messages
                </h2>
                <a href="/admin/messages" class="btn btn-sm btn-outline-secondary">View all</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentMessages)): ?>
                    <p class="text-muted p-3 mb-0">No messages yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentMessages as $msg): ?>
                                    <tr class="<?= empty($msg['is_read']) ? 'table-warning' : '' ?>">
                                        <td>
                                            <a href="/admin/messages/<?= (int) $msg['id'] ?>" class="text-decoration-none fw-semibold">
                                                <?= $e((string) ($msg['name'] ?? '')) ?>
                                            </a>
                                        </td>
                                        <td class="text-muted small"><?= $e((string) ($msg['email'] ?? '')) ?></td>
                                        <td class="text-muted small"><?= $e((string) ($msg['submitted_at'] ?? '')) ?></td>
                                        <td>
                                            <?php if (empty($msg['is_read'])): ?>
                                                <span class="badge bg-warning text-dark">Unread</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Read</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Sermons -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-semibold">
                    <i class="bi bi-mic me-2" aria-hidden="true"></i>Recent Sermons
                </h2>
                <a href="/admin/sermons" class="btn btn-sm btn-outline-secondary">View all</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentSermons)): ?>
                    <p class="text-muted p-3 mb-0">No sermons yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Preacher</th>
                                    <th scope="col">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSermons as $sermon): ?>
                                    <tr>
                                        <td>
                                            <a href="/admin/sermons/<?= (int) $sermon['id'] ?>/edit" class="text-decoration-none">
                                                <?= $e((string) ($sermon['title'] ?? '')) ?>
                                            </a>
                                        </td>
                                        <td class="text-muted small"><?= $e((string) ($sermon['preacher'] ?? '')) ?></td>
                                        <td class="text-muted small"><?= $e((string) ($sermon['sermon_date'] ?? '')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
