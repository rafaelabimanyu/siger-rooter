<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class MediaOptimizer
{
    private const MAX_DIMENSION = 6000;

    private const MAX_RESIZED_SIDE = 1920;

    private const MAX_DECODE_MEMORY_BYTES = 209715200;

    /**
     * @var array<string, string>
     */
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validate, optionally normalize/resize to WebP, and store an uploaded image on the public disk.
     *
     * @return array{path: string, width: int, height: int}
     */
    public function storeImage(UploadedFile $file, string $directory): array
    {
        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_file($realPath)) {
            throw new InvalidArgumentException('Berkas gambar tidak dapat dibaca.');
        }

        $mime = $this->detectMime($file, $realPath);

        if (! array_key_exists($mime, self::ALLOWED_MIMES)) {
            throw new InvalidArgumentException('Format gambar harus JPG, PNG, atau WebP.');
        }

        $imageInfo = @getimagesize($realPath);

        if ($imageInfo === false) {
            throw new InvalidArgumentException('Dimensi berkas gambar tidak valid.');
        }

        [$width, $height] = [$imageInfo[0], $imageInfo[1]];

        if ($width < 1 || $height < 1 || $width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
            throw new InvalidArgumentException('Dimensi gambar melebihi batas maksimal 6000 piksel.');
        }

        $estimatedBytes = $width * $height * 4 * 1.8;

        if ($estimatedBytes > self::MAX_DECODE_MEMORY_BYTES) {
            throw new InvalidArgumentException('Ukuran piksel gambar terlalu besar untuk diproses (maks sekitar 28 MP).');
        }

        $cleanDir = trim($directory, '/');
        $disk = Storage::disk('public');

        if (! extension_loaded('gd')) {
            $extension = self::ALLOWED_MIMES[$mime];
            $filename = Str::uuid()->toString().'.'.$extension;
            $storedPath = $disk->putFileAs($cleanDir, $file, $filename);

            return [
                'path' => (string) $storedPath,
                'width' => $width,
                'height' => $height,
            ];
        }

        $this->ensureDecodeMemory((int) $estimatedBytes);

        $image = $this->createGdResource($realPath, $mime);

        if ($image === null) {
            throw new InvalidArgumentException('Gagal mendekode berkas gambar.');
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            [$image, $width, $height] = $this->orientJpeg($image, $realPath, $width, $height);
        }

        [$targetWidth, $targetHeight] = $this->targetDimensions($width, $height);

        if ($targetWidth !== $width || $targetHeight !== $height) {
            $resized = imagecreatetruecolor($targetWidth, $targetHeight);

            if ($resized === false) {
                throw new InvalidArgumentException('Gagal menyiapkan kanvas gambar.');
            }

            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefill($resized, 0, 0, $transparent);

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
            $image = $resized;
            $width = $targetWidth;
            $height = $targetHeight;
        }

        if (function_exists('imagepalettetotruecolor') && ! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        [$binary, $extension] = $this->encodeGdResource($image, $mime);

        if ($binary === '') {
            throw new InvalidArgumentException('Gagal mengompresi berkas gambar.');
        }

        $path = $cleanDir.'/'.Str::uuid()->toString().'.'.$extension;
        $disk->put($path, $binary);

        return [
            'path' => $path,
            'width' => $width,
            'height' => $height,
        ];
    }

    public function deleteAfterCommit(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $cleanPath = ltrim($path, '/');

        DB::afterCommit(function () use ($cleanPath): void {
            Storage::disk('public')->delete($cleanPath);
        });
    }

    private function detectMime(UploadedFile $file, string $realPath): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($finfo !== false) {
                $detected = finfo_file($finfo, $realPath);

                if (is_string($detected) && $detected !== '') {
                    return $detected;
                }
            }
        }

        return (string) $file->getMimeType();
    }

    private function ensureDecodeMemory(int $estimatedBytes): void
    {
        $limit = trim((string) ini_get('memory_limit'));

        if ($limit === '' || $limit === '-1') {
            return;
        }

        $currentBytes = $this->parseIniBytes($limit);
        $neededBytes = $estimatedBytes + (64 * 1024 * 1024);

        if ($currentBytes > 0 && $currentBytes < $neededBytes && $neededBytes <= (320 * 1024 * 1024)) {
            @ini_set('memory_limit', '320M');
        }
    }

    private function parseIniBytes(string $value): int
    {
        $unit = strtolower(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => $number,
        };
    }

    private function createGdResource(string $realPath, string $mime): ?\GdImage
    {
        $resource = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
            default => false,
        };

        return $resource instanceof \GdImage ? $resource : null;
    }

    /**
     * @return array{0: \GdImage, 1: int, 2: int}
     */
    private function orientJpeg(\GdImage $image, string $realPath, int $width, int $height): array
    {
        $exif = @exif_read_data($realPath);

        if (! is_array($exif) || ! isset($exif['Orientation'])) {
            return [$image, $width, $height];
        }

        $angle = match ((int) $exif['Orientation']) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return [$image, $width, $height];
        }

        $rotated = imagerotate($image, $angle, 0);

        if (! $rotated instanceof \GdImage) {
            return [$image, $width, $height];
        }

        return [$rotated, imagesx($rotated), imagesy($rotated)];
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function targetDimensions(int $width, int $height): array
    {
        $longest = max($width, $height);

        if ($longest <= self::MAX_RESIZED_SIDE) {
            return [$width, $height];
        }

        $ratio = self::MAX_RESIZED_SIDE / $longest;

        return [
            max(1, (int) round($width * $ratio)),
            max(1, (int) round($height * $ratio)),
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function encodeGdResource(\GdImage $image, string $fallbackMime): array
    {
        if (function_exists('imagewebp')) {
            ob_start();
            $ok = @imagewebp($image, null, 82);
            $binary = (string) ob_get_clean();

            if ($ok && $binary !== '') {
                return [$binary, 'webp'];
            }
        }

        ob_start();

        if ($fallbackMime === 'image/png') {
            imagepng($image, null, 6);
            $binary = (string) ob_get_clean();

            return [$binary, 'png'];
        }

        imagejpeg($image, null, 85);
        $binary = (string) ob_get_clean();

        return [$binary, 'jpg'];
    }
}
