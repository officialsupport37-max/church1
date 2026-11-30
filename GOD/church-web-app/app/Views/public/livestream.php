<?php
declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

$youtubeUrl      = trim((string) ($settings['youtube_live_url']          ?? ''));
$youtubeDesc     = trim((string) ($settings['youtube_live_description']  ?? ''));
$youtubeStart    = trim((string) ($settings['youtube_live_start']        ?? ''));
$tiktokUrl       = trim((string) ($settings['tiktok_live_url']           ?? ''));
$tiktokDesc      = trim((string) ($settings['tiktok_live_description']   ?? ''));
$tiktokStart     = trim((string) ($settings['tiktok_live_start']         ?? ''));
$meetUrl         = trim((string) ($settings['google_meet_url']           ?? ''));
$meetPasscode    = trim((string) ($settings['google_meet_passcode']      ?? ''));
$hasAnyStream    = $youtubeUrl !== '' || $tiktokUrl !== '' || $meetUrl !== '';
?>

<!-- PAGE HEADER -->
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Join Us Online</p>
    <h1 class="section-heading" style="color:#fff;">Watch Live</h1>
    <div class="section-heading-line mx-auto"></div>
    <p style="color:rgba(255,255,255,.8);">"For where two or three gather in my name, there am I with them." — Matthew 18:20</p>
  </div>
</section>

<section class="py-5 bg-theme">
  <div class="container">

    <?php if (!$hasAnyStream): ?>
      <div class="text-center py-5">
        <div style="font-size:4rem;color:var(--accent);opacity:.5;"><i class="bi bi-broadcast"></i></div>
        <h2 class="h4 mt-3 mb-2 fw-bold">No Live Events Currently Scheduled</h2>
        <p style="color:var(--text-muted);">Check back during service times or follow us on social media for updates.</p>
        <a href="/contact" class="btn btn-gold rounded-pill px-4 mt-2"><i class="bi bi-envelope me-2"></i>Contact Us</a>
      </div>
    <?php else: ?>

      <!-- ===================== YOUTUBE SECTION ===================== -->
      <?php if ($youtubeUrl !== ''): ?>
      <div class="mb-5">
        <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
          <span class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                style="width:44px;height:44px;background:#ff0000;color:#fff;">
            <i class="bi bi-youtube fs-5"></i>
          </span>
          <div class="flex-grow-1">
            <h2 class="h4 fw-bold mb-0">Live Service — YouTube</h2>
            <?php if ($youtubeDesc): ?>
              <p class="mb-0 mt-1" style="color:var(--text-muted);"><?= $h($youtubeDesc) ?></p>
            <?php endif; ?>
          </div>
          <span class="badge bg-danger d-flex align-items-center gap-1 px-3 py-2">
            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#fff;animation:livePulse 1.4s ease-in-out infinite;"></span>
            LIVE
          </span>
        </div>

        <?php if ($youtubeStart !== ''): ?>
          <div class="alert d-flex align-items-center gap-3 mb-3" style="background:var(--accent-light);border-left:4px solid var(--accent);" role="alert">
            <i class="bi bi-alarm-fill" style="color:var(--accent);font-size:1.4rem;"></i>
            <div>
              <strong>Service starts in:</strong>
              <span id="youtube-countdown" class="ms-2 fw-bold" style="color:var(--accent);font-size:1.1rem;">Loading...</span>
              <br><small style="color:var(--text-muted);">Scheduled: <?= $h(date('D, d M Y H:i', strtotime($youtubeStart))) ?></small>
            </div>
          </div>
        <?php endif; ?>

        <div class="card border-0 shadow overflow-hidden">
          <div class="ratio ratio-16x9">
            <iframe
              src="<?= $h($youtubeUrl) ?>"
              title="YouTube Live Stream"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen
              referrerpolicy="strict-origin-when-cross-origin"
            ></iframe>
          </div>
        </div>
        <p class="small mt-2" style="color:var(--text-muted);">
          <i class="bi bi-info-circle me-1"></i>
          If the video doesn't load, <a href="<?= $h(str_replace('youtube-nocookie.com/embed', 'youtube.com/watch?v=', $youtubeUrl)) ?>" target="_blank" rel="noopener">watch directly on YouTube</a>.
        </p>
      </div>
      <?php endif; ?>

      <!-- ===================== TIKTOK SECTION ===================== -->
      <?php if ($tiktokUrl !== ''): ?>
      <div class="mb-5">
        <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
          <span class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                style="width:44px;height:44px;background:#010101;color:#fff;">
            <i class="bi bi-tiktok fs-5"></i>
          </span>
          <div class="flex-grow-1">
            <h2 class="h4 fw-bold mb-0">Live on TikTok</h2>
            <?php if ($tiktokDesc): ?>
              <p class="mb-0 mt-1" style="color:var(--text-muted);"><?= $h($tiktokDesc) ?></p>
            <?php endif; ?>
          </div>
          <span class="badge d-flex align-items-center gap-1 px-3 py-2" style="background:#010101;">
            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#fe2c55;animation:livePulse 1.4s ease-in-out infinite;"></span>
            LIVE
          </span>
        </div>

        <?php if ($tiktokStart !== ''): ?>
          <div class="alert d-flex align-items-center gap-3 mb-3" style="background:var(--accent-light);border-left:4px solid var(--accent);" role="alert">
            <i class="bi bi-alarm-fill" style="color:var(--accent);font-size:1.4rem;"></i>
            <div>
              <strong>Service starts in:</strong>
              <span id="tiktok-countdown" class="ms-2 fw-bold" style="color:var(--accent);font-size:1.1rem;">Loading...</span>
              <br><small style="color:var(--text-muted);">Scheduled: <?= $h(date('D, d M Y H:i', strtotime($tiktokStart))) ?></small>
            </div>
          </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm p-4 d-flex flex-column flex-md-row align-items-center gap-4">
          <div style="font-size:4rem;color:#010101;"><i class="bi bi-tiktok"></i></div>
          <div class="flex-grow-1">
            <p class="mb-3" style="color:var(--text-muted);">
              We are live on TikTok. Open TikTok to join the stream and interact with the service in real time.
            </p>
            <a href="<?= $h($tiktokUrl) ?>" target="_blank" rel="noopener noreferrer"
               class="btn rounded-pill px-4 fw-600" style="background:#010101;color:#fff;">
              <i class="bi bi-tiktok me-2"></i>Open TikTok Live
            </a>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <!-- ===================== GOOGLE MEET SECTION ===================== -->
      <?php if ($meetUrl !== ''): ?>
      <div class="mb-5">
        <div class="d-flex align-items-center gap-3 mb-3">
          <span class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                style="width:44px;height:44px;background:#34a853;color:#fff;">
            <i class="bi bi-camera-video-fill fs-5"></i>
          </span>
          <div>
            <h2 class="h4 fw-bold mb-0">Online Prayer Meeting</h2>
            <p class="small mb-0" style="color:var(--text-muted);">Private session via Google Meet</p>
          </div>
        </div>

        <div class="card border-0 shadow-sm p-4">
          <div class="alert alert-info d-flex align-items-start gap-2 mb-3" role="alert">
            <i class="bi bi-shield-lock-fill mt-1 flex-shrink-0" style="color:#0d6efd;"></i>
            <span>This is a <strong>private, confidential</strong> prayer session with our pastoral team. Only members with the passcode may join.</span>
          </div>

          <?php if ($meetPasscode !== ''): ?>
          <div class="card mb-4 p-4" style="background:var(--bg-alt);border:1px solid var(--border);">
            <div class="d-flex align-items-center gap-3 mb-2">
              <i class="bi bi-shield-lock-fill fs-4" style="color:var(--accent);"></i>
              <div>
                <p class="fw-700 mb-0">This meeting has a passcode</p>
                <p class="small mb-0" style="color:var(--text-muted);">The passcode has been shared privately. Enter it when prompted after clicking Join.</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2 mt-3">
              <input type="password" id="meet-passcode-field"
                     class="form-control font-monospace fw-700"
                     value="<?= $h($meetPasscode) ?>"
                     readonly
                     style="letter-spacing:4px;max-width:220px;">
              <button type="button" id="meet-passcode-toggle"
                      class="btn btn-outline-secondary rounded-pill"
                      onclick="togglePasscode()"
                      aria-label="Show/hide passcode">
                <i class="bi bi-eye" id="meet-passcode-icon"></i> Show
              </button>
              <button type="button" class="btn btn-outline-secondary rounded-pill"
                      onclick="copyPasscode()"
                      title="Copy passcode">
                <i class="bi bi-copy"></i>
              </button>
            </div>
          </div>
          <?php endif; ?>

          <a href="<?= $h($meetUrl) ?>" target="_blank" rel="noopener noreferrer"
             class="btn btn-success rounded-pill px-5 fw-600 py-3">
            <i class="bi bi-camera-video-fill me-2"></i>Join Prayer Meeting
          </a>
        </div>
      </div>
      <?php endif; ?>

    <?php endif; ?>
  </div>
</section>

<style>
@keyframes livePulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50%       { opacity: .4; transform: scale(1.4); }
}
</style>

<script>
// Countdown timer
function startCountdown(targetDateStr, elementId) {
  if (!targetDateStr || !document.getElementById(elementId)) return;
  var target = new Date(targetDateStr).getTime();

  function update() {
    var now  = new Date().getTime();
    var diff = target - now;
    var el   = document.getElementById(elementId);
    if (!el) return;

    if (diff <= 0) {
      el.textContent = 'Starting now!';
      el.style.color = '#198754';
      return;
    }

    var days    = Math.floor(diff / (1000 * 60 * 60 * 24));
    var hours   = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((diff % (1000 * 60)) / 1000);

    var parts = [];
    if (days > 0)    parts.push(days    + 'd');
    if (hours > 0)   parts.push(hours   + 'h');
    if (minutes > 0) parts.push(minutes + 'm');
    parts.push(seconds + 's');

    el.textContent = parts.join(' ');
    setTimeout(update, 1000);
  }
  update();
}

<?php if ($youtubeStart !== ''): ?>
startCountdown('<?= $h($youtubeStart) ?>', 'youtube-countdown');
<?php endif; ?>

<?php if ($tiktokStart !== ''): ?>
startCountdown('<?= $h($tiktokStart) ?>', 'tiktok-countdown');
<?php endif; ?>

function togglePasscode() {
  var field = document.getElementById('meet-passcode-field');
  var icon  = document.getElementById('meet-passcode-icon');
  var btn   = document.getElementById('meet-passcode-toggle');
  if (field.type === 'password') {
    field.type = 'text';
    icon.className = 'bi bi-eye-slash';
    btn.innerHTML = '<i class="bi bi-eye-slash"></i> Hide';
  } else {
    field.type = 'password';
    icon.className = 'bi bi-eye';
    btn.innerHTML = '<i class="bi bi-eye"></i> Show';
  }
}

function copyPasscode() {
  var field = document.getElementById('meet-passcode-field');
  if (!field) return;
  navigator.clipboard.writeText(field.value).then(function() {
    var btn = event.currentTarget;
    btn.innerHTML = '<i class="bi bi-check2"></i>';
    setTimeout(function() { btn.innerHTML = '<i class="bi bi-copy"></i>'; }, 2000);
  });
}
</script>
