<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    /**
     * Render a view template inside a layout.
     *
     * @param string $view   Relative view path under app/Views/ (e.g. 'public/home')
     * @param array  $data   Variables to extract into the view's scope
     * @param string $layout Layout name under app/Views/layouts/ (default: 'public')
     */
    public static function render(string $view, array $data = [], string $layout = 'public'): void
    {
        $basePath = dirname(__DIR__, 2);

        // Extract data variables into local scope
        extract($data, EXTR_SKIP);

        // Capture the view template output
        ob_start();
        require $basePath . '/app/Views/' . $view . '.php';
        $content = ob_get_clean();

        // Include the layout, which uses $content to inject the view output
        require $basePath . '/app/Views/layouts/' . $layout . '.php';
    }

    /**
     * Escape a string for safe HTML output.
     *
     * @param string $value Raw string to escape
     * @return string       HTML-escaped string
     */
    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Render a partial view template.
     *
     * @param string $partial Partial name under app/Views/partials/ (e.g. 'flash')
     * @param array  $data    Variables to extract into the partial's scope
     */
    public static function partial(string $partial, array $data = []): void
    {
        $basePath = dirname(__DIR__, 2);

        extract($data, EXTR_SKIP);

        require $basePath . '/app/Views/partials/' . $partial . '.php';
    }
}
