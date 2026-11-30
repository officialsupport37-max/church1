<?php
declare(strict_types=1);

/**
 * Admin Announcements index view.
 *
 * @var array $announcements  Paginated announcement rows
 * @var int   $page           Current page
 * @var int   $pages          Total pages
 * @var int   $total          Total record count
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Announcements</h1>
    <a href="/admin/announcements/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Announcement
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($announcements)): ?>
            <p class="text-muted p-4 mb-0">No announcements found. <a href="/admin/announcements/create">Add the first one.</a></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Published</th>
                            <th scope="col">Important</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $ann): ?>
                            <tr>
                                <td class="text-muted small"><?= (int) $ann['id'] ?></td>
                                <td class="fw-semibold"><?= $e((string) ($ann['title'] ?? '')) ?></td>
                                <td class="text-muted small"><?= $e((string) ($ann['published_at'] ?? '')) ?></td>
                                <td>
                                    <?php if (!empty($ann['is_important'])): ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Important
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted">No</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="/admin/announcements/<?= (int) $ann['id'] ?>/edit"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Edit
                                    </a>
                                    <form method="POST"
                                          action="/admin/announcements/<?= (int) $ann['id'] ?>/delete"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                        <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Delete
                                        </button>
                                    </form>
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
            <nav aria-label="Announcements pagination">
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="/admin/announcements?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
