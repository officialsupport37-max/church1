<?php
declare(strict_types=1);

/**
 * Admin Messages index view.
 *
 * @var array $messages  Paginated contact message rows
 * @var int   $page      Current page
 * @var int   $pages     Total pages
 * @var int   $total     Total record count
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Contact Messages</h1>
    <?php if ($unreadCount > 0): ?>
        <span class="badge bg-danger fs-6">
            <?= (int) $unreadCount ?> unread
        </span>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($messages)): ?>
            <p class="text-muted p-4 mb-0">No messages yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Submitted</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr class="<?= empty($msg['is_read']) ? 'table-warning' : '' ?>">
                                <td class="text-muted small"><?= (int) $msg['id'] ?></td>
                                <td class="fw-semibold"><?= $e((string) ($msg['name'] ?? '')) ?></td>
                                <td class="text-muted small"><?= $e((string) ($msg['email'] ?? '')) ?></td>
                                <td class="text-muted small"><?= $e((string) ($msg['submitted_at'] ?? '')) ?></td>
                                <td>
                                    <?php if (empty($msg['is_read'])): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-envelope-fill me-1" aria-hidden="true"></i>Unread
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-envelope-open me-1" aria-hidden="true"></i>Read
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="/admin/messages/<?= (int) $msg['id'] ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye" aria-hidden="true"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($pages > 1): ?>
        <div class="card-footer bg-white">
            <nav aria-label="Messages pagination">
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="/admin/messages?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
