<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\FileUploader;
use PHPUnit\Framework\TestCase;

class FileUploaderTest extends TestCase
{
    private FileUploader $uploader;

    protected function setUp(): void
    {
        $this->uploader = new FileUploader();
    }

    /**
     * Build a fake $_FILES-style array for testing.
     */
    private function makeFile(
        string $name,
        string $tmpName,
        int $size,
        int $error = UPLOAD_ERR_OK
    ): array {
        return [
            'name'     => $name,
            'tmp_name' => $tmpName,
            'size'     => $size,
            'error'    => $error,
            'type'     => 'application/octet-stream', // client-supplied type (ignored)
        ];
    }

    public function testRejectsDisallowedMimeType(): void
    {
        // Create a temp file with text/plain content (not an allowed audio MIME)
        $tmp = tempnam(sys_get_temp_dir(), 'test_');
        file_put_contents($tmp, 'This is plain text, not audio.');

        $file = $this->makeFile('test.mp3', $tmp, filesize($tmp));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/Invalid MIME type/i');

        try {
            $this->uploader->upload($file, 'sermon_audio');
        } finally {
            @unlink($tmp);
        }
    }

    public function testRejectsOversizedFile(): void
    {
        // Create a temp file and fake a size larger than the 50 MB limit
        $tmp = tempnam(sys_get_temp_dir(), 'test_');
        file_put_contents($tmp, 'x');

        $file = $this->makeFile('test.mp3', $tmp, 60 * 1024 * 1024); // 60 MB

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/exceeds the maximum/i');

        try {
            $this->uploader->upload($file, 'sermon_audio');
        } finally {
            @unlink($tmp);
        }
    }

    public function testRejectsInvalidExtension(): void
    {
        // Create a temp file; size is fine but extension is disallowed
        $tmp = tempnam(sys_get_temp_dir(), 'test_');
        file_put_contents($tmp, 'x');

        // Use a valid size but an extension not in the allowed list
        $file = $this->makeFile('malware.exe', $tmp, 100);

        $this->expectException(\RuntimeException::class);

        try {
            $this->uploader->upload($file, 'sermon_audio');
        } finally {
            @unlink($tmp);
        }
    }
}
