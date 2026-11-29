<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandRequest;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        return view('admin.brands.index', ['brands' => Brand::withCount('products')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.brands.form', ['brand' => new Brand]);
    }

    public function store(BrandRequest $request)
    {
        Brand::create($request->validated());

        return redirect()->route('admin.brands.index')->with('success', 'Đã thêm hãng mới.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.form', compact('brand'));
    }

    public function update(BrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());

        return redirect()->route('admin.brands.index')->with('success', 'Đã cập nhật hãng '.$brand->name.'.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'Không thể xóa hãng "'.$brand->name.'" vì vẫn còn sản phẩm thuộc hãng này.');
        }
        $brand->delete();

        return back()->with('success', 'Đã xóa hãng '.$brand->name.'.');
    }
}
