<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\KeyboardVariant;
use App\Models\Product;
use App\Support\Uploads;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $products = Product::with(['brand', 'category'])
            ->withCount('variants')
            ->withSum('variants as stock_total', 'stock')
            ->when($q, fn ($w) => $w->where(fn ($s) => $s->where('name', 'like', "%$q%")->orWhere('code', 'like', "%$q%")))
            ->when($request->query('brand'), fn ($w, $b) => $w->where('brand_id', $b))
            ->when($request->query('category'), fn ($w, $c) => $w->where('category_id', $c))
            ->when($request->query('status') === 'hidden', fn ($w) => $w->where('is_active', false))
            ->when($request->query('status') === 'active', fn ($w) => $w->where('is_active', true))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', $this->formData(new Product(['is_active' => true])));
    }

    public function store(ProductRequest $request)
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['specs'] = array_filter($data['specs'] ?? []);
        if ($request->hasFile('image')) {
            $data['image'] = Uploads::storeProductImage($request->file('image'), 'products');
        }

        $product = Product::create($data);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Đã tạo sản phẩm. Hãy thêm ít nhất một phiên bản để sản phẩm hiển thị trên cửa hàng.');
    }

    public function edit(Product $product)
    {
        $product->load(['variants' => fn ($q) => $q->orderBy('id')]);

        return view('admin.products.form', $this->formData($product));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['specs'] = array_filter($data['specs'] ?? []);

        if ($request->hasFile('image')) {
            Uploads::delete($product->image);
            $data['image'] = Uploads::storeProductImage($request->file('image'), 'products');
        } elseif ($request->boolean('remove_image')) {
            Uploads::delete($product->image);
            $data['image'] = null;
        }

        $product->update($data);

        return back()->with('success', 'Đã lưu sản phẩm '.$product->name.'.');
    }

    /** An / hien san pham thay cho xoa cung (giu lich su don hang). */
    public function toggle(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', ($product->is_active ? 'Đã hiển thị ' : 'Đã ẩn ').$product->name.'.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'specLabels' => Product::SPEC_LABELS,
            'layouts' => KeyboardVariant::LAYOUTS,
            'connections' => KeyboardVariant::CONNECTIONS,
        ];
    }
}
