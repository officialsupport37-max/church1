<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<!-- PAGE HEADER -->
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">What's On</p>
    <h1 class="section-heading" style="color:#fff;">Events</h1>
    <div class="section-heading-line mx-auto"></div>
  </div>
</section>

<!-- UPCOMING -->
<section class="py-5 bg-theme">
  <div class="container">
    <div class="mb-4">
      <p class="text-uppercase mb-1" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Don't Miss Out</p>
      <h2 class="section-heading">Upcoming Events</h2>
      <div class="section-heading-line"></div>
    </div>
    <?php if (!empty($upcoming)): ?>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($upcoming as $ev): ?>
          <div class="col">
            <article class="card event-card-upcoming h-100">
              <div class="card-body p-4">
                <span class="event-date-badge mb-3 d-inline-block"><?= $h($ev['event_date'] ?? '') ?></span>
                <h3 class="card-title h5">
                  <a href="/events/<?= $h($ev['slug'] ?? '') ?>" class="stretched-link text-decoration-none" style="color:var(--text);"><?= $h($ev['title'] ?? '') ?></a>
                </h3>
                <?php if (!empty($ev['event_time'])): ?>
                  <p class="small mb-1" style="color:var(--text-muted);"><i class="bi bi-clock me-1 text-accent"></i><?= $h($ev['event_time']) ?></p>
                <?php endif; ?>
                <?php if (!empty($ev['location'])): ?>
                  <p class="small mb-0" style="color:var(--text-muted);"><i class="bi bi-geo-alt me-1 text-accent"></i><?= $h($ev['location']) ?></p>
                <?php endif; ?>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="text-center py-4">
        <div style="font-size:3rem;color:var(--accent);"><i class="bi bi-calendar-x"></i></div>
        <p class="mt-2" style="color:var(--text-muted);">No upcoming events at this time. Check back soon!</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- PAST -->
<?php if (!empty($past)): ?>
<section class="py-5 bg-theme-alt">
  <div class="container">
    <div class="mb-4">
      <h2 class="section-heading" style="color:var(--text-muted);">Past Events</h2>
      <div class="section-heading-line"></div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach ($past as $ev): ?>
        <div class="col">
          <article class="card event-card-past h-100">
            <div class="card-body p-4">
              <span class="badge bg-secondary mb-2"><?= $h($ev['event_date'] ?? '') ?></span>
              <h3 class="card-title h5">
                <a href="/events/<?= $h($ev['slug'] ?? '') ?>" class="stretched-link text-decoration-none" style="color:var(--text-muted);"><?= $h($ev['title'] ?? '') ?></a>
              </h3>
              <?php if (!empty($ev['location'])): ?>
                <p class="small mb-0" style="color:var(--text-muted);"><i class="bi bi-geo-alt me-1"></i><?= $h($ev['location']) ?></p>
              <?php endif; ?>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
