<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\KeyboardVariant;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    private function admin(): User
    {
        return User::where('email', 'admin@kkeyboard')->first();
    }

    private function customer(): User
    {
        return User::where('email', 'guest@kkeyboard')->first();
    }

    private function variantInStock(int $min = 3): KeyboardVariant
    {
        return KeyboardVariant::where('stock', '>=', $min)->where('is_active', true)->firstOrFail();
    }

    public function test_seed_creates_catalog_and_four_banners(): void
    {
        $this->assertGreaterThanOrEqual(30, Product::count());
        $this->assertSame(4, Banner::active()->count());
    }

    public function test_public_pages_render(): void
    {
        $product = Product::active()->first();

        $this->get('/')->assertOk()->assertSee('heroCarousel', false)->assertSee('Gõ là nghiện, bấm là mê');
        $this->get('/products?q=keychron&sort=price_asc')->assertOk()->assertSee('Keychron');
        $this->get('/products/'.$product->slug)->assertOk()->assertSee($product->name);
        $this->get('/cart')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_product_list_filters_and_paginates_with_query_string(): void
    {
        $res = $this->get('/products?category=gaming&brand[]=akko&page=1')->assertOk();
        $res->assertViewHas('products', function ($products) {
            return $products->every(fn ($p) => $p->brand->slug === 'akko' && $p->category->slug === 'gaming');
        });

        $this->get('/products')->assertViewHas('products', fn ($p) => $p->perPage() === 12 && $p->count() === 12);
        $this->get('/products?sort=name&page=1')->assertSee('sort=name&amp;page=2', false);
    }

    public function test_variant_specs_follow_connection_type(): void
    {
        $wireless = KeyboardVariant::where('connection_type', '3 Mode')->first();
        $wired = KeyboardVariant::where('connection_type', '1 Mode')->first();

        $this->assertStringContainsString('Bluetooth', $wireless->mergedSpecs()['connection_standard']);
        $this->assertStringContainsString('3 Mode', $wireless->label());
        $this->assertSame('USB-C có dây', $wired->mergedSpecs()['connection_standard']);
        $this->assertStringContainsString('1 Mode', $wired->label());
    }

    public function test_hidden_product_is_not_public(): void
    {
        $product = Product::first();
        $product->update(['is_active' => false]);

        $this->get('/products/'.$product->slug)->assertNotFound();
        $this->get('/products?q='.urlencode($product->name))->assertDontSee('href="'.route('products.show', $product).'"', false);
    }

    public function test_product_pages_return_304_with_matching_etag(): void
    {
        $first = $this->get('/products');
        $etag = $first->headers->get('ETag');
        $this->assertNotEmpty($etag);

        $this->get('/products', ['If-None-Match' => $etag])->assertStatus(304);
    }

    public function test_register_then_order_decrements_stock_with_db_price(): void
    {
        $this->post('/register', [
            'name' => 'Khách Mới',
            'email' => 'moi@example.com',
            'password' => 'matkhau123',
            'password_confirmation' => 'matkhau123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        $variant = $this->variantInStock();
        $stockBefore = $variant->stock;

        $this->post('/cart', ['variant_id' => $variant->id, 'quantity' => 2])->assertSessionHas('success');

        $this->post('/checkout', [
            'recipient_name' => 'Khách Mới',
            'phone' => '0909123456',
            'address' => 'Ninh Kiều, Cần Thơ',
            'payment_method' => 'cod',
            // Gia gia mao tu client phai bi bo qua
            'unit_price' => 1,
            'total' => 1,
        ])->assertRedirect();

        $order = Order::latest('id')->first();
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame($variant->price, $order->items->first()->unit_price);
        $this->assertSame($stockBefore - 2, $variant->fresh()->stock);
        $this->assertDatabaseHas('inventory_logs', ['order_id' => $order->id, 'quantity' => -2, 'type' => 'order']);
        $this->assertSame([], session('cart', []));
    }

    public function test_cannot_add_or_order_more_than_stock(): void
    {
        $variant = $this->variantInStock();
        $this->actingAs($this->customer());

        $this->post('/cart', ['variant_id' => $variant->id, 'quantity' => $variant->stock + 1])->assertSessionHas('error');

        // Ton kho bi giam boi nguoi khac sau khi da them vao gio
        $this->post('/cart', ['variant_id' => $variant->id, 'quantity' => 2]);
        $variant->update(['stock' => 1]);

        $this->post('/checkout', [
            'recipient_name' => 'A', 'phone' => '0909123456', 'address' => 'Cần Thơ', 'payment_method' => 'cod',
        ])->assertSessionHasErrors('cart');
        $this->assertSame(1, $variant->fresh()->stock);
    }

    public function test_customer_cannot_view_other_customers_order(): void
    {
        $order = Order::where('user_id', '!=', $this->customer()->id)->whereHas('user', fn ($q) => $q->where('role', 'customer'))->first();

        $this->actingAs($this->customer())->get('/orders/'.$order->id)->assertForbidden();
    }

    public function test_admin_area_requires_admin_role(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
    }

    public function test_all_admin_pages_render(): void
    {
        $this->actingAs($this->admin());
        $product = Product::first();
        $order = Order::first();

        foreach ([
            '/admin', '/admin/users', '/admin/brands', '/admin/brands/create', '/admin/categories',
            '/admin/categories/create', '/admin/products', '/admin/products/create', "/admin/products/{$product->slug}/edit",
            '/admin/orders', '/admin/orders?status=pending', "/admin/orders/{$order->id}", '/admin/inventory',
            '/admin/reports', '/admin/reports?period=week', '/admin/reports?period=month', '/admin/reports?period=year',
            '/admin/banners', '/admin/banners/create', '/admin/banners/1/edit', '/profile', '/orders',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_order_workflow_and_cancel_restores_stock(): void
    {
        $customer = $this->customer();
        $variant = $this->variantInStock();
        $this->actingAs($customer)->post('/cart', ['variant_id' => $variant->id, 'quantity' => 1]);
        $this->post('/checkout', ['recipient_name' => 'A', 'phone' => '0909123456', 'address' => 'CT', 'payment_method' => 'bank_transfer']);
        $order = Order::latest('id')->first();
        $afterOrder = $variant->fresh()->stock;

        $this->actingAs($this->admin());
        // Khong cho nhay coc trang thai
        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'delivered'])->assertSessionHasErrors('status');
        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'shipping'])->assertSessionHas('success');
        $this->assertSame('shipping', $order->fresh()->status);

        $this->post("/admin/orders/{$order->id}/cancel")->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($afterOrder + 1, $variant->fresh()->stock);
    }

    public function test_sse_streams_status_change_to_owner(): void
    {
        $order = Order::where('user_id', $this->customer()->id)->first()
            ?? Order::first()->forceFill(['user_id' => $this->customer()->id]);
        $order->forceFill(['status' => 'shipping', 'updated_at' => now()->subSeconds(2)])->save();

        $res = $this->actingAs($this->customer())
            ->get('/sse/orders', ['Last-Event-ID' => (string) now()->subSeconds(10)->timestamp]);
        $res->assertOk();
        $body = $res->streamedContent();

        $this->assertStringContainsString('event: order-status', $body);
        $this->assertStringContainsString($order->code, $body);
    }

    public function test_admin_can_replace_banner_image(): void
    {
        Storage::fake('public');
        $banner = Banner::first();

        $this->actingAs($this->admin())->put("/admin/banners/{$banner->id}", [
            'title' => 'Banner mới',
            'position' => 1,
            'is_active' => 1,
            'link' => '/products',
            'image' => UploadedFile::fake()->image('banner.png', 1600, 600),
        ])->assertRedirect('/admin/banners');

        $banner->refresh();
        $this->assertSame('Banner mới', $banner->title);
        $this->assertTrue($banner->isUploaded());
        Storage::disk('public')->assertExists($banner->image);
        $this->assertStringNotContainsString('banner.png', $banner->image); // ten file ngau nhien

        $this->get('/')->assertSee('Banner mới');
    }

    public function test_banner_rejects_bad_files_and_javascript_links(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin())->post('/admin/banners', [
            'title' => 'X', 'position' => 9, 'link' => 'javascript:alert(1)',
            'image' => UploadedFile::fake()->create('evil.php', 10, 'text/x-php'),
        ])->assertSessionHasErrors(['image', 'link']);

        $this->post('/admin/banners', [
            'title' => 'X', 'position' => 9,
            'image' => UploadedFile::fake()->image('big.jpg')->size(3000),
        ])->assertSessionHasErrors('image');
    }

    public function test_brand_with_products_cannot_be_deleted(): void
    {
        $brand = Brand::has('products')->first();
        $this->actingAs($this->admin())->delete("/admin/brands/{$brand->id}")->assertSessionHas('error');
        $this->assertModelExists($brand);
    }

    public function test_locked_user_cannot_login(): void
    {
        $user = $this->customer();
        $this->actingAs($this->admin())->patch("/admin/users/{$user->id}/lock");
        $this->assertTrue($user->fresh()->is_locked);

        $this->post('/logout');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inventory_export_cannot_exceed_stock(): void
    {
        $variant = $this->variantInStock();
        $this->actingAs($this->admin());

        $this->post('/admin/inventory', ['keyboard_variant_id' => $variant->id, 'type' => 'export', 'quantity' => $variant->stock + 1])
            ->assertSessionHasErrors('quantity');
        $this->post('/admin/inventory', ['keyboard_variant_id' => $variant->id, 'type' => 'import', 'quantity' => 5])
            ->assertSessionHas('success');
        $this->assertSame($variant->stock + 5, $variant->fresh()->stock);
    }

    public function test_report_counts_only_delivered_orders(): void
    {
        $this->actingAs($this->admin())->get('/admin/reports?period=year')->assertViewHas('totals', function ($t) {
            $expected = Order::where('status', 'delivered')->where('delivered_at', '>=', now()->subYears(4)->startOfYear())->count();

            return $t['orders'] === $expected && $t['revenue'] > 0;
        });
    }
}
