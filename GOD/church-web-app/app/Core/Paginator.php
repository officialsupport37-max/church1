<?php

declare(strict_types=1);

namespace App\Core;

class Paginator
{
    private int $totalItems;
    private int $perPage;
    private int $currentPage;

    public function __construct(int $totalItems, int $perPage, int $currentPage)
    {
        $this->totalItems  = $totalItems;
        $this->perPage     = $perPage;
        $this->currentPage = max(1, $currentPage);
    }

    /**
     * Returns the SQL offset for the current page.
     */
    public function offset(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    /**
     * Returns the total number of pages (minimum 1).
     */
    public function totalPages(): int
    {
        if ($this->totalItems === 0) {
            return 1;
        }

        return (int) ceil($this->totalItems / $this->perPage);
    }

    /**
     * Returns true if there is a previous page.
     */
    public function hasPrev(): bool
    {
        return $this->currentPage > 1;
    }

    /**
     * Returns true if there is a next page.
     */
    public function hasNext(): bool
    {
        return $this->currentPage < $this->totalPages();
    }

    /**
     * Renders Bootstrap 5 pagination HTML.
     *
     * Each page link appends ?page=N to $baseUrl.
     * The active page gets the `active` class.
     * Disabled prev/next links get the `disabled` class.
     */
    public function links(string $baseUrl): string
    {
        $total   = $this->totalPages();
        $current = $this->currentPage;

        // Strip any existing ?page= query parameter from the base URL so we
        // can append a clean ?page=N ourselves.
        $baseUrl = preg_replace('/([?&])page=\d+(&|$)/', '$1', $baseUrl);
        $baseUrl = rtrim($baseUrl, '?&');

        $separator = str_contains($baseUrl, '?') ? '&' : '?';

        $html  = '<nav aria-label="Page navigation">' . "\n";
        $html .= '  <ul class="pagination">' . "\n";

        // Previous button
        if ($this->hasPrev()) {
            $prevUrl = $baseUrl . $separator . 'page=' . ($current - 1);
            $html .= '    <li class="page-item">'
                   . '<a class="page-link" href="' . htmlspecialchars($prevUrl, ENT_QUOTES, 'UTF-8') . '">'
                   . '&laquo; Previous'
                   . '</a></li>' . "\n";
        } else {
            $html .= '    <li class="page-item disabled">'
                   . '<span class="page-link">&laquo; Previous</span>'
                   . '</li>' . "\n";
        }

        // Numbered page links
        for ($page = 1; $page <= $total; $page++) {
            $pageUrl = $baseUrl . $separator . 'page=' . $page;

            if ($page === $current) {
                $html .= '    <li class="page-item active" aria-current="page">'
                       . '<span class="page-link">' . $page . '</span>'
                       . '</li>' . "\n";
            } else {
                $html .= '    <li class="page-item">'
                       . '<a class="page-link" href="' . htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') . '">'
                       . $page
                       . '</a></li>' . "\n";
            }
        }

        // Next button
        if ($this->hasNext()) {
            $nextUrl = $baseUrl . $separator . 'page=' . ($current + 1);
            $html .= '    <li class="page-item">'
                   . '<a class="page-link" href="' . htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') . '">'
                   . 'Next &raquo;'
                   . '</a></li>' . "\n";
        } else {
            $html .= '    <li class="page-item disabled">'
                   . '<span class="page-link">Next &raquo;</span>'
                   . '</li>' . "\n";
        }

        $html .= '  </ul>' . "\n";
        $html .= '</nav>' . "\n";

        return $html;
    }
}
