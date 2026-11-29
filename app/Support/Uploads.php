<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Luu anh upload vao disk "public" voi ten file ngau nhien (khong dung ten goc cua client). */
class Uploads
{
    public static function store(UploadedFile $file, string $folder): string
    {
        // Phan mo rong lay theo MIME thuc te cua file, khong theo ten file client gui len
        $ext = $file->guessExtension() ?: 'jpg';
        $name = Str::random(40).'.'.$ext;

        return $file->storeAs($folder, $name, 'public');
    }

    /** Luu anh san pham / phien ban roi chuan hoa de vua khit khung 4:3. */
    public static function storeProductImage(UploadedFile $file, string $folder): string
    {
        $path = self::store($file, $folder);
        ImageFitter::fit(Storage::disk('public')->path($path));

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path && ! Str::startsWith($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
