<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<div class="py-3 bg-theme-alt border-bottom">
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="/" style="color:var(--accent);">Home</a></li>
      <li class="breadcrumb-item"><a href="/blog" style="color:var(--accent);">Blog</a></li>
      <li class="breadcrumb-item active"><?= $h($article['title'] ?? '') ?></li>
    </ol></nav>
  </div>
</div>
<section class="py-5 bg-theme">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <article>
          <header class="mb-4">
            <h1 class="section-heading"><?= $h($article['title'] ?? '') ?></h1>
            <div class="section-heading-line"></div>
            <p style="color:var(--text-muted);">
              <i class="bi bi-person me-1 text-accent"></i><?= $h($article['author'] ?? '') ?>
              <span class="mx-2">·</span>
              <i class="bi bi-calendar3 me-1 text-accent"></i><?= $h($article['published_at'] ?? '') ?>
            </p>
          </header>
          <div class="card p-4" style="line-height:1.9;color:var(--text-muted);">
            <?= nl2br($h($article['content'] ?? '')) ?>
          </div>
          <div class="mt-4"><a href="/blog" class="btn btn-outline-secondary rounded-pill"><i class="bi bi-arrow-left me-1"></i>Back to Blog</a></div>
        </article>
      </div>
    </div>
  </div>
</section>
