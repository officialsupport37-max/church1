<?php
declare(strict_types=1);
$settings    = $settings    ?? [];
$unreadCount = $unreadCount ?? 0;
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$churchName   = $h($settings['church_name']   ?? 'Church');
$tagline      = $h($settings['tagline']       ?? '');
$contactEmail = $h($settings['contact_email'] ?? '');
$contactPhone = $h($settings['contact_phone'] ?? '');
$address      = $h($settings['address']       ?? '');
$facebookUrl  = $h($settings['facebook_url']  ?? '');
$twitterUrl   = $h($settings['twitter_url']   ?? '');
$instagramUrl = $h($settings['instagram_url'] ?? '');
$youtubeUrl   = $h($settings['youtube_url']   ?? '');
$csrfToken    = $h(\App\Core\CsrfGuard::generateToken());
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= $csrfToken ?>">
  <title><?= $churchName ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background:var(--primary);" aria-label="Main navigation">
  <div class="container-xl">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      <?php if (!empty($settings['logo_path'])): ?>
        <img src="/<?= $h($settings['logo_path']) ?>" alt="<?= $churchName ?>" style="height:36px;width:auto;object-fit:contain;">
      <?php else: ?>
        <i class="bi bi-church fs-4" style="color:var(--accent);"></i>
      <?php endif; ?>
      <span><?= $churchName ?></span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/sermons">Sermons</a></li>
        <li class="nav-item"><a class="nav-link" href="/events">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="/gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="/announcements">Announcements</a></li>
        <li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-1" href="/livestream">
                <span class="position-relative d-inline-flex align-items-center">
                    <span class="live-pulse"
                          style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#dc3545;
                                 animation:livepulse 1.4s ease-in-out infinite;margin-right:4px;"
                          aria-hidden="true"></span>
                    Live
                </span>
            </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="/prayer-request">Prayer</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link fw-600" href="/giving" style="color:var(--accent) !important;">Give</a></li>
      </ul>
      <form class="d-flex me-2" method="GET" action="/search" role="search">
        <div class="input-group input-group-sm">
          <input class="form-control rounded-start-pill" type="search" name="q" placeholder="Search…" aria-label="Search" maxlength="200" style="background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.2);color:#fff;">
          <button class="btn btn-outline-light rounded-end-pill" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
        </div>
      </form>
      <button id="theme-toggle" type="button" aria-label="Toggle theme" title="Toggle dark/light mode">
        <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
      </button>
    </div>
  </div>
</nav>

<!-- MAIN -->
<main id="main-content" class="container-fluid px-0"><?= $content ?></main>

<!-- FOOTER -->
<footer class="py-5" style="background:var(--footer-bg);color:var(--footer-text);" aria-label="Site footer">
  <div class="container-xl">
    <div class="row g-4">
      <div class="col-12 col-md-4">
        <h5 class="fw-700 mb-3" style="font-family:'Playfair Display',serif;color:#fff;"><?= $churchName ?></h5>
        <?php if ($tagline): ?><p class="small mb-3" style="color:var(--footer-text);opacity:.8;"><?= $tagline ?></p><?php endif; ?>
        <div class="d-flex gap-2 flex-wrap">
          <?php if ($facebookUrl): ?><a href="<?= $facebookUrl ?>" class="footer-social-icon" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a><?php endif; ?>
          <?php if ($twitterUrl): ?><a href="<?= $twitterUrl ?>" class="footer-social-icon" target="_blank" rel="noopener" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
          <?php if ($instagramUrl): ?><a href="<?= $instagramUrl ?>" class="footer-social-icon" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a><?php endif; ?>
          <?php if ($youtubeUrl): ?><a href="<?= $youtubeUrl ?>" class="footer-social-icon" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <h5 class="fw-600 mb-3" style="color:#fff;font-size:.9rem;text-transform:uppercase;letter-spacing:2px;">Quick Links</h5>
        <ul class="list-unstyled mb-0">
          <?php foreach ([['/','/about','/sermons','/events'],['Home','About','Sermons','Events']] as $i => $_): ?>
          <?php endforeach; ?>
          <?php $links = ['/' => 'Home', '/about' => 'About', '/sermons' => 'Sermons', '/events' => 'Events', '/gallery' => 'Gallery', '/blog' => 'Blog', '/contact' => 'Contact', '/giving' => 'Give']; ?>
          <?php foreach ($links as $url => $label): ?>
            <li class="mb-1"><a href="<?= $url ?>" class="small"><?= $label ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="col-12 col-md-4">
        <h5 class="fw-600 mb-3" style="color:#fff;font-size:.9rem;text-transform:uppercase;letter-spacing:2px;">Contact</h5>
        <address style="font-style:normal;">
          <?php if ($contactPhone): ?><p class="small mb-2"><i class="bi bi-telephone-fill me-2" style="color:var(--accent);"></i><a href="tel:<?= $contactPhone ?>"><?= $contactPhone ?></a></p><?php endif; ?>
          <?php if ($contactEmail): ?><p class="small mb-2"><i class="bi bi-envelope-fill me-2" style="color:var(--accent);"></i><a href="mailto:<?= $contactEmail ?>"><?= $contactEmail ?></a></p><?php endif; ?>
          <?php if ($address): ?><p class="small mb-0"><i class="bi bi-geo-alt-fill me-2" style="color:var(--accent);"></i><?= $address ?></p><?php endif; ?>
        </address>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.1);margin:2rem 0 1rem;">
    <p class="text-center small mb-0" style="opacity:.6;">&copy; <?= date('Y') ?> <?= $churchName ?>. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="/assets/js/app.js"></script>
<style>
@keyframes livepulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: .4; transform: scale(1.4); }
}
</style>
</body>
</html>
