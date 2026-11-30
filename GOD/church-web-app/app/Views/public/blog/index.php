<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Devotionals</p>
    <h1 class="section-heading" style="color:#fff;">Blog</h1>
    <div class="section-heading-line mx-auto"></div>
  </div>
</section>
<section class="py-5 bg-theme">
  <div class="container" style="max-width:860px;">
    <?php if (!empty($articles)): ?>
      <div class="d-flex flex-column gap-4">
        <?php foreach ($articles as $a): ?>
          <article class="card p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
              <div>
                <h2 class="card-title h5 mb-1">
                  <a href="/blog/<?= $h($a['slug'] ?? '') ?>" class="text-decoration-none stretched-link" style="color:var(--text);"><?= $h($a['title'] ?? '') ?></a>
                </h2>
                <p class="small mb-0" style="color:var(--text-muted);">
                  <i class="bi bi-person me-1 text-accent"></i><?= $h($a['author'] ?? '') ?>
                  <span class="mx-2">·</span>
                  <i class="bi bi-calendar3 me-1 text-accent"></i><?= $h($a['published_at'] ?? '') ?>
                </p>
              </div>
            </div>
            <p class="mb-0 mt-2" style="color:var(--text-muted);"><?= $h(mb_substr(strip_tags($a['content'] ?? ''), 0, 180)) ?>…</p>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="mt-5 d-flex justify-content-center"><?= $paginator->links('/blog') ?></div>
    <?php else: ?>
      <div class="text-center py-5">
        <div style="font-size:3rem;color:var(--accent);"><i class="bi bi-journal-text"></i></div>
        <p class="mt-3" style="color:var(--text-muted);">No articles published yet.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
