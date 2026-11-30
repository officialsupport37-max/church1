<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$title      = $h($sermon['title']       ?? '');
$preacher   = $h($sermon['preacher']    ?? '');
$date       = $h($sermon['sermon_date'] ?? '');
$desc       = $h($sermon['description'] ?? '');
$youtubeUrl = $sermon['youtube_url'] ?? '';
$audioPath  = $sermon['audio_path']  ?? '';
?>

<!-- BREADCRUMB -->
<div class="py-3 bg-theme-alt border-bottom">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="/" style="color:var(--accent);">Home</a></li>
        <li class="breadcrumb-item"><a href="/sermons" style="color:var(--accent);">Sermons</a></li>
        <li class="breadcrumb-item active"><?= $title ?></li>
      </ol>
    </nav>
  </div>
</div>

<!-- CONTENT -->
<section class="py-5 bg-theme">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <article>
          <header class="mb-4">
            <h1 class="section-heading" style="font-size:2.2rem;"><?= $title ?></h1>
            <div class="section-heading-line"></div>
            <p style="color:var(--text-muted);">
              <i class="bi bi-person me-1 text-accent"></i><?= $preacher ?>
              <span class="mx-2">·</span>
              <i class="bi bi-calendar3 me-1 text-accent"></i><time datetime="<?= $date ?>"><?= $date ?></time>
            </p>
          </header>

          <?php if (!empty($youtubeUrl)): ?>
            <div class="ratio ratio-16x9 mb-4 rounded overflow-hidden shadow">
              <iframe src="<?= $h($youtubeUrl) ?>" title="<?= $title ?>" allowfullscreen loading="lazy"></iframe>
            </div>
          <?php endif; ?>

          <?php if (!empty($audioPath)): ?>
            <?php $filename = $h(basename($audioPath)); ?>
            <div class="card p-3 mb-4 d-flex flex-row align-items-center gap-3">
              <div style="font-size:2rem;color:var(--accent);"><i class="bi bi-music-note-beamed"></i></div>
              <div class="flex-grow-1">
                <audio controls class="w-100">
                  <source src="/uploads/sermon_audio/<?= $filename ?>">
                  Your browser does not support audio.
                </audio>
              </div>
              <a href="/uploads/sermon_audio/<?= $filename ?>" download class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="bi bi-download me-1"></i>Download
              </a>
            </div>
          <?php endif; ?>

          <?php if ($desc): ?>
            <div class="card p-4">
              <h2 class="h5 mb-3" style="color:var(--accent);">About This Sermon</h2>
              <p style="color:var(--text-muted);line-height:1.9;"><?= nl2br($desc) ?></p>
            </div>
          <?php endif; ?>

          <div class="mt-4">
            <a href="/sermons" class="btn btn-outline-secondary rounded-pill">
              <i class="bi bi-arrow-left me-1"></i>Back to Sermons
            </a>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>
