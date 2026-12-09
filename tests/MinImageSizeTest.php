<?php

namespace Modules\Sviat\ProductImagesImporter;

use Okay\Modules\Sviat\ProductImagesImporter\Backend\Helpers\ProductImagesImportHelper as H;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\DataProvider;

require_once __DIR__ . '/ImportFixture.php';

/** Мінімальний розмір фото: обидві сторони не менші за вибране значення, 0 вимикає перевірку. */
#[AllowMockObjectsWithoutExpectations]
class MinImageSizeTest extends ImportFixture
{
    private static function jpeg(int $width, int $height): string
    {
        $im = imagecreatetruecolor($width, $height);
        ob_start();
        imagejpeg($im);

        return (string) ob_get_clean();
    }

    public function testTooSmallImageIsRejectedWithItsSize(): void
    {
        $result = $this->import([$this->zip(['A.jpg' => self::jpeg(400, 300)])], H::ATTACH_NONE, H::EXISTING_FILES_SKIP, minImageSize: 500);

        self::assertFileDoesNotExist($this->originals . 'A.jpg');
        self::assertSame(['rejected'], $this->operations());
        self::assertSame(['A.jpg: Фото замале: 400×300, потрібно від 500×500'], $result['errors']);
    }

    public function testOneShortSideIsEnoughToReject(): void
    {
        $this->import([$this->zip(['A.jpg' => self::jpeg(800, 499)])], H::ATTACH_NONE, H::EXISTING_FILES_SKIP, minImageSize: 500);

        self::assertSame(['rejected'], $this->operations());
    }

    public function testImageExactlyAtMinimumIsSaved(): void
    {
        $this->import([$this->zip(['A.jpg' => self::jpeg(500, 500)])], H::ATTACH_NONE, H::EXISTING_FILES_SKIP, minImageSize: 500);

        self::assertSame(['saved'], $this->operations());
        self::assertFileExists($this->originals . 'A.jpg');
    }

    public function testZeroDisablesTheCheck(): void
    {
        $this->import([$this->zip(['A.gif' => self::image(1)])], H::ATTACH_NONE, H::EXISTING_FILES_SKIP);

        self::assertSame(['saved'], $this->operations());
    }

    public function testTooSmallImageDoesNotOverwriteExistingFile(): void
    {
        file_put_contents($this->originals . 'A.jpg', self::image(1));

        $this->import([$this->zip(['A.jpg' => self::jpeg(300, 300)])], H::ATTACH_NONE, H::EXISTING_FILES_OVERWRITE, minImageSize: 500);

        self::assertSame(self::image(1), file_get_contents($this->originals . 'A.jpg'));
        self::assertSame(['rejected'], $this->operations());
    }

    /** @return iterable<string, array{mixed, int}> */
    public static function rawSizes(): iterable
    {
        yield 'listed preset' => ['500', 500];
        yield 'largest preset' => ['1500', 1500];
        yield 'off' => ['0', 0];
        yield 'not a preset' => ['450', 0];
        yield 'text' => ['abc', 0];
        yield 'missing' => [null, 0];
    }

    #[DataProvider('rawSizes')]
    public function testOnlyPresetSizesAreAccepted(mixed $raw, int $expected): void
    {
        self::assertSame($expected, H::sanitizeMinImageSize($raw));
    }
}
