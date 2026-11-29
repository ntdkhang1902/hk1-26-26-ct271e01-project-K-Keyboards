<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Banner extends Model
{
    protected $fillable = ['title', 'subtitle', 'image', 'button_text', 'link', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'position' => 'integer'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position')->orderBy('id');
    }

    /** Anh mac dinh nam trong public/images, anh upload nam trong storage/app/public. */
    public function imageUrl(): string
    {
        return $this->isUploaded() ? Storage::url($this->image) : asset($this->image);
    }

    public function isUploaded(): bool
    {
        return ! Str::startsWith($this->image, 'images/');
    }
}
