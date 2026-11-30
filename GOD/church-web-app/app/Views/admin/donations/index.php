<?php declare(strict_types=1);
$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Donations</h1>
    <div class="text-end">
        <span class="badge bg-success fs-6 px-3 py-2">
            <i class="bi bi-currency-exchange me-1"></i>
            Total: UGX <?= number_format((float) $totalAmount, 0) ?>
        </span>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($donations)): ?>
            <p class="text-muted p-4 mb-0">No donations received yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donations as $d): ?>
                            <tr>
                                <td class="text-muted small"><?= (int) $d['id'] ?></td>
                                <td class="fw-semibold"><?= $e((string) ($d['name'] ?? '')) ?></td>
                                <td class="text-muted small"><?= $e((string) ($d['email'] ?? '')) ?></td>
                                <td>
                                    <span class="badge bg-success">
                                        UGX <?= number_format((float) ($d['amount'] ?? 0), 0) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= $e((string) ($d['submitted_at'] ?? '')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($pages > 1): ?>
        <div class="card-footer bg-white">
            <nav aria-label="Donations pagination">
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="/admin/donations?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
