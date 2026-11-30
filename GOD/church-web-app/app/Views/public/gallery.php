<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<!-- PAGE HEADER -->
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Our Community</p>
    <h1 class="section-heading" style="color:#fff;">Gallery</h1>
    <div class="section-heading-line mx-auto"></div>
  </div>
</section>

<!-- IMAGES -->
<section class="py-5 bg-theme">
  <div class="container">
    <div class="mb-4">
      <h2 class="section-heading h4">Photos</h2>
      <div class="section-heading-line"></div>
    </div>

    <?php if (!empty($images)): ?>
      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($images as $img): ?>
          <?php
            $src = $h($img['file_path'] ?? '');
            $cap = $h($img['caption']   ?? '');
          ?>
          <div class="col">
            <div class="card h-100 overflow-hidden border-0 shadow-sm">
              <!-- Clickable image -->
              <div class="lightbox-trigger"
                   data-lightbox-src="/<?= $src ?>"
                   role="button"
                   tabindex="0"
                   aria-label="View full size<?= $cap ? ': ' . $cap : '' ?>"
                   style="cursor:zoom-in;overflow:hidden;aspect-ratio:1/1;">
                <img src="/<?= $src ?>"
                     alt="<?= $cap ?: 'Gallery photo' ?>"
                     loading="lazy"
                     style="width:100%;height:100%;object-fit:cover;transition:transform .3s;">
              </div>
              <!-- Caption below image -->
              <?php if ($cap): ?>
                <div class="card-body py-2 px-3">
                  <p class="small mb-0 text-center" style="color:var(--text-muted);"><?= $cap ?></p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-4 d-flex justify-content-center">
        <?= $paginator->links('/gallery') ?>
      </div>

    <?php else: ?>
      <div class="text-center py-5">
        <div style="font-size:3rem;color:var(--accent);"><i class="bi bi-images"></i></div>
        <p class="mt-3" style="color:var(--text-muted);">No photos yet.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- VIDEOS -->
<?php if (!empty($videos)): ?>
<section class="py-5 bg-theme-alt">
  <div class="container">
    <div class="mb-4">
      <h2 class="section-heading h4">Videos</h2>
      <div class="section-heading-line"></div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach ($videos as $vid): ?>
        <div class="col">
          <div class="card overflow-hidden shadow-sm">
            <?php if (!empty($vid['embed_url'])): ?>
              <div class="ratio ratio-16x9">
                <iframe
                  src="<?= $h($vid['embed_url']) ?>"
                  title="<?= $h($vid['caption'] ?? 'Video') ?>"
                  allowfullscreen
                  loading="lazy">
                </iframe>
              </div>
            <?php endif; ?>
            <?php if (!empty($vid['caption'])): ?>
              <div class="card-body py-2 px-3">
                <p class="small mb-0 fw-600 text-center"><?= $h($vid['caption']) ?></p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- LIGHTBOX OVERLAY -->
<div id="lightbox-overlay" role="dialog" aria-modal="true" aria-label="Image lightbox">
  <button id="lightbox-close" type="button" aria-label="Close lightbox">&times;</button>
  <img src="" alt="Full size image">
  <p id="lightbox-caption" style="color:#fff;text-align:center;margin-top:.75rem;font-size:.9rem;opacity:.85;"></p>
</div>

<script>
(function () {
  const overlay  = document.getElementById('lightbox-overlay');
  const img      = overlay.querySelector('img');
  const caption  = document.getElementById('lightbox-caption');
  const closeBtn = document.getElementById('lightbox-close');

  function open(src, alt) {
    img.src        = src;
    img.alt        = alt || '';
    caption.textContent = alt || '';
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  }

  function closeLb() {
    overlay.classList.remove('active');
    img.src = '';
    caption.textContent = '';
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.lightbox-trigger').forEach(function (el) {
    el.addEventListener('click', function () {
      open(el.dataset.lightboxSrc, el.getAttribute('aria-label').replace('View full size: ', '').replace('View full size', ''));
    });
    el.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        open(el.dataset.lightboxSrc, el.getAttribute('aria-label').replace('View full size: ', '').replace('View full size', ''));
      }
    });
  });

  closeBtn.addEventListener('click', closeLb);
  overlay.addEventListener('click', function (e) { if (e.target === overlay) closeLb(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLb(); });
}());
</script>
