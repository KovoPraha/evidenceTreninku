<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/includes/club_card_image.php';

final class ClubCardImageTest extends TestCase
{
    private const ID = '1234567890abcdef1234567890abcdef';
    private string $root;
    private string $file;

    protected function setUp(): void
    {
        $this->root = sys_get_temp_dir() . '/club-card-' . bin2hex(random_bytes(6));
        mkdir($this->root . '/uploads/shop-products', 0700, true);
        $this->file = $this->root . '/uploads/shop-products/' . self::ID . '.jpg';
        copy(dirname(__DIR__, 2) . '/assets/clubs/source-group.jpg', $this->file);
    }

    protected function tearDown(): void
    {
        $entries = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($entries as $entry) {
            $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        }
        rmdir($this->root);
    }

    public function testAspectRatioReuseAndRemoval(): void
    {
        $original = hash_file('sha256', $this->file);
        $preview = clubCardImage($this->root, self::ID);
        self::assertNotNull($preview);
        self::assertNotSame($this->file, $preview);
        self::assertSame([480, 320, IMAGETYPE_JPEG], array_slice(getimagesize($preview), 0, 3));
        self::assertLessThan(filesize($this->file), filesize($preview));
        self::assertSame($original, hash_file('sha256', $this->file));
        touch($preview, time() + 100);
        clearstatcache();
        $stamp = filemtime($preview);
        self::assertSame($preview, clubCardImage($this->root, self::ID));
        clearstatcache();
        self::assertSame($stamp, filemtime($preview));
        unlink($this->file);
        self::assertNull(clubCardImage($this->root, self::ID));
    }

    public function testOnlyPublicUploadIdentifiers(): void
    {
        foreach (['', '../' . self::ID, self::ID . '.jpg', self::ID . "\n", str_repeat('0', 32)] as $id) {
            self::assertNull(clubCardImage($this->root, $id));
        }
        self::assertDirectoryDoesNotExist($this->root . '/var');
    }

    public function testUnavailableCacheKeepsTheOriginal(): void
    {
        touch($this->root . '/var');
        self::assertSame($this->file, clubCardImage($this->root, self::ID));
    }

    public function testSmallFilesAreNotEnlarged(): void
    {
        $image = imagecreatetruecolor(140, 80);
        imagejpeg($image, $this->file);
        self::assertSame($this->file, clubCardImage($this->root, self::ID));
        self::assertDirectoryDoesNotExist($this->root . '/var');
    }
}
