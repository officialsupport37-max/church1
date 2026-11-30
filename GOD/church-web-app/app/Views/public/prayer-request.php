<?php
declare(strict_types=1);

/**
 * Public Prayer Request page.
 *
 * @var array       $settings  Site settings
 * @var bool        $sent      True when form was just submitted successfully
 * @var array       $errors    Validation errors keyed by field name
 * @var array       $old       Previous POST values for re-filling the form
 */

$h         = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = $h(\App\Core\CsrfGuard::generateToken());
$old       = $old ?? [];
$errors    = $errors ?? [];
?>

<!-- Page Header -->
<section class="py-5" style="background:var(--primary);">
    <div class="container text-center text-white">
        <p class="text-uppercase mb-2" style="color:var(--accent);letter-spacing:3px;font-size:.8rem;font-weight:600;">
            We Care For You
        </p>
        <h1 class="section-heading" style="color:#fff;">Prayer Requests</h1>
        <div class="section-heading-line mx-auto"></div>
        <p style="color:rgba(255,255,255,.8);">
            "Cast all your anxiety on him because he cares for you." — 1 Peter 5:7
        </p>
    </div>
</section>

<!-- Form Section -->
<section class="py-5 bg-theme">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <?php if ($sent): ?>
                    <div class="card border-0 shadow-sm p-4 p-md-5 text-center">
                        <div style="font-size:3.5rem;color:var(--accent);">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <h2 class="section-heading h4 mt-3 mb-2">Request Received</h2>
                        <div class="section-heading-line mx-auto"></div>
                        <p class="mt-3" style="color:var(--text-muted);">
                            Thank you for trusting us with your prayer. Our team will be praying for you.
                            <br><em>"The Lord is near to all who call on him." — Psalm 145:18</em>
                        </p>
                        <a href="/prayer-request" class="btn btn-gold rounded-pill px-4 mt-3">
                            <i class="bi bi-plus-circle me-2"></i>Submit Another Request
                        </a>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm p-4 p-md-5">

                        <div class="text-center mb-4">
                            <div style="font-size:3rem;color:var(--accent);">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                            <h2 class="section-heading h4 mt-2 mb-1">Share Your Prayer Need</h2>
                            <div class="section-heading-line mx-auto"></div>
                            <p class="small mt-2" style="color:var(--text-muted);">
                                Your request will be prayed over by our pastoral team. Private requests are kept confidential.
                            </p>
                        </div>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" role="alert">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 mt-1">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= $h((string) $err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/prayer-request" method="POST" novalidate>
                            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-theme">
                                        <i class="bi bi-person" style="color:var(--accent);"></i>
                                    </span>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                        placeholder="Your name"
                                        required
                                        maxlength="255"
                                        value="<?= $h((string) ($old['name'] ?? '')) ?>"
                                    >
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="invalid-feedback"><?= $h($errors['name']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address <span class="text-muted small fw-normal">(optional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-theme">
                                        <i class="bi bi-envelope" style="color:var(--accent);"></i>
                                    </span>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="you@example.com"
                                        maxlength="255"
                                        value="<?= $h((string) ($old['email'] ?? '')) ?>"
                                    >
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">
                                    Phone Number <span class="text-muted small fw-normal">(optional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-theme">
                                        <i class="bi bi-telephone" style="color:var(--accent);"></i>
                                    </span>
                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        class="form-control"
                                        placeholder="+256 700 000 000"
                                        maxlength="50"
                                        value="<?= $h((string) ($old['phone'] ?? '')) ?>"
                                    >
                                </div>
                            </div>

                            <!-- Prayer Request -->
                            <div class="mb-3">
                                <label for="request" class="form-label fw-semibold">
                                    Your Prayer Request <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <textarea
                                    id="request"
                                    name="request"
                                    rows="5"
                                    class="form-control <?= isset($errors['request']) ? 'is-invalid' : '' ?>"
                                    placeholder="Share what you'd like us to pray for…"
                                    required
                                ><?= $h((string) ($old['request'] ?? '')) ?></textarea>
                                <?php if (isset($errors['request'])): ?>
                                    <div class="invalid-feedback"><?= $h($errors['request']) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Private checkbox -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_private"
                                        name="is_private"
                                        value="1"
                                        <?= !empty($old['is_private']) ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label" for="is_private">
                                        <i class="bi bi-lock-fill me-1" style="color:var(--accent);"></i>
                                        Keep my request private (only visible to pastoral staff)
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-gold w-100 rounded-pill fw-semibold py-3">
                                <i class="bi bi-heart me-2"></i>Submit Prayer Request
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
