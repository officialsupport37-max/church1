<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<!-- PAGE HEADER -->
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Who We Are</p>
    <h1 class="section-heading" style="color:#fff;">About Us</h1>
    <div class="section-heading-line mx-auto"></div>
  </div>
</section>

<!-- HISTORY -->
<?php if (!empty($settings['history_text'])): ?>
<section class="py-5 bg-theme">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5 text-center">
        <div style="font-size:5rem;color:var(--accent);"><i class="bi bi-book-half"></i></div>
      </div>
      <div class="col-lg-7">
        <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Our Story</p>
        <h2 class="section-heading">Our History</h2>
        <div class="section-heading-line"></div>
        <p style="color:var(--text-muted);line-height:1.9;"><?= nl2br($h($settings['history_text'])) ?></p>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- MISSION & VISION -->
<section class="py-5 bg-theme-alt">
  <div class="container">
    <div class="row g-4">
      <?php if (!empty($settings['mission_text'])): ?>
      <div class="col-md-6">
        <div class="card card-accent-top h-100 p-4">
          <div class="mb-3" style="font-size:2.5rem;color:var(--accent);"><i class="bi bi-bullseye"></i></div>
          <h3 class="section-heading h4">Our Mission</h3>
          <div class="section-heading-line"></div>
          <p style="color:var(--text-muted);"><?= nl2br($h($settings['mission_text'])) ?></p>
        </div>
      </div>
      <?php endif; ?>
      <?php if (!empty($settings['vision_text'])): ?>
      <div class="col-md-6">
        <div class="card card-accent-top h-100 p-4">
          <div class="mb-3" style="font-size:2.5rem;color:var(--accent);"><i class="bi bi-eye"></i></div>
          <h3 class="section-heading h4">Our Vision</h3>
          <div class="section-heading-line"></div>
          <p style="color:var(--text-muted);"><?= nl2br($h($settings['vision_text'])) ?></p>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- LEADERSHIP -->
<?php if (!empty($leaders)): ?>
<section class="py-5 bg-theme">
  <div class="container">
    <div class="text-center mb-5">
      <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Meet the Team</p>
      <h2 class="section-heading">Our Leadership</h2>
      <div class="section-heading-line mx-auto"></div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
      <?php foreach ($leaders as $leader): ?>
        <div class="col">
          <div class="card text-center p-4 h-100">
            <div class="mb-3">
              <?php if (!empty($leader['photo_path'])): ?>
                <img src="/<?= $h($leader['photo_path']) ?>" alt="<?= $h($leader['name']) ?>" class="leader-photo">
              <?php else: ?>
                <img src="/assets/img/placeholder.svg" alt="<?= $h($leader['name']) ?>" class="leader-photo">
              <?php endif; ?>
            </div>
            <h3 class="card-title h5 mb-0"><?= $h($leader['name']) ?></h3>
            <p class="text-accent fw-600 small mb-2"><?= $h($leader['title']) ?></p>
            <?php if (!empty($leader['biography'])): ?>
              <p class="card-text small" style="color:var(--text-muted);"><?= $h(mb_substr($leader['biography'], 0, 160)) ?><?= mb_strlen($leader['biography']) > 160 ? '…' : '' ?></p>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
