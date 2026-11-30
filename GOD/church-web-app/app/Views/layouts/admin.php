<?php

declare(strict_types=1);

/**
 * Admin panel layout.
 *
 * Expected variables injected by View::render():
 *   @var string $content       Rendered view HTML to inject into <main>
 *   @var int    $unreadCount   Count of unread contact messages (default 0)
 *   @var string $adminUsername Logged-in admin username from $_SESSION['admin_username']
 */

$unreadCount   = (int) ($unreadCount ?? 0);
$adminUsername = htmlspecialchars(
    (string) ($adminUsername ?? ($_SESSION['admin_username'] ?? 'Admin')),
    ENT_QUOTES,
    'UTF-8'
);

// CSRF token for the logout form.
$csrfToken = htmlspecialchars(\App\Core\CsrfGuard::generateToken(), ENT_QUOTES, 'UTF-8');

// Determine the current URI path for active-link highlighting.
$currentPath = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $csrfToken ?>">
    <title>Admin Panel</title>

    <!-- Bootstrap 5 CSS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        crossorigin="anonymous"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Custom application styles -->
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/admin.css">

    <style>
        /* ---------------------------------------------------------------
           Sidebar layout — inline baseline so the panel works even before
           admin.css is populated.
        --------------------------------------------------------------- */
        #admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            z-index: 1030;
        }

        #admin-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #admin-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Collapse sidebar on small screens */
        @media (max-width: 767.98px) {
            #admin-sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            #admin-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-light">

<!-- =====================================================================
     SIDEBAR
     ===================================================================== -->
<nav
    id="admin-sidebar"
    class="d-flex flex-column bg-dark text-white py-3"
    aria-label="Admin navigation"
>
    <!-- Brand -->
    <a
        href="/admin"
        class="text-white text-decoration-none px-3 mb-4 d-flex align-items-center gap-2"
        aria-label="Admin home"
    >
        <i class="bi bi-church fs-4" aria-hidden="true"></i>
        <span class="fw-bold fs-5">Church Admin</span>
    </a>

    <!-- Nav links -->
    <ul class="nav nav-pills flex-column mb-auto px-2" role="list">

        <!-- Dashboard -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin"
                class="nav-link text-white d-flex align-items-center gap-2<?= ($currentPath === '/admin') ? ' active' : '' ?>"
                aria-current="<?= ($currentPath === '/admin') ? 'page' : 'false' ?>"
            >
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                Dashboard
            </a>
        </li>

        <!-- Sermons -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/sermons"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/sermons')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/sermons')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-mic-fill" aria-hidden="true"></i>
                Sermons
            </a>
        </li>

        <!-- Events -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/events"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/events')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/events')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-calendar-event-fill" aria-hidden="true"></i>
                Events
            </a>
        </li>

        <!-- Announcements -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/announcements"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/announcements')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/announcements')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-megaphone-fill" aria-hidden="true"></i>
                Announcements
            </a>
        </li>

        <!-- Gallery -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/gallery"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/gallery')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/gallery')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-images" aria-hidden="true"></i>
                Gallery
            </a>
        </li>

        <!-- Blog -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/blog"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/blog')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/blog')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                Blog
            </a>
        </li>

        <!-- Messages (with unread badge) -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/messages"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/messages')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/messages')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                Messages
                <?php if ($unreadCount > 0): ?>
                    <span
                        class="badge bg-danger ms-auto"
                        aria-label="<?= $unreadCount ?> unread message<?= $unreadCount !== 1 ? 's' : '' ?>"
                    >
                        <?= $unreadCount ?>
                    </span>
                <?php endif; ?>
            </a>
        </li>

        <!-- Prayer Requests -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/prayer-requests"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/prayer-requests')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/prayer-requests')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-heart-pulse-fill" aria-hidden="true"></i>
                Prayer Requests
            </a>
        </li>

        <!-- Donations -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/donations"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/donations')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/donations')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-heart-fill" aria-hidden="true"></i>
                Donations
            </a>
        </li>

        <!-- Settings -->
        <li class="nav-item" role="listitem">
            <a
                href="/admin/settings"
                class="nav-link text-white d-flex align-items-center gap-2<?= (str_starts_with($currentPath, '/admin/settings')) ? ' active' : '' ?>"
                aria-current="<?= (str_starts_with($currentPath, '/admin/settings')) ? 'page' : 'false' ?>"
            >
                <i class="bi bi-gear-fill" aria-hidden="true"></i>
                Settings
            </a>
        </li>

    </ul>
</nav>

<!-- =====================================================================
     MAIN WRAPPER (topbar + content)
     ===================================================================== -->
<div id="admin-wrapper">

    <!-- -----------------------------------------------------------------
         TOPBAR
    ------------------------------------------------------------------ -->
    <header
        id="admin-topbar"
        class="navbar navbar-light bg-white border-bottom shadow-sm px-4"
        aria-label="Admin topbar"
    >
        <span class="navbar-text text-muted small">
            <i class="bi bi-person-circle me-1" aria-hidden="true"></i>
            <?= $adminUsername ?>
        </span>

        <!-- Logout form (POST to prevent CSRF-free logout via GET) -->
        <form
            method="POST"
            action="/admin/logout"
            class="mb-0"
            onsubmit="return confirm('Are you sure you want to log out?');"
        >
            <input type="hidden" name="_csrf_token" value="<?= $csrfToken ?>">
            <button
                type="submit"
                class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1"
            >
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                Logout
            </button>
        </form>
    </header>

    <!-- -----------------------------------------------------------------
         CONTENT AREA
    ------------------------------------------------------------------ -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4" id="admin-content">
        <?= $content ?>
    </main>

</div><!-- /#admin-wrapper -->

<!-- =====================================================================
     SCRIPTS
     ===================================================================== -->

<!-- Bootstrap 5 JS bundle (includes Popper) -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"
></script>

<!-- Custom application scripts -->
<script src="/assets/js/app.js"></script>
<script src="/assets/js/admin.js"></script>

</body>
</html>
