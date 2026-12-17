<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class SecureImageService
{
    public const MAX_DIMENSION = 5000;

    public const WEBP_QUALITY = 80;

    /**
     * Subfolder disk public yang diizinkan untuk penyimpanan dan penghapusan gambar.
     *
     * @var list<string>
     */
    private const ALLOWED_DIRECTORIES = [
        'projects',
        'services',
        'reviews',
        'settings',
    ];

    /**
     * MIME gambar yang diizinkan setelah inspeksi konten biner.
     *
     * @var array<string, int>
     */
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => IMAGETYPE_JPEG,
        'image/png' => IMAGETYPE_PNG,
        'image/webp' => IMAGETYPE_WEBP,
    ];

    /**
     * Validasi gambar, buang payload/EXIF lewat re-encode WebP, resize, lalu simpan ke disk public.
     */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1200): string
    {
        $cleanDirectory = $this->normalizeDirectory($directory);
        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_file($realPath) || ! is_readable($realPath)) {
            throw new InvalidArgumentException('File gambar tidak dapat dibaca.');
        }

        $detectedMime = $this->detectMimeType($realPath);
        if (! isset(self::ALLOWED_MIME_TYPES[$detectedMime])) {
            throw new InvalidArgumentException('Format MIME gambar tidak diizinkan.');
        }

        $imageInfo = @getimagesize($realPath);
        if ($imageInfo === false) {
            throw new InvalidArgumentException('Struktur file gambar tidak valid atau rusak.');
        }

        $width = (int) ($imageInfo[0] ?? 0);
        $height = (int) ($imageInfo[1] ?? 0);
        $imageType = (int) ($imageInfo[2] ?? 0);

        if ($imageType !== self::ALLOWED_MIME_TYPES[$detectedMime]) {
            throw new InvalidArgumentException('Signature file tidak sesuai dengan tipe gambar.');
        }

        if ($width <= 0 || $height <= 0 || $width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
            throw new InvalidArgumentException('Dimensi gambar melebihi batas maksimum 5000px.');
        }

        $source = $this->createGdImage($realPath, $imageType);

        try {
            if ($imageType === IMAGETYPE_JPEG) {
                $source = $this->applyExifOrientation($source, $realPath);
            }

            $source = $this->ensureTrueColorWithAlpha($source);
            $canvas = $this->resizeIfNeeded($source, max(1, $maxWidth));

            $webpBinary = $this->encodeToWebpBinary($canvas);
        } finally {
            unset($canvas, $source);
        }

        $relativePath = $cleanDirectory.'/'.Str::uuid()->toString().'.webp';

        if (! Storage::disk('public')->put($relativePath, $webpBinary)) {
            throw new RuntimeException('Gagal menyimpan file gambar WebP ke penyimpanan publik.');
        }

        return $relativePath;
    }

    /**
     * Hapus gambar lama pada disk public hanya jika berada di subfolder yang diizinkan.
     */
    public function delete(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        $normalized = str_replace('\\', '/', trim($path));

        if (
            str_contains($normalized, '..')
            || str_contains($normalized, "\0")
            || str_starts_with($normalized, '/')
        ) {
            return false;
        }

        $allowedPattern = '/^('.implode('|', self::ALLOWED_DIRECTORIES).')\/[a-zA-Z0-9._-]+$/';
        if (preg_match($allowedPattern, $normalized) !== 1) {
            return false;
        }

        if (! Storage::disk('public')->exists($normalized)) {
            return false;
        }

        return Storage::disk('public')->delete($normalized);
    }

    private function normalizeDirectory(string $directory): string
    {
        $clean = trim(str_replace('\\', '/', $directory), '/');

        if (! in_array($clean, self::ALLOWED_DIRECTORIES, true)) {
            throw new InvalidArgumentException('Direktori penyimpanan gambar tidak diizinkan.');
        }

        return $clean;
    }

    private function detectMimeType(string $realPath): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($realPath);

        return is_string($mime) ? $mime : '';
    }

    private function createGdImage(string $realPath, int $imageType): GdImage
    {
        $image = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($realPath),
            IMAGETYPE_PNG => @imagecreatefrompng($realPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($realPath),
            default => false,
        };

        if (! $image instanceof GdImage) {
            throw new InvalidArgumentException('Gagal mendekode konten gambar dengan GD.');
        }

        return $image;
    }

    private function applyExifOrientation(GdImage $image, string $realPath): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        if (! is_array($exif) || empty($exif['Orientation'])) {
            return $image;
        }

        $orientation = (int) $exif['Orientation'];

        $rotated = match ($orientation) {
            2 => $this->flipImage($image, IMG_FLIP_HORIZONTAL),
            3 => @imagerotate($image, 180, 0),
            4 => $this->flipImage($image, IMG_FLIP_VERTICAL),
            5 => $this->rotateAfterFlip($image, IMG_FLIP_HORIZONTAL, 90),
            6 => @imagerotate($image, -90, 0),
            7 => $this->rotateAfterFlip($image, IMG_FLIP_HORIZONTAL, -90),
            8 => @imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated instanceof GdImage ? $rotated : $image;
    }

    private function flipImage(GdImage $image, int $mode): GdImage
    {
        imageflip($image, $mode);

        return $image;
    }

    private function rotateAfterFlip(GdImage $image, int $flipMode, float $angle): GdImage
    {
        imageflip($image, $flipMode);
        $rotated = @imagerotate($image, $angle, 0);

        return $rotated instanceof GdImage ? $rotated : $image;
    }

    private function ensureTrueColorWithAlpha(GdImage $image): GdImage
    {
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $image;
    }

    private function resizeIfNeeded(GdImage $source, int $maxWidth): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= $maxWidth) {
            return $source;
        }

        $targetWidth = $maxWidth;
        $targetHeight = max(1, (int) round($height * ($maxWidth / $width)));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas instanceof GdImage) {
            throw new RuntimeException('Gagal membuat kanvas resize gambar.');
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        if ($transparent !== false) {
            imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $canvas;
    }

    private function encodeToWebpBinary(GdImage $image): string
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Dukungan WebP pada ekstensi GD tidak tersedia.');
        }

        $tempOutput = tempnam(sys_get_temp_dir(), 'ajwebp_');
        if ($tempOutput === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk konversi WebP.');
        }

        try {
            if (! @imagewebp($image, $tempOutput, self::WEBP_QUALITY)) {
                throw new RuntimeException('Gagal mengkonversi gambar ke format WebP.');
            }

            $binary = file_get_contents($tempOutput);
            if ($binary === false || $binary === '') {
                throw new RuntimeException('Hasil konversi gambar WebP kosong.');
            }

            return $binary;
        } finally {
            if (is_file($tempOutput)) {
                @unlink($tempOutput);
            }
        }
    }
}
