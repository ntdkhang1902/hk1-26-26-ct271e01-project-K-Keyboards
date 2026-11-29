<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $base = fn () => Product::active()
            ->whereHas('activeVariants')
            ->with(['brand', 'activeVariants']);

        return view('home', [
            'banners' => Banner::active()->get(),
            'featured' => $base()->where('is_featured', true)->latest('id')->take(8)->get(),
            'newest' => $base()->latest('id')->take(8)->get(),
            'categories' => Category::withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get(),
            'brands' => Brand::withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderByDesc('products_count')->get(),
        ]);
    }
}
