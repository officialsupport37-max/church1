<?php declare(strict_types=1);
/**
 * View: public/search
 * Variables: $q (string), $results (array), $error (string), $settings (array)
 */

$qSafe = htmlspecialchars($q, ENT_QUOTES, 'UTF-8');

$hasResults = !empty($results) && (
    !empty($results['sermons'])       ||
    !empty($results['events'])        ||
    !empty($results['blog'])          ||
    !empty($results['announcements'])
);
?>

<!-- PAGE HEADER -->
<section class="py-5 bg-theme-secondary" aria-labelledby="search-heading">
    <div class="container-xl text-center">
        <h1 id="search-heading" class="fw-bold">Search</h1>
    </div>
</section>

<!-- SEARCH FORM -->
<section class="py-4 border-bottom" aria-label="Search form">
    <div class="container-xl">
        <form method="GET" action="/search" role="search" aria-label="Site search">
            <div class="row g-2 justify-content-center">
                <div class="col-12 col-md-7">
                    <label for="search-input" class="visually-hidden">Search the site</label>
                    <input
                        type="search"
                        id="search-input"
                        name="q"
                        class="form-control form-control-lg"
                        placeholder="Search sermons, events, blog..."
                        value="<?= $qSafe ?>"
                        maxlength="200"
                        autofocus
                        aria-label="Search query"
                    >
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-search me-1" aria-hidden="true"></i>Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- RESULTS -->
<section class="py-5" aria-label="Search results">
    <div class="container-xl">

        <?php if ($error): ?>
            <div class="alert alert-warning" role="alert">
                <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php elseif ($q !== '' && mb_strlen($q) >= 2 && !$hasResults): ?>
            <p class="text-center text-muted py-4">
                No results found for &ldquo;<?= $qSafe ?>&rdquo;.
            </p>
        <?php elseif ($hasResults): ?>

            <!-- Sermons -->
            <?php if (!empty($results['sermons'])): ?>
                <h2 class="h4 fw-bold mb-3">
                    <i class="bi bi-mic me-2" aria-hidden="true"></i>Sermons
                </h2>
                <ul class="list-group mb-5">
                    <?php foreach ($results['sermons'] as $item): ?>
                        <li class="list-group-item">
                            <a href="/sermons/<?= htmlspecialchars($item['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               class="fw-semibold text-decoration-none">
                                <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php if (!empty($item['preacher'])): ?>
                                <span class="text-muted small ms-2">
                                    &mdash; <?= htmlspecialchars($item['preacher'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Events -->
            <?php if (!empty($results['events'])): ?>
                <h2 class="h4 fw-bold mb-3">
                    <i class="bi bi-calendar-event me-2" aria-hidden="true"></i>Events
                </h2>
                <ul class="list-group mb-5">
                    <?php foreach ($results['events'] as $item): ?>
                        <li class="list-group-item">
                            <a href="/events/<?= htmlspecialchars($item['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               class="fw-semibold text-decoration-none">
                                <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php if (!empty($item['event_date'])): ?>
                                <span class="text-muted small ms-2">
                                    &mdash; <time datetime="<?= htmlspecialchars($item['event_date'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($item['event_date'], ENT_QUOTES, 'UTF-8') ?>
                                    </time>
                                </span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Blog -->
            <?php if (!empty($results['blog'])): ?>
                <h2 class="h4 fw-bold mb-3">
                    <i class="bi bi-journal-text me-2" aria-hidden="true"></i>Blog
                </h2>
                <ul class="list-group mb-5">
                    <?php foreach ($results['blog'] as $item): ?>
                        <li class="list-group-item">
                            <a href="/blog/<?= htmlspecialchars($item['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               class="fw-semibold text-decoration-none">
                                <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php if (!empty($item['content'])): ?>
                                <p class="text-muted small mb-0 mt-1">
                                    <?= htmlspecialchars(mb_substr($item['content'], 0, 120), ENT_QUOTES, 'UTF-8') ?>
                                    <?= mb_strlen($item['content']) > 120 ? '&hellip;' : '' ?>
                                </p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Announcements -->
            <?php if (!empty($results['announcements'])): ?>
                <h2 class="h4 fw-bold mb-3">
                    <i class="bi bi-megaphone me-2" aria-hidden="true"></i>Announcements
                </h2>
                <ul class="list-group mb-5">
                    <?php foreach ($results['announcements'] as $item): ?>
                        <li class="list-group-item">
                            <span class="fw-semibold">
                                <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php if (!empty($item['body'])): ?>
                                <p class="text-muted small mb-0 mt-1">
                                    <?= htmlspecialchars(mb_substr($item['body'], 0, 120), ENT_QUOTES, 'UTF-8') ?>
                                    <?= mb_strlen($item['body']) > 120 ? '&hellip;' : '' ?>
                                </p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</section>
