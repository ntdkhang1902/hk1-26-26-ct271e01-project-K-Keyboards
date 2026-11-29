<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Support\Uploads;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('position')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.banners.form', ['banner' => new Banner([
            'is_active' => true,
            'position' => (Banner::max('position') ?? 0) + 1,
        ])]);
    }

    public function store(BannerRequest $request)
    {
        $data = $request->safe()->except('image');
        $data['image'] = Uploads::store($request->file('image'), 'banners');
        Banner::create($data);

        return redirect()->route('admin.banners.index')->with('success', 'Đã thêm banner mới.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            Uploads::delete($banner->image);
            $data['image'] = Uploads::store($request->file('image'), 'banners');
        }
        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Đã cập nhật banner "'.$banner->title.'".');
    }

    public function destroy(Banner $banner)
    {
        Uploads::delete($banner->image);
        $banner->delete();

        return back()->with('success', 'Đã xóa banner.');
    }

    public function toggle(Banner $banner)
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', ($banner->is_active ? 'Đã bật' : 'Đã tắt').' banner "'.$banner->title.'".');
    }

    /** Doi cho banner voi banner lien ke (len / xuong). */
    public function move(Request $request, Banner $banner)
    {
        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];
        $ordered = Banner::orderBy('position')->orderBy('id')->get()->values();

        $index = $ordered->search(fn ($b) => $b->id === $banner->id);
        $swap = $direction === 'up' ? $index - 1 : $index + 1;
        if ($swap >= 0 && $swap < $ordered->count()) {
            $tmp = $ordered[$index];
            $ordered[$index] = $ordered[$swap];
            $ordered[$swap] = $tmp;
            $ordered->each(fn (Banner $b, int $i) => $b->update(['position' => $i + 1]));
        }

        return back();
    }
}
