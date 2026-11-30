<?php
declare(strict_types=1);

/**
 * Admin Events index view.
 *
 * @var array $events  Paginated event rows
 * @var int   $page    Current page
 * @var int   $pages   Total pages
 * @var int   $total   Total record count
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Events</h1>
    <a href="/admin/events/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Event
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($events)): ?>
            <p class="text-muted p-4 mb-0">No events found. <a href="/admin/events/create">Add the first one.</a></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Date</th>
                            <th scope="col">Time</th>
                            <th scope="col">Location</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event): ?>
                            <tr>
                                <td class="text-muted small"><?= (int) $event['id'] ?></td>
                                <td class="fw-semibold"><?= $e((string) ($event['title'] ?? '')) ?></td>
                                <td class="text-muted small"><?= $e((string) ($event['event_date'] ?? '')) ?></td>
                                <td class="text-muted small"><?= $e((string) ($event['event_time'] ?? '—')) ?></td>
                                <td><?= $e((string) ($event['location'] ?? '—')) ?></td>
                                <td class="text-end">
                                    <a href="/admin/events/<?= (int) $event['id'] ?>/edit"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Edit
                                    </a>
                                    <form method="POST"
                                          action="/admin/events/<?= (int) $event['id'] ?>/delete"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this event?');">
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
            <nav aria-label="Events pagination">
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="/admin/events?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
