<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Secure file upload handler.
 *
 * Validates MIME type (via finfo), extension whitelist, and file size before
 * moving the uploaded file to the configured storage directory. Filenames are
 * replaced with a UUID-style hex string to prevent path traversal attacks.
 */
class FileUploader
{
    /**
     * Upload type configurations.
     *
     * Each key maps to an array with:
     *   - mime_types : list of allowed MIME types (verified via finfo_file)
     *   - extensions : list of allowed file extensions (lower-case, no dot)
     *   - max_size   : maximum file size in bytes
     *
     * @var array<string, array{mime_types: string[], extensions: string[], max_size: int}>
     */
    private const TYPES = [
        'sermon_audio' => [
            'mime_types' => ['audio/mpeg', 'audio/mp4', 'audio/x-m4a'],
            'extensions' => ['mp3', 'm4a'],
            'max_size'   => 52428800, // 50 MB
        ],
        'gallery_image' => [
            'mime_types' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            'extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size'   => 10485760, // 10 MB
        ],
        'logo' => [
            'mime_types' => ['image/jpeg', 'image/png', 'image/webp'],
            'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
            'max_size'   => 5242880, // 5 MB
        ],
    ];

    /**
     * Upload a file and return its relative path.
     *
     * @param  array{
     *     name: string,
     *     tmp_name: string,
     *     size: int,
     *     error: int,
     *     type: string
     * } $file  Entry from $_FILES (single file, not multi-upload).
     * @param  string $type  One of the keys defined in TYPES ('sermon_audio', 'gallery_image', 'logo').
     * @return string        Relative path in the form "uploads/{type}/{filename}".
     *
     * @throws \RuntimeException If the upload fails any validation check or cannot be moved.
     */
    public function upload(array $file, string $type): string
    {
        // 1. Verify the upload type is supported.
        if (!array_key_exists($type, self::TYPES)) {
            throw new \RuntimeException(
                "Unknown upload type '{$type}'. Allowed types: " . implode(', ', array_keys(self::TYPES)) . '.'
            );
        }

        $config = self::TYPES[$type];

        // 2. Check for PHP upload errors.
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException(
                "File upload failed with error code {$file['error']}."
            );
        }

        // 3. Validate file size.
        if (!$this->validateSize((int) $file['size'], $config['max_size'])) {
            $maxMb = number_format($config['max_size'] / 1048576, 0);
            throw new \RuntimeException(
                "File size exceeds the maximum allowed size of {$maxMb} MB for type '{$type}'."
            );
        }

        // 4. Validate MIME type using finfo (not the client-supplied type).
        if (!$this->validateMime($file['tmp_name'], $config['mime_types'])) {
            throw new \RuntimeException(
                "Invalid MIME type for upload type '{$type}'. " .
                'Allowed MIME types: ' . implode(', ', $config['mime_types']) . '.'
            );
        }

        // 5. Validate extension from the original filename.
        $originalName = $file['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($ext === '' || !in_array($ext, $config['extensions'], true)) {
            throw new \RuntimeException(
                "Invalid file extension '.{$ext}' for upload type '{$type}'. " .
                'Allowed extensions: ' . implode(', ', $config['extensions']) . '.'
            );
        }

        // 6. Generate a UUID-style filename to prevent path traversal.
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;

        // 7. Build the destination path and move the file.
        $destDir  = UPLOAD_DIR . $type . DIRECTORY_SEPARATOR;
        $destPath = $destDir . $filename;

        if (!is_dir($destDir)) {
            if (!mkdir($destDir, 0755, true)) {
                throw new \RuntimeException(
                    "Failed to create upload directory '{$destDir}'."
                );
            }
        }

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            throw new \RuntimeException(
                "Failed to move uploaded file to '{$destPath}'."
            );
        }

        // 8. Return the relative path used for storage in the database.
        return 'uploads/' . $type . '/' . $filename;
    }

    /**
     * Validate the MIME type of a file using PHP's finfo extension.
     *
     * @param  string   $tmpPath  Absolute path to the temporary upload file.
     * @param  string[] $allowed  List of allowed MIME type strings.
     * @return bool               True if the detected MIME type is in the allowed list.
     */
    private function validateMime(string $tmpPath, array $allowed): bool
    {
        // Try finfo first (preferred), fall back to mime_content_type()
        if (function_exists('finfo_open')) {
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $tmpPath);
            finfo_close($finfo);
        } elseif (function_exists('mime_content_type')) {
            $mimeType = mime_content_type($tmpPath);
        } else {
            // Last resort: trust the extension (already validated separately)
            return true;
        }

        if ($mimeType === false) {
            return false;
        }

        return in_array($mimeType, $allowed, true);
    }

    /**
     * Validate that a file's size does not exceed the configured maximum.
     *
     * @param  int  $size      Actual file size in bytes.
     * @param  int  $maxBytes  Maximum allowed size in bytes.
     * @return bool            True if the size is within the allowed limit.
     */
    private function validateSize(int $size, int $maxBytes): bool
    {
        return $size <= $maxBytes;
    }
}
