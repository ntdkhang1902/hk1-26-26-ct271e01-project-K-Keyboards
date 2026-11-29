<?php

namespace App\Support;

/**
 * Chuan hoa anh san pham de vua khit khung hien thi 4:3 tren website:
 *  1. Cat bo vien nen dong mau (thuong la nen trang) quanh vat the.
 *  2. Dat vat the vao giua mot canvas ti le 4:3, chua le deu xung quanh.
 * Anh co kenh trong suot (PNG/WebP) giu nen trong suot, con lai dung nen trang.
 */
class ImageFitter
{
    public const RATIO = 4 / 3;

    /** Ti le le moi phia so voi kich thuoc vat the. */
    public const MARGIN = 0.06;

    /** Do lech mau (%) coi nhu cung mau nen khi cat vien. */
    public const THRESHOLD = 12;

    public static function fit(string $path): bool
    {
        $info = @getimagesize($path);
        if (! $info) {
            return false;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };
        if (! $src) {
            return false;
        }

        $alpha = $info[2] !== IMAGETYPE_JPEG;
        if ($alpha) {
            imagealphablending($src, false);
            imagesavealpha($src, true);
        }

        $trimmed = self::trim($src);

        $w = imagesx($trimmed);
        $h = imagesy($trimmed);
        $innerW = $w * (1 + 2 * self::MARGIN);
        $innerH = $h * (1 + 2 * self::MARGIN);
        $canvasW = (int) ceil(max($innerW, $innerH * self::RATIO));
        $canvasH = (int) ceil($canvasW / self::RATIO);

        $canvas = imagecreatetruecolor($canvasW, $canvasH);
        if ($alpha) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
            imagealphablending($canvas, true);
        } else {
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        }
        imagecopy($canvas, $trimmed, intdiv($canvasW - $w, 2), intdiv($canvasH - $h, 2), 0, 0, $w, $h);

        $ok = match ($info[2]) {
            IMAGETYPE_JPEG => imagejpeg($canvas, $path, 90),
            IMAGETYPE_PNG => imagepng($canvas, $path, 6),
            IMAGETYPE_WEBP => imagewebp($canvas, $path, 90),
        };

        return $ok;
    }

    /** Cat vien dong mau, lay mau nen tu goc tren-trai. Khong cat duoc thi tra ve anh goc. */
    private static function trim(\GdImage $img): \GdImage
    {
        $bg = imagecolorat($img, 0, 0);
        $cropped = @imagecropauto($img, IMG_CROP_THRESHOLD, self::THRESHOLD, $bg);

        if (! $cropped || imagesx($cropped) < 8 || imagesy($cropped) < 8) {
            return $img;
        }

        return $cropped;
    }
}
