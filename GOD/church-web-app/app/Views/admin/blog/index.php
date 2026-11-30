<?php
declare(strict_types=1);

/**
 * Admin Blog index view.
 *
 * @var array $posts   Paginated blog post rows
 * @var int   $page    Current page
 * @var int   $pages   Total pages
 * @var int   $total   Total record count
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Blog Posts</h1>
    <a href="/admin/blog/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Post
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($posts)): ?>
            <p class="text-muted p-4 mb-0">No blog posts yet. <a href="/admin/blog/create">Write the first one.</a></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Author</th>
                            <th scope="col">Status</th>
                            <th scope="col">Published</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td class="text-muted small"><?= (int) $post['id'] ?></td>
                                <td class="fw-semibold"><?= $e((string) ($post['title'] ?? '')) ?></td>
                                <td><?= $e((string) ($post['author'] ?? '')) ?></td>
                                <td>
                                    <?php if (($post['status'] ?? '') === 'published'): ?>
                                        <span class="badge bg-success">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= $e((string) ($post['published_at'] ?? '—')) ?></td>
                                <td class="text-end">
                                    <a href="/admin/blog/<?= (int) $post['id'] ?>/edit"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Edit
                                    </a>
                                    <form method="POST"
                                          action="/admin/blog/<?= (int) $post['id'] ?>/delete"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this post?');">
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
            <nav aria-label="Blog pagination">
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="/admin/blog?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
