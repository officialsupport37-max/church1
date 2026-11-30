<?php
declare(strict_types=1);

/**
 * Admin Settings index view.
 *
 * @var array       $settings  Current site settings row (may be empty)
 * @var array       $errors    Validation errors keyed by field name
 * @var string|null $success   Non-null when settings were just saved
 */

$e   = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$val = static fn(string $key): string => htmlspecialchars((string) ($settings[$key] ?? ''), ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Site Settings</h1>
    <a href="/admin/settings/users/create" class="btn btn-outline-secondary">
        <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Add Admin User
    </a>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>Settings saved successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="/admin/settings" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

            <h2 class="h5 fw-semibold mb-3 border-bottom pb-2">Church Information</h2>

            <!-- Church Name -->
            <div class="mb-3">
                <label for="church_name" class="form-label fw-semibold">
                    Church Name <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <input type="text"
                       id="church_name"
                       name="church_name"
                       class="form-control <?= isset($errors['church_name']) ? 'is-invalid' : '' ?>"
                       value="<?= $val('church_name') ?>"
                       required
                       maxlength="255">
                <?php if (isset($errors['church_name'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['church_name']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Tagline -->
            <div class="mb-3">
                <label for="tagline" class="form-label fw-semibold">Tagline</label>
                <input type="text"
                       id="tagline"
                       name="tagline"
                       class="form-control"
                       value="<?= $val('tagline') ?>"
                       maxlength="255">
            </div>

            <!-- Logo Upload -->
            <div class="mb-4">
                <label for="logo" class="form-label fw-semibold">Church Logo (JPG, PNG, WebP — max 5 MB)</label>
                <?php if (!empty($settings['logo_path'])): ?>
                    <div class="mb-2">
                        <img src="/<?= $e((string) $settings['logo_path']) ?>"
                             alt="Current logo"
                             style="max-height:60px;max-width:200px;object-fit:contain;">
                        <span class="text-muted small ms-2">(upload a new file to replace)</span>
                    </div>
                <?php endif; ?>
                <input type="file"
                       id="logo"
                       name="logo"
                       class="form-control <?= isset($errors['logo']) ? 'is-invalid' : '' ?>"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <?php if (isset($errors['logo'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['logo']) ?></div>
                <?php endif; ?>
            </div>

            <h2 class="h5 fw-semibold mb-3 border-bottom pb-2">Contact Details</h2>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="contact_email" class="form-label fw-semibold">Contact Email</label>
                    <input type="email"
                           id="contact_email"
                           name="contact_email"
                           class="form-control"
                           value="<?= $val('contact_email') ?>"
                           maxlength="255">
                </div>
                <div class="col-sm-6">
                    <label for="contact_phone" class="form-label fw-semibold">Contact Phone</label>
                    <input type="tel"
                           id="contact_phone"
                           name="contact_phone"
                           class="form-control"
                           value="<?= $val('contact_phone') ?>"
                           maxlength="50">
                </div>
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label for="address" class="form-label fw-semibold">Address</label>
                <input type="text"
                       id="address"
                       name="address"
                       class="form-control"
                       value="<?= $val('address') ?>"
                       maxlength="500">
            </div>

            <!-- Maps Embed -->
            <div class="mb-4">
                <label for="maps_embed" class="form-label fw-semibold">Google Maps Embed Code</label>
                <textarea id="maps_embed"
                          name="maps_embed"
                          class="form-control"
                          rows="3"
                          placeholder="<iframe src=&quot;https://maps.google.com/...&quot;></iframe>"><?= $val('maps_embed') ?></textarea>
                <div class="form-text">Paste the full embed iframe code from Google Maps.</div>
            </div>

            <h2 class="h5 fw-semibold mb-3 border-bottom pb-2">About Us Content</h2>
            <div class="form-text mb-3">This content appears on the <strong>About Us</strong> page.</div>

            <div class="mb-3">
                <label for="history_text" class="form-label fw-semibold">Church History</label>
                <textarea id="history_text" name="history_text" class="form-control" rows="5"
                          placeholder="Tell the story of your church..."><?= $val('history_text') ?></textarea>
            </div>

            <div class="mb-3">
                <label for="mission_text" class="form-label fw-semibold">Mission Statement</label>
                <textarea id="mission_text" name="mission_text" class="form-control" rows="4"
                          placeholder="Our mission is..."><?= $val('mission_text') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="vision_text" class="form-label fw-semibold">Vision Statement</label>
                <textarea id="vision_text" name="vision_text" class="form-control" rows="4"
                          placeholder="Our vision is..."><?= $val('vision_text') ?></textarea>
            </div>

            <h2 class="h5 fw-semibold mb-3 border-bottom pb-2">Social Media</h2>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label for="facebook_url" class="form-label fw-semibold">
                        <i class="bi bi-facebook me-1" aria-hidden="true"></i>Facebook URL
                    </label>
                    <input type="url"
                           id="facebook_url"
                           name="facebook_url"
                           class="form-control"
                           value="<?= $val('facebook_url') ?>"
                           placeholder="https://facebook.com/...">
                </div>
                <div class="col-sm-6">
                    <label for="twitter_url" class="form-label fw-semibold">
                        <i class="bi bi-twitter-x me-1" aria-hidden="true"></i>Twitter / X URL
                    </label>
                    <input type="url"
                           id="twitter_url"
                           name="twitter_url"
                           class="form-control"
                           value="<?= $val('twitter_url') ?>"
                           placeholder="https://twitter.com/...">
                </div>
                <div class="col-sm-6">
                    <label for="instagram_url" class="form-label fw-semibold">
                        <i class="bi bi-instagram me-1" aria-hidden="true"></i>Instagram URL
                    </label>
                    <input type="url"
                           id="instagram_url"
                           name="instagram_url"
                           class="form-control"
                           value="<?= $val('instagram_url') ?>"
                           placeholder="https://instagram.com/...">
                </div>
                <div class="col-sm-6">
                    <label for="youtube_url" class="form-label fw-semibold">
                        <i class="bi bi-youtube me-1" aria-hidden="true"></i>YouTube URL
                    </label>
                    <input type="url"
                           id="youtube_url"
                           name="youtube_url"
                           class="form-control"
                           value="<?= $val('youtube_url') ?>"
                           placeholder="https://youtube.com/...">
                </div>
            </div>

            <h2 class="h5 fw-semibold mb-3 border-bottom pb-2">
                <i class="bi bi-broadcast me-2" aria-hidden="true"></i>Live Stream &amp; Online Meetings
            </h2>
            <div class="form-text mb-3">These URLs power the <strong>Watch Live</strong> page. Leave blank to hide a section.</div>

            <div class="mb-3">
                <label for="youtube_live_url" class="form-label fw-semibold">
                    <i class="bi bi-youtube me-1"></i>YouTube Live Embed URL
                </label>
                <input type="url" id="youtube_live_url" name="youtube_live_url" class="form-control"
                       value="<?= $val('youtube_live_url') ?>"
                       placeholder="https://www.youtube-nocookie.com/embed/LIVE_VIDEO_ID">
                <div class="form-text">Use <code>youtube-nocookie.com/embed/VIDEO_ID</code> — e.g. <code>https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ</code></div>
            </div>

            <div class="mb-3">
                <label for="youtube_live_description" class="form-label fw-semibold">YouTube Event Description</label>
                <textarea id="youtube_live_description" name="youtube_live_description" class="form-control" rows="2"
                          placeholder="e.g. Sunday Morning Service — Join us for worship and the Word"><?= $val('youtube_live_description') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="youtube_live_start" class="form-label fw-semibold">YouTube Event Start Date &amp; Time</label>
                <input type="datetime-local" id="youtube_live_start" name="youtube_live_start" class="form-control"
                       value="<?= $val('youtube_live_start') ?>">
                <div class="form-text">Used for the countdown timer. Leave blank if the event is already live.</div>
            </div>

            <div class="mb-3">
                <label for="tiktok_live_url" class="form-label fw-semibold">
                    <i class="bi bi-tiktok me-1"></i>TikTok Live URL
                </label>
                <input type="url" id="tiktok_live_url" name="tiktok_live_url" class="form-control"
                       value="<?= $val('tiktok_live_url') ?>"
                       placeholder="https://www.tiktok.com/@yourhandle/live">
            </div>

            <div class="mb-3">
                <label for="tiktok_live_description" class="form-label fw-semibold">TikTok Event Description</label>
                <textarea id="tiktok_live_description" name="tiktok_live_description" class="form-control" rows="2"
                          placeholder="e.g. Evening Prayer Service on TikTok"><?= $val('tiktok_live_description') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="tiktok_live_start" class="form-label fw-semibold">TikTok Event Start Date &amp; Time</label>
                <input type="datetime-local" id="tiktok_live_start" name="tiktok_live_start" class="form-control"
                       value="<?= $val('tiktok_live_start') ?>">
                <div class="form-text">Used for the countdown timer. Leave blank if already live.</div>
            </div>

            <div class="mb-3">
                <label for="google_meet_url" class="form-label fw-semibold">
                    <i class="bi bi-camera-video-fill me-1"></i>Google Meet Link (Online Prayer)
                </label>
                <input type="url" id="google_meet_url" name="google_meet_url" class="form-control"
                       value="<?= $val('google_meet_url') ?>"
                       placeholder="https://meet.google.com/xxx-xxxx-xxx">
            </div>

            <div class="mb-4">
                <label for="google_meet_passcode" class="form-label fw-semibold">
                    <i class="bi bi-shield-lock me-1"></i>Google Meet Passcode
                </label>
                <input type="text" id="google_meet_passcode" name="google_meet_passcode" class="form-control"
                       value="<?= $val('google_meet_passcode') ?>"
                       placeholder="e.g. PRAY2024" maxlength="50">
                <div class="form-text">This passcode is shown on the Live page. Share it privately with members who should attend.</div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-floppy me-1" aria-hidden="true"></i>Save Settings
            </button>
        </form>
    </div>
</div>
