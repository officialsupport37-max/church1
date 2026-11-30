<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = $h(\App\Core\CsrfGuard::generateToken());
$old = $old ?? [];
$errors = $errors ?? [];
?>
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Get In Touch</p>
    <h1 class="section-heading" style="color:#fff;">Contact Us</h1>
    <div class="section-heading-line mx-auto"></div>
  </div>
</section>

<section class="py-5 bg-theme">
  <div class="container">
    <div class="row g-5">

      <!-- FORM -->
      <div class="col-lg-7">
        <div class="card p-4 p-md-5">
          <h2 class="section-heading h4 mb-1">Send Us a Message</h2>
          <div class="section-heading-line"></div>

          <?php if (!empty($sent)): ?>
            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
              <i class="bi bi-check-circle-fill fs-5"></i>
              <div><strong>Message sent!</strong> Thank you — we'll get back to you soon.</div>
            </div>
          <?php endif; ?>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
              <strong>Please fix the following:</strong>
              <ul class="mb-0 mt-1">
                <?php foreach ($errors as $err): ?><li><?= $h($err) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="/contact" method="POST" novalidate>
            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

            <div class="mb-3">
              <label for="name" class="form-label fw-600">Your Name <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-theme"><i class="bi bi-person" style="color:var(--accent);"></i></span>
                <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                  placeholder="John Doe" required maxlength="255"
                  value="<?= $h($old['name'] ?? '') ?>">
              </div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label fw-600">Email Address <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-theme"><i class="bi bi-envelope" style="color:var(--accent);"></i></span>
                <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                  placeholder="you@example.com" required maxlength="255"
                  value="<?= $h($old['email'] ?? '') ?>">
              </div>
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label fw-600">Phone Number <span class="text-muted small">(optional)</span></label>
              <div class="input-group">
                <span class="input-group-text bg-theme"><i class="bi bi-telephone" style="color:var(--accent);"></i></span>
                <input type="tel" id="phone" name="phone" class="form-control"
                  placeholder="+1 234 567 8900" maxlength="50"
                  value="<?= $h($old['phone'] ?? '') ?>">
              </div>
            </div>

            <div class="mb-4">
              <label for="message" class="form-label fw-600">Message <span class="text-danger">*</span></label>
              <textarea id="message" name="message" class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                rows="5" placeholder="How can we help you?" required maxlength="2000"><?= $h($old['message'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-gold rounded-pill px-5 fw-600">
              Send Message <i class="bi bi-send ms-1"></i>
            </button>
          </form>
        </div>
      </div>

      <!-- INFO -->
      <div class="col-lg-5">
        <div class="mb-4">
          <h2 class="section-heading h4 mb-1">Find Us</h2>
          <div class="section-heading-line"></div>
        </div>

        <?php if (!empty($settings['maps_embed'])): ?>
          <div class="rounded overflow-hidden shadow mb-4" style="height:220px;">
            <?= $settings['maps_embed'] ?>
          </div>
        <?php endif; ?>

        <div class="d-flex flex-column gap-3">
          <?php if (!empty($settings['contact_phone'])): ?>
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width:44px;height:44px;background:var(--accent-light);color:var(--accent);font-size:1.2rem;">
                <i class="bi bi-telephone-fill"></i>
              </div>
              <div>
                <p class="mb-0 small fw-600" style="color:var(--text-muted);">Phone</p>
                <a href="tel:<?= $h($settings['contact_phone']) ?>" style="color:var(--text);font-weight:500;"><?= $h($settings['contact_phone']) ?></a>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($settings['contact_email'])): ?>
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width:44px;height:44px;background:var(--accent-light);color:var(--accent);font-size:1.2rem;">
                <i class="bi bi-envelope-fill"></i>
              </div>
              <div>
                <p class="mb-0 small fw-600" style="color:var(--text-muted);">Email</p>
                <a href="mailto:<?= $h($settings['contact_email']) ?>" style="color:var(--text);font-weight:500;"><?= $h($settings['contact_email']) ?></a>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($settings['address'])): ?>
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width:44px;height:44px;background:var(--accent-light);color:var(--accent);font-size:1.2rem;">
                <i class="bi bi-geo-alt-fill"></i>
              </div>
              <div>
                <p class="mb-0 small fw-600" style="color:var(--text-muted);">Address</p>
                <span style="color:var(--text);font-weight:500;"><?= $h($settings['address']) ?></span>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>
