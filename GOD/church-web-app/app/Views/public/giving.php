<?php declare(strict_types=1);
$h = fn(string $v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = $h(\App\Core\CsrfGuard::generateToken());
$old = $old ?? [];
$errors = $errors ?? [];
?>
<section class="py-5" style="background:var(--primary);">
  <div class="container text-center text-white">
    <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">Support the Ministry</p>
    <h1 class="section-heading" style="color:#fff;">Give Online</h1>
    <div class="section-heading-line mx-auto"></div>
    <p style="color:rgba(255,255,255,.8);">"Each of you should give what you have decided in your heart to give." — 2 Corinthians 9:7</p>
  </div>
</section>

<section class="py-5 bg-theme">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4 p-md-5">

          <div class="text-center mb-4">
            <div style="font-size:3rem;color:var(--accent);"><i class="bi bi-heart-fill"></i></div>
            <h2 class="section-heading h4 mt-2 mb-1">Donation Confirmation</h2>
            <div class="section-heading-line mx-auto"></div>
            <p class="small" style="color:var(--text-muted);">Fill in your details to confirm your gift. No account needed.</p>
          </div>

          <?php if (!empty($sent)): ?>
            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
              <i class="bi bi-heart-fill fs-5" style="color:var(--accent);"></i>
              <div><strong>Thank you for your generous gift!</strong> God bless you.</div>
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

          <form action="/giving" method="POST" novalidate>
            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

            <div class="mb-3">
              <label for="name" class="form-label fw-600">Full Name <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-theme"><i class="bi bi-person" style="color:var(--accent);"></i></span>
                <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                  placeholder="Your name" required maxlength="255"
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

            <div class="mb-4">
              <label for="amount" class="form-label fw-600">Amount (UGX) <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text bg-theme fw-700" style="color:var(--accent);">UGX</span>
                <input type="number" id="amount" name="amount" class="form-control <?= isset($errors['amount']) ? 'is-invalid' : '' ?>"
                  placeholder="0" min="1" step="1" required
                  value="<?= $h($old['amount'] ?? '') ?>">
              </div>
              <div class="form-text">Enter the amount in Ugandan Shillings (UGX) you wish to give.</div>
            </div>

            <button type="submit" class="btn btn-gold w-100 rounded-pill fw-600 py-3">
              <i class="bi bi-heart me-2"></i>Confirm My Gift
            </button>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>
