<?php
declare(strict_types=1);

/**
 * Admin Gallery index view.
 *
 * @var array $items   Paginated gallery item rows
 * @var int   $page    Current page
 * @var int   $pages   Total pages
 * @var int   $total   Total record count
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Gallery</h1>
    <a href="/admin/gallery/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Item
    </a>
</div>

<?php if (empty($items)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p class="text-muted mb-0">No gallery items yet. <a href="/admin/gallery/create">Add the first one.</a></p>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($items as $item): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <?php if ($item['type'] === 'image' && !empty($item['file_path'])): ?>
                        <img src="/<?= $e((string) $item['file_path']) ?>"
                             alt="<?= $e((string) ($item['caption'] ?? 'Gallery image')) ?>"
                             class="card-img-top"
                             style="height:160px;object-fit:cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-dark d-flex align-items-center justify-content-center"
                             style="height:160px;">
                            <i class="bi bi-play-circle-fill text-white fs-1" aria-hidden="true"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-2">
                        <div class="d-flex align-items-center justify-content-between gap-1">
                            <div>
                                <span class="badge <?= $item['type'] === 'image' ? 'bg-info' : 'bg-secondary' ?> mb-1">
                                    <?= $e((string) $item['type']) ?>
                                </span>
                                <?php if (!empty($item['caption'])): ?>
                                    <p class="small text-muted mb-0"><?= $e((string) $item['caption']) ?></p>
                                <?php endif; ?>
                            </div>
                            <form method="POST"
                                  action="/admin/gallery/<?= (int) $item['id'] ?>/delete"
                                  onsubmit="return confirm('Delete this gallery item?');">
                                <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        aria-label="Delete gallery item">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
        <nav aria-label="Gallery pagination" class="mt-4">
            <ul class="pagination pagination-sm mb-0 justify-content-center">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="/admin/gallery?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
