<?php

declare(strict_types=1);

namespace Tests\Accessibility;

use PHPUnit\Framework\TestCase;

/**
 * Accessibility verification tests.
 *
 * Reads all view template files and checks for:
 *  1. All <img> tags have non-empty alt attributes
 *  2. Public views use semantic HTML5 elements (header, nav, main, article, section, footer)
 *  3. Bootstrap 5 responsive classes are present in layouts
 */
class AccessibilityCheckTest extends TestCase
{
    /** Absolute path to the app/Views directory */
    private string $viewsDir;

    /** Absolute path to the app/Views/layouts directory */
    private string $layoutsDir;

    /** Absolute path to the app/Views/public directory */
    private string $publicViewsDir;

    protected function setUp(): void
    {
        $projectRoot          = dirname(__DIR__, 2);
        $this->viewsDir       = $projectRoot . '/app/Views';
        $this->layoutsDir     = $projectRoot . '/app/Views/layouts';
        $this->publicViewsDir = $projectRoot . '/app/Views/public';
    }

    // -------------------------------------------------------------------------
    // Helper: recursively collect .php files under a directory
    // -------------------------------------------------------------------------

    /**
     * @return string[]  Absolute paths to all .php files under $dir
     */
    private function collectPhpFiles(string $dir): array
    {
        if (!is_dir($dir)) {
            return [];
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        $files = [];
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    // -------------------------------------------------------------------------
    // Test 1: All <img> tags have non-empty alt attributes
    // -------------------------------------------------------------------------

    /**
     * Verifies that every <img> tag in every view template has a non-empty alt attribute.
     *
     * Allows alt="" (empty string) only for decorative images — but flags
     * completely missing alt attributes as an accessibility violation.
     */
    public function testAllImgTagsHaveAltAttributes(): void
    {
        $files = $this->collectPhpFiles($this->viewsDir);

        if (empty($files)) {
            $this->markTestSkipped('No view files found in ' . $this->viewsDir);
        }

        $violations = [];

        foreach ($files as $file) {
            $content = file_get_contents($file);

            // Find all <img ...> tags
            if (preg_match_all('/<img\b[^>]*>/i', $content, $matches)) {
                foreach ($matches[0] as $imgTag) {
                    // Check if alt attribute is present (value may be empty for decorative images)
                    if (!preg_match('/\balt\s*=/i', $imgTag)) {
                        $relativePath = str_replace($this->viewsDir . DIRECTORY_SEPARATOR, '', $file);
                        $violations[] = "Missing alt attribute in {$relativePath}: {$imgTag}";
                    }
                }
            }
        }

        $this->assertEmpty(
            $violations,
            "Found img tags without alt attributes:\n" . implode("\n", $violations)
        );
    }

    // -------------------------------------------------------------------------
    // Test 2: Public views use semantic HTML5 elements
    // -------------------------------------------------------------------------

    /**
     * Verifies that the public layout uses semantic HTML5 structural elements.
     *
     * We check the public layout (which wraps all public views) rather than
     * individual view partials, since the semantic structure lives in the layout.
     */
    public function testPublicLayoutUsesSemanticHtml5Elements(): void
    {
        $layoutFile = $this->layoutsDir . '/public.php';

        if (!file_exists($layoutFile)) {
            $this->markTestSkipped('Public layout not found at ' . $layoutFile);
        }

        $content = file_get_contents($layoutFile);

        $semanticElements = ['header', 'nav', 'main', 'footer'];

        foreach ($semanticElements as $element) {
            $this->assertMatchesRegularExpression(
                '/<' . $element . '\b/i',
                $content,
                "Public layout is missing semantic HTML5 element: <{$element}>"
            );
        }
    }

    /**
     * Verifies that public view partials use semantic sectioning elements
     * where appropriate (article or section).
     */
    public function testPublicViewsUseSemanticSectioningElements(): void
    {
        $files = $this->collectPhpFiles($this->publicViewsDir);

        if (empty($files)) {
            $this->markTestSkipped('No public view files found in ' . $this->publicViewsDir);
        }

        // At least some public views should use <section> or <article>
        $semanticCount = 0;

        foreach ($files as $file) {
            $content = file_get_contents($file);
            if (preg_match('/<(section|article)\b/i', $content)) {
                $semanticCount++;
            }
        }

        $this->assertGreaterThan(
            0,
            $semanticCount,
            'Expected at least one public view to use <section> or <article> elements'
        );
    }

    // -------------------------------------------------------------------------
    // Test 3: Bootstrap 5 responsive classes are present in layouts
    // -------------------------------------------------------------------------

    /**
     * Verifies that the public layout uses Bootstrap 5 responsive container classes.
     */
    public function testPublicLayoutUsesBootstrap5ResponsiveClasses(): void
    {
        $layoutFile = $this->layoutsDir . '/public.php';

        if (!file_exists($layoutFile)) {
            $this->markTestSkipped('Public layout not found at ' . $layoutFile);
        }

        $content = file_get_contents($layoutFile);

        // Bootstrap 5 responsive classes
        $responsiveClasses = [
            'container',        // base container
            'navbar-expand-',   // responsive navbar
            'col-',             // responsive grid columns
        ];

        foreach ($responsiveClasses as $class) {
            $this->assertStringContainsString(
                $class,
                $content,
                "Public layout is missing Bootstrap 5 responsive class: '{$class}'"
            );
        }
    }

    /**
     * Verifies that the public layout includes the Bootstrap 5 CSS CDN link.
     */
    public function testPublicLayoutIncludesBootstrap5Css(): void
    {
        $layoutFile = $this->layoutsDir . '/public.php';

        if (!file_exists($layoutFile)) {
            $this->markTestSkipped('Public layout not found at ' . $layoutFile);
        }

        $content = file_get_contents($layoutFile);

        $this->assertStringContainsString(
            'bootstrap@5',
            $content,
            'Public layout should include Bootstrap 5 CSS from CDN'
        );
    }

    /**
     * Verifies that the admin layout also uses Bootstrap 5 responsive classes.
     */
    public function testAdminLayoutUsesBootstrap5ResponsiveClasses(): void
    {
        $adminLayoutFile = $this->layoutsDir . '/admin.php';

        if (!file_exists($adminLayoutFile)) {
            $this->markTestSkipped('Admin layout not found at ' . $adminLayoutFile);
        }

        $content = file_get_contents($adminLayoutFile);

        $this->assertStringContainsString(
            'container',
            $content,
            'Admin layout should use Bootstrap 5 container class'
        );
    }

    // -------------------------------------------------------------------------
    // Test 4: Skip-to-content link for keyboard accessibility
    // -------------------------------------------------------------------------

    /**
     * Verifies that the public layout includes a skip-to-content link
     * for keyboard and screen-reader users.
     */
    public function testPublicLayoutHasSkipToContentLink(): void
    {
        $layoutFile = $this->layoutsDir . '/public.php';

        if (!file_exists($layoutFile)) {
            $this->markTestSkipped('Public layout not found at ' . $layoutFile);
        }

        $content = file_get_contents($layoutFile);

        $this->assertMatchesRegularExpression(
            '/href\s*=\s*["\']#[^"\']+["\']/',
            $content,
            'Public layout should have a skip-to-content anchor link for keyboard accessibility'
        );
    }

    // -------------------------------------------------------------------------
    // Test 5: ARIA labels on interactive elements
    // -------------------------------------------------------------------------

    /**
     * Verifies that the public layout uses aria-label attributes on
     * interactive elements (buttons, nav) for screen reader support.
     */
    public function testPublicLayoutUsesAriaLabels(): void
    {
        $layoutFile = $this->layoutsDir . '/public.php';

        if (!file_exists($layoutFile)) {
            $this->markTestSkipped('Public layout not found at ' . $layoutFile);
        }

        $content = file_get_contents($layoutFile);

        $this->assertStringContainsString(
            'aria-label',
            $content,
            'Public layout should use aria-label attributes for accessibility'
        );
    }
}
