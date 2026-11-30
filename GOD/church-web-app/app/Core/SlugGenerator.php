<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * SlugGenerator — generates URL-friendly slugs from titles.
 *
 * Usage:
 *   $generator = new \App\Core\SlugGenerator();
 *   $slug = $generator->generate('Hello World!');           // 'hello-world'
 *   $slug = $generator->generateUnique('Hello', 'sermons'); // 'hello' or 'hello-2', etc.
 */
class SlugGenerator
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
     * Convert a title string into a URL-friendly slug.
     *
     * Steps:
     *  1. Transliterate Unicode characters to ASCII equivalents
     *  2. Convert to lowercase
     *  3. Replace spaces and non-alphanumeric characters with hyphens
     *  4. Collapse consecutive hyphens into a single hyphen
     *  5. Trim leading/trailing hyphens
     *  6. Return 'untitled' if the result is empty
     */
    public function generate(string $title): string
    {
        // Step 1 & 2: Transliterate Unicode to ASCII, then lowercase
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $title);

        if ($slug === false) {
            // Fallback if iconv fails
            $slug = mb_strtolower($title);
        } else {
            $slug = strtolower($slug);
        }

        // Step 3: Replace spaces and non-alphanumeric characters with hyphens
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

        // Step 4: Strip consecutive hyphens (replace --+ with -)
        $slug = preg_replace('/-{2,}/', '-', $slug);

        // Step 5: Trim leading/trailing hyphens
        $slug = trim($slug, '-');

        // Step 6: Return 'untitled' if result is empty
        if ($slug === '' || $slug === null) {
            return 'untitled';
        }

        return $slug;
    }

    /**
     * Generate a slug that is guaranteed to be unique within a given table column.
     *
     * Generates a base slug from the title, then checks the specified table/column
     * for an existing match. If found, appends -2, -3, etc. until a unique value
     * is found.
     *
     * Table and column names are sanitized to prevent SQL injection via identifier
     * injection (only alphanumeric characters and underscores are allowed).
     *
     * @param string $title   The title to slugify.
     * @param string $table   The database table to check for uniqueness.
     * @param string $column  The column in the table that holds the slug (default: 'slug').
     * @return string         A unique slug value.
     */
    public function generateUnique(string $title, string $table, string $column = 'slug'): string
    {
        // Sanitize table and column names to prevent identifier injection
        $safeTable  = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $safeColumn = preg_replace('/[^a-zA-Z0-9_]/', '', $column);

        $baseSlug = $this->generate($title);

        // Check if the base slug already exists
        if (!$this->slugExists($baseSlug, $safeTable, $safeColumn)) {
            return $baseSlug;
        }

        // Try appending -2, -3, etc. until a unique slug is found
        $counter = 2;
        do {
            $candidate = $baseSlug . '-' . $counter;
            $counter++;
        } while ($this->slugExists($candidate, $safeTable, $safeColumn));

        return $candidate;
    }

    /**
     * Check whether a slug value already exists in the given table/column.
     */
    private function slugExists(string $slug, string $table, string $column): bool
    {
        $sql  = "SELECT COUNT(*) FROM {$table} WHERE {$column} = :slug";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':slug' => $slug]);

        return (int) $stmt->fetchColumn() > 0;
    }
}
