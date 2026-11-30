<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<div class="py-3 bg-theme-alt border-bottom">
  <div class="container">
    <nav aria-label="Breadcrumb"><ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="/" style="color:var(--accent);">Home</a></li>
      <li class="breadcrumb-item"><a href="/events" style="color:var(--accent);">Events</a></li>
      <li class="breadcrumb-item active"><?= $h($event['title'] ?? '') ?></li>
    </ol></nav>
  </div>
</div>
<section class="py-5 bg-theme">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <article>
          <span class="event-date-badge mb-3 d-inline-block"><?= $h($event['event_date'] ?? '') ?></span>
          <h1 class="section-heading"><?= $h($event['title'] ?? '') ?></h1>
          <div class="section-heading-line"></div>
          <div class="card p-4 mb-4">
            <dl class="row mb-0">
              <?php if (!empty($event['event_date'])): ?>
                <dt class="col-sm-3 text-accent"><i class="bi bi-calendar3 me-1"></i>Date</dt>
                <dd class="col-sm-9"><?= $h($event['event_date']) ?></dd>
              <?php endif; ?>
              <?php if (!empty($event['event_time'])): ?>
                <dt class="col-sm-3 text-accent"><i class="bi bi-clock me-1"></i>Time</dt>
                <dd class="col-sm-9"><?= $h($event['event_time']) ?></dd>
              <?php endif; ?>
              <?php if (!empty($event['location'])): ?>
                <dt class="col-sm-3 text-accent"><i class="bi bi-geo-alt me-1"></i>Location</dt>
                <dd class="col-sm-9"><?= $h($event['location']) ?></dd>
              <?php endif; ?>
            </dl>
          </div>
          <?php if (!empty($event['description'])): ?>
            <div class="card p-4 mb-4">
              <h2 class="h5 mb-3" style="color:var(--accent);">About This Event</h2>
              <p style="color:var(--text-muted);line-height:1.9;"><?= nl2br($h($event['description'])) ?></p>
            </div>
          <?php endif; ?>
          <a href="/events" class="btn btn-outline-secondary rounded-pill"><i class="bi bi-arrow-left me-1"></i>Back to Events</a>
        </article>
      </div>
    </div>
  </div>
</section>
