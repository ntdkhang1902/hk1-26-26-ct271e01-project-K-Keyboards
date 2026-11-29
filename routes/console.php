<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('images:fit', function () {
    $disk = Illuminate\Support\Facades\Storage::disk('public');
    $backup = storage_path('app/image-originals');
    $done = 0;

    foreach (['products', 'variants'] as $folder) {
        foreach ($disk->files($folder) as $file) {
            $src = $disk->path($file);
            $copy = $backup.DIRECTORY_SEPARATOR.$file;
            if (! is_file($copy)) {
                @mkdir(dirname($copy), 0775, true);
                copy($src, $copy);
            }
            if (App\Support\ImageFitter::fit($src)) {
                [$w, $h] = getimagesize($src);
                $this->line("  {$file} -> {$w}x{$h}");
                $done++;
            }
        }
    }

    $this->info("Da chuan hoa {$done} anh. Ban goc luu tai storage/app/image-originals.");
})->purpose('Cat vien trang va dua anh san pham / phien ban ve khung 4:3');
