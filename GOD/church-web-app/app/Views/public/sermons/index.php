<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<!-- PAGE HEADER -->
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Messages</p>
    <h1 class="section-heading" style="color:#fff;">Sermons</h1>
    <div class="section-heading-line mx-auto"></div>
    <p style="color:rgba(255,255,255,.8);">Listen, watch, and grow in faith.</p>
  </div>
</section>

<!-- FILTER BAR -->
<section class="py-4 bg-theme-alt border-bottom">
  <div class="container">
    <form method="GET" action="/sermons" role="search">
      <div class="row g-2 align-items-end">
        <div class="col-12 col-md-5">
          <label for="q" class="form-label fw-600 small">Search</label>
          <div class="input-group">
            <span class="input-group-text bg-theme border-end-0"><i class="bi bi-search" style="color:var(--accent);"></i></span>
            <input type="search" id="q" name="q" class="form-control border-start-0" placeholder="Search by title or preacher…" value="<?= $h($search) ?>" maxlength="200">
          </div>
        </div>
        <div class="col-12 col-md-4">
          <label for="preacher" class="form-label fw-600 small">Preacher</label>
          <input type="text" id="preacher" name="preacher" class="form-control" placeholder="Filter by preacher…" value="<?= $h($preacher) ?>" maxlength="200">
        </div>
        <div class="col-12 col-md-3">
          <button type="submit" class="btn btn-gold w-100 rounded-pill fw-600">Filter</button>
        </div>
      </div>
    </form>
  </div>
</section>

<!-- SERMON LIST -->
<section class="py-5 bg-theme">
  <div class="container">
    <?php if (!empty($sermons)): ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($sermons as $s): ?>
          <article class="card">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 p-4">
              <div class="flex-grow-1">
                <h2 class="card-title h5 mb-1">
                  <a href="/sermons/<?= $h($s['slug'] ?? '') ?>" class="text-decoration-none stretched-link" style="color:var(--text);">
                    <?= $h($s['title'] ?? '') ?>
                  </a>
                </h2>
                <p class="mb-0 small" style="color:var(--text-muted);">
                  <i class="bi bi-person me-1 text-accent"></i><?= $h($s['preacher'] ?? '') ?>
                  <span class="mx-2">·</span>
                  <i class="bi bi-calendar3 me-1 text-accent"></i><?= $h($s['sermon_date'] ?? '') ?>
                </p>
              </div>
              <div class="d-flex gap-2 flex-shrink-0">
                <?php if (!empty($s['youtube_url'])): ?><span class="sermon-media-badge video"><i class="bi bi-youtube"></i> Video</span><?php endif; ?>
                <?php if (!empty($s['audio_path'])): ?><span class="sermon-media-badge audio"><i class="bi bi-music-note"></i> Audio</span><?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="mt-5 d-flex justify-content-center">
        <?= $paginator->links('/sermons' . ($search || $preacher ? '?' . http_build_query(array_filter(['q' => $search, 'preacher' => $preacher])) : '')) ?>
      </div>
    <?php else: ?>
      <div class="text-center py-5">
        <div style="font-size:3rem;color:var(--accent);"><i class="bi bi-mic-mute"></i></div>
        <p class="mt-3" style="color:var(--text-muted);">No sermons found. Try adjusting your filters.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
