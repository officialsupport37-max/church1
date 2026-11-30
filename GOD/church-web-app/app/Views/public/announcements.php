<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Stay Informed</p>
    <h1 class="section-heading" style="color:#fff;">Announcements</h1>
    <div class="section-heading-line mx-auto"></div>
  </div>
</section>
<section class="py-5 bg-theme">
  <div class="container" style="max-width:800px;">
    <?php if (!empty($announcements)): ?>
      <div class="d-flex flex-column gap-4">
        <?php foreach ($announcements as $a): ?>
          <article class="card <?= !empty($a['is_important']) ? 'announcement-important' : '' ?> p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
              <h2 class="card-title h5 mb-0"><?= $h($a['title'] ?? '') ?></h2>
              <div class="d-flex gap-2 align-items-center">
                <?php if (!empty($a['is_important'])): ?>
                  <span class="badge rounded-pill" style="background:var(--accent);color:#1a1a1a;"><i class="bi bi-star-fill me-1"></i>Important</span>
                <?php endif; ?>
                <span class="badge bg-secondary rounded-pill"><?= $h($a['published_at'] ?? '') ?></span>
              </div>
            </div>
            <p class="mb-0" style="color:var(--text-muted);line-height:1.8;"><?= nl2br($h($a['body'] ?? '')) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="text-center py-5">
        <div style="font-size:3rem;color:var(--accent);"><i class="bi bi-megaphone"></i></div>
        <p class="mt-3" style="color:var(--text-muted);">No announcements at this time.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
