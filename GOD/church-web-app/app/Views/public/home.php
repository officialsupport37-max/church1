<?php declare(strict_types=1);
$churchName = htmlspecialchars($settings['church_name'] ?? 'Grace Community Church', ENT_QUOTES, 'UTF-8');
$tagline    = htmlspecialchars($settings['tagline']     ?? 'Worship. Grow. Serve.', ENT_QUOTES, 'UTF-8');
?>

<!-- HERO -->
<section class="hero-section" aria-label="Welcome banner">
  <div class="hero-content">
    <p class="text-uppercase fw-600 mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.85rem;">Welcome to</p>
    <h1><?= $churchName ?></h1>
    <div class="hero-accent-line"></div>
    <p class="lead"><?= $tagline ?></p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="/about"   class="btn btn-gold btn-lg px-4">Join Us</a>
      <a href="/sermons" class="btn btn-outline-light btn-lg px-4 rounded-pill">Watch Sermons</a>
      <a href="/giving"  class="btn btn-outline-light btn-lg px-4 rounded-pill">Give Online</a>
    </div>
  </div>
</section>

<!-- WELCOME -->
<section class="py-5 bg-theme-alt" aria-labelledby="welcome-heading">
  <div class="container text-center" style="max-width:720px;">
    <p class="text-uppercase fw-600 mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;">Our Community</p>
    <h2 id="welcome-heading" class="section-heading">A Place to Belong</h2>
    <div class="section-heading-line mx-auto"></div>
    <p class="lead" style="color:var(--text-muted);">We are a community of faith, hope, and love. Everyone is welcome here — come as you are and grow with us.</p>
    <a href="/about" class="btn btn-gold rounded-pill px-4 mt-2">Learn More About Us</a>
  </div>
</section>

<!-- UPCOMING EVENTS -->
<section class="py-5 bg-theme" aria-labelledby="events-heading">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <p class="text-uppercase fw-600 mb-1" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;">What's On</p>
        <h2 id="events-heading" class="section-heading mb-0">Upcoming Events</h2>
        <div class="section-heading-line mb-0"></div>
      </div>
      <a href="/events" class="btn btn-outline-secondary rounded-pill d-none d-md-inline-flex">View All &rarr;</a>
    </div>
    <?php if (!empty($events)): ?>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($events as $ev): ?>
          <div class="col">
            <article class="card event-card-upcoming h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <span class="event-date-badge"><?= htmlspecialchars($ev['event_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <h3 class="card-title h5 mb-1">
                  <a href="/events/<?= htmlspecialchars($ev['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="stretched-link text-decoration-none" style="color:var(--text);">
                    <?= htmlspecialchars($ev['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                  </a>
                </h3>
                <?php if (!empty($ev['location'])): ?>
                  <p class="card-text small"><i class="bi bi-geo-alt me-1 text-accent"></i><?= htmlspecialchars($ev['location'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted);">No upcoming events at this time.</p>
    <?php endif; ?>
    <div class="text-center mt-4 d-md-none"><a href="/events" class="btn btn-gold rounded-pill px-4">View All Events</a></div>
  </div>
</section>

<!-- RECENT SERMONS -->
<section class="py-5 bg-theme-alt" aria-labelledby="sermons-heading">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <p class="text-uppercase fw-600 mb-1" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;">Messages</p>
        <h2 id="sermons-heading" class="section-heading mb-0">Recent Sermons</h2>
        <div class="section-heading-line mb-0"></div>
      </div>
      <a href="/sermons" class="btn btn-outline-secondary rounded-pill d-none d-md-inline-flex">View All &rarr;</a>
    </div>
    <?php if (!empty($sermons)): ?>
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($sermons as $s): ?>
          <div class="col">
            <article class="card card-accent-top h-100">
              <div class="card-body">
                <h3 class="card-title h5 mb-1">
                  <a href="/sermons/<?= htmlspecialchars($s['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="stretched-link text-decoration-none" style="color:var(--text);">
                    <?= htmlspecialchars($s['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                  </a>
                </h3>
                <p class="card-text small mb-1"><i class="bi bi-person me-1 text-accent"></i><?= htmlspecialchars($s['preacher'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <p class="card-text small"><i class="bi bi-calendar3 me-1 text-accent"></i><?= htmlspecialchars($s['sermon_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <div class="mt-2 d-flex gap-1">
                  <?php if (!empty($s['youtube_url'])): ?><span class="sermon-media-badge video"><i class="bi bi-youtube"></i> Video</span><?php endif; ?>
                  <?php if (!empty($s['audio_path'])): ?><span class="sermon-media-badge audio"><i class="bi bi-music-note"></i> Audio</span><?php endif; ?>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted);">No sermons available yet.</p>
    <?php endif; ?>
    <div class="text-center mt-4 d-md-none"><a href="/sermons" class="btn btn-gold rounded-pill px-4">View All Sermons</a></div>
  </div>
</section>

<!-- CALL TO ACTION STRIP -->
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <h2 class="section-heading mb-2" style="color:#fff;">Ready to Take the Next Step?</h2>
    <p class="mb-4" style="color:rgba(255,255,255,.8);">Join us this Sunday and experience the difference community makes.</p>
    <a href="/contact" class="btn btn-gold btn-lg rounded-pill px-5">Get in Touch</a>
  </div>
</section>
