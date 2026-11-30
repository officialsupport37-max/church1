<?php
declare(strict_types=1);

/**
 * Admin Gallery add form.
 *
 * @var array $errors  Validation errors keyed by field name
 */

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 fw-bold">Add Gallery Item</h1>
    <a href="/admin/gallery" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to Gallery
    </a>
</div>

<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-danger"><?= $e($errors['general']) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" id="galleryTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active"
                        id="image-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#image-panel"
                        type="button"
                        role="tab"
                        aria-controls="image-panel"
                        aria-selected="true">
                    <i class="bi bi-image me-1" aria-hidden="true"></i>Image Upload
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                        id="video-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#video-panel"
                        type="button"
                        role="tab"
                        aria-controls="video-panel"
                        aria-selected="false">
                    <i class="bi bi-play-circle me-1" aria-hidden="true"></i>Video Embed
                </button>
            </li>
        </ul>

        <div class="tab-content" id="galleryTabContent">

            <!-- Image Upload Tab -->
            <div class="tab-pane fade show active" id="image-panel" role="tabpanel" aria-labelledby="image-tab">
                <form method="POST" action="/admin/gallery" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

                    <div class="mb-3">
                        <label for="image" class="form-label fw-semibold">
                            Image File <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input type="file"
                               id="image"
                               name="image"
                               class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>"
                               accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp"
                               required>
                        <div class="form-text">Accepted: JPG, PNG, GIF, WebP — max 10 MB.</div>
                        <?php if (isset($errors['image'])): ?>
                            <div class="invalid-feedback"><?= $e($errors['image']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="caption_image" class="form-label fw-semibold">Caption</label>
                        <input type="text"
                               id="caption_image"
                               name="caption"
                               class="form-control"
                               maxlength="255"
                               placeholder="Optional caption for this image">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1" aria-hidden="true"></i>Upload Image
                    </button>
                </form>
            </div>

            <!-- Video Embed Tab -->
            <div class="tab-pane fade" id="video-panel" role="tabpanel" aria-labelledby="video-tab">
                <form method="POST" action="/admin/gallery" novalidate>
                    <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">

                    <div class="mb-3">
                        <label for="embed_url" class="form-label fw-semibold">
                            Video Embed URL <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input type="url"
                               id="embed_url"
                               name="embed_url"
                               class="form-control"
                               placeholder="https://www.youtube.com/embed/..."
                               required>
                        <div class="form-text">Use the embed URL from YouTube or Vimeo.</div>
                    </div>

                    <div class="mb-4">
                        <label for="caption_video" class="form-label fw-semibold">Caption</label>
                        <input type="text"
                               id="caption_video"
                               name="caption"
                               class="form-control"
                               maxlength="255"
                               placeholder="Optional caption for this video">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-link-45deg me-1" aria-hidden="true"></i>Save Video
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
