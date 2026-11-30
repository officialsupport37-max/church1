<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Core\FileUploader;
use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for FileUploader.
 *
 * **Validates: Requirements — FileUploader rejects invalid uploads**
 */
class FileUploaderPropertyTest extends TestCase
{
    use TestTrait;

    private FileUploader $uploader;

    protected function setUp(): void
    {
        $this->uploader = new FileUploader();
    }

    /**
     * For any disallowed MIME type: upload() throws RuntimeException.
     */
    public function testDisallowedMimeTypeThrowsRuntimeException(): void
    {
        $disallowedMimes = [
            'text/plain',
            'application/pdf',
            'application/zip',
            'text/html',
            'application/javascript',
            'application/x-php',
        ];

        $this
            ->forAll(
                Generator\elements(...$disallowedMimes)
            )
            ->then(function (string $mime) {
                // Create a temp file with content that finfo will detect as text/plain
                $tmp = tempnam(sys_get_temp_dir(), 'prop_test_');
                file_put_contents($tmp, 'This is plain text content for MIME testing.');

                $file = [
                    'name'     => 'test.mp3',
                    'tmp_name' => $tmp,
                    'size'     => filesize($tmp),
                    'error'    => UPLOAD_ERR_OK,
                    'type'     => $mime,
                ];

                $threw = false;
                try {
                    $this->uploader->upload($file, 'sermon_audio');
                } catch (\RuntimeException $e) {
                    $threw = true;
                } finally {
                    @unlink($tmp);
                }

                $this->assertTrue($threw, "Expected RuntimeException for MIME type: {$mime}");
            });
    }

    /**
     * For any oversized file: upload() throws RuntimeException.
     */
    public function testOversizedFileThrowsRuntimeException(): void
    {
        $this
            ->forAll(
                Generator\choose(53 * 1024 * 1024, 100 * 1024 * 1024) // 53 MB to 100 MB
            )
            ->then(function (int $size) {
                $tmp = tempnam(sys_get_temp_dir(), 'prop_test_');
                file_put_contents($tmp, 'x');

                $file = [
                    'name'     => 'test.mp3',
                    'tmp_name' => $tmp,
                    'size'     => $size,
                    'error'    => UPLOAD_ERR_OK,
                    'type'     => 'audio/mpeg',
                ];

                $threw = false;
                try {
                    $this->uploader->upload($file, 'sermon_audio');
                } catch (\RuntimeException $e) {
                    $threw = true;
                } finally {
                    @unlink($tmp);
                }

                $this->assertTrue($threw, "Expected RuntimeException for oversized file ({$size} bytes)");
            });
    }
}
