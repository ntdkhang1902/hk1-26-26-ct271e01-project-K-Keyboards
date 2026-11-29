<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    private const COLORS = [
        'Đen Carbon' => ['#2b2d42', '#3a3d55'],
        'Trắng Sữa' => ['#f4f4f5', '#ffffff'],
        'Xám Khói' => ['#6b7280', '#e5e7eb'],
        'Tím Lavender' => ['#a78bfa', '#f5f3ff'],
        'Hồng Sakura' => ['#f9a8d4', '#fff1f7'],
        'Xanh Mint' => ['#6ee7b7', '#f0fdf4'],
        'Xanh Navy' => ['#1e3a8a', '#dbeafe'],
        'Cam Hoàng Hôn' => ['#fb923c', '#fff7ed'],
        'Vàng Chanh' => ['#facc15', '#fefce8'],
        'Xanh Biển' => ['#38bdf8', '#f0f9ff'],
    ];

    public function run(): void
    {
        $brands = collect([
            ['Keychron', 'Hồng Kông', 'Thương hiệu bàn phím cơ không dây nổi tiếng, tương thích tốt cả macOS và Windows.'],
            ['Akko', 'Trung Quốc', 'Nổi bật với các bộ keycap theme dễ thương và switch tự sản xuất.'],
            ['Aula', 'Trung Quốc', 'Bàn phím gasket giá tốt, cảm giác gõ êm, nhiều màu trẻ trung.'],
            ['Lingbao', 'Trung Quốc', 'Dòng bàn phím custom phổ thông với vỏ nhôm và layout gọn.'],
            ['Leopold', 'Hàn Quốc', 'Chất lượng hoàn thiện cao, keycap PBT dày, phong cách tối giản.'],
            ['Razer', 'Mỹ', 'Thương hiệu gaming hàng đầu thế giới với switch quang học siêu nhanh và hệ sinh thái Razer Chroma RGB.'],
        ])->mapWithKeys(fn ($b) => [$b[0] => Brand::create([
            'name' => $b[0], 'slug' => Str::slug($b[0]), 'country' => $b[1], 'description' => $b[2],
        ])]);

        $categories = collect([
            ['Không dây', 'bi-wifi', 'Bàn phím kết nối Bluetooth / 2.4GHz, gọn gàng không vướng dây.'],
            ['Có dây', 'bi-usb-symbol', 'Bàn phím kết nối USB-C ổn định, độ trễ thấp.'],
            ['Gaming', 'bi-controller', 'Tối ưu tốc độ phản hồi và LED RGB cho game thủ.'],
            ['Văn phòng', 'bi-briefcase', 'Thiết kế thanh lịch, gõ êm, phù hợp làm việc lâu.'],
        ])->mapWithKeys(fn ($c) => [$c[0] => Category::create([
            'name' => $c[0], 'slug' => Str::slug($c[0]), 'icon' => $c[1], 'description' => $c[2],
        ])]);

        // [hang, danh muc, ten, layouts, gia goc, ket noi, vo, switch, led, pin, noi bat, giam %]
        $items = [
            ['Keychron', 'Không dây', 'Keychron K2 Pro', ['75%'], 2390000, ['3 Mode'], 'Nhựa ABS + khung nhôm', 'Keychron K Pro Brown', 'RGB', '4000 mAh', true],
            ['Keychron', 'Không dây', 'Keychron K8 Pro', ['TKL'], 2590000, ['3 Mode'], 'Nhựa ABS + khung nhôm', 'Keychron K Pro Red', 'RGB', '4000 mAh', false],
            ['Keychron', 'Văn phòng', 'Keychron Q1 Pro', ['75%'], 4790000, ['3 Mode'], 'Nhôm CNC nguyên khối', 'Keychron K Pro Banana', 'RGB nam hướng', '4000 mAh', true],
            ['Keychron', 'Có dây', 'Keychron V1 Max', ['75%'], 1990000, ['3 Mode', '1 Mode'], 'Nhựa ABS', 'Gateron Jupiter Brown', 'RGB', '4000 mAh', false],
            ['Keychron', 'Không dây', 'Keychron K6 Pro', ['65%'], 2090000, ['3 Mode'], 'Nhựa ABS + khung nhôm', 'Keychron K Pro Red', 'RGB', '4000 mAh', false],
            ['Keychron', 'Văn phòng', 'Keychron K10 Pro', ['Fullsize'], 2690000, ['3 Mode'], 'Nhựa ABS', 'Keychron K Pro Brown', 'Đơn sắc trắng', '4000 mAh', false],
            ['Akko', 'Gaming', 'Akko 5075B Plus', ['75%'], 1890000, ['3 Mode'], 'Nhựa ABS', 'Akko V3 Cream Yellow Pro', 'RGB', '3600 mAh', true],
            ['Akko', 'Có dây', 'Akko 3068B Plus', ['65%'], 1490000, ['3 Mode', '1 Mode'], 'Nhựa ABS', 'Akko CS Jelly Pink', 'RGB', '1800 mAh', false],
            ['Akko', 'Văn phòng', 'Akko 3098B World Tour', ['Fullsize'], 1990000, ['3 Mode'], 'Nhựa ABS', 'Akko V3 Cream Blue', 'RGB', '1800 mAh', false],
            ['Akko', 'Gaming', 'Akko MOD007B PC', ['75%'], 2790000, ['3 Mode'], 'Polycarbonate trong suốt', 'Akko Crystal', 'RGB', '3000 mAh', true],
            ['Akko', 'Có dây', 'Akko 3087 DS', ['TKL'], 1290000, ['1 Mode'], 'Nhựa ABS', 'Akko CS Silver', 'Không LED', null, false],
            ['Aula', 'Không dây', 'Aula F75', ['75%'], 1290000, ['3 Mode'], 'Nhựa ABS, gasket mount', 'LEOBOG Reaper', 'RGB', '4000 mAh', true],
            ['Aula', 'Gaming', 'Aula F87 Pro', ['TKL'], 1490000, ['3 Mode'], 'Nhựa ABS, gasket mount', 'LEOBOG Graywood V3', 'RGB', '4000 mAh', false],
            ['Aula', 'Văn phòng', 'Aula F99', ['Fullsize'], 1590000, ['3 Mode'], 'Nhựa ABS, gasket mount', 'LEOBOG Ice Vein', 'RGB', '8000 mAh', false],
            ['Aula', 'Có dây', 'Aula Win60 HE', ['60%'], 1190000, ['1 Mode'], 'Nhựa ABS', 'Gateron Magnetic Jade', 'RGB', null, false],
            ['Aula', 'Gaming', 'Aula S75', ['75%'], 990000, ['3 Mode', '1 Mode'], 'Nhựa ABS', 'Aula Grey Wood', 'RGB', '3000 mAh', false],
            ['Lingbao', 'Văn phòng', 'Lingbao LB75 Aluminium', ['75%'], 2190000, ['3 Mode'], 'Nhôm CNC', 'TTC Ace V2', 'RGB', '4000 mAh', false],
            ['Lingbao', 'Không dây', 'Lingbao LB68 Mini', ['68%'], 1390000, ['3 Mode'], 'Nhựa ABS', 'Lingbao Milk Tea', 'RGB', '3000 mAh', false],
            ['Lingbao', 'Có dây', 'Lingbao LB87 Classic', ['TKL'], 1090000, ['1 Mode'], 'Nhựa ABS', 'Outemu Brown', 'Đơn sắc trắng', null, false],
            ['Lingbao', 'Gaming', 'Lingbao LB98 Pro', ['Fullsize'], 1690000, ['3 Mode'], 'Nhựa ABS, gasket mount', 'Lingbao Speed Silver', 'RGB', '6000 mAh', false],
            ['Leopold', 'Văn phòng', 'Leopold FC750R PD', ['TKL'], 2890000, ['1 Mode'], 'Nhựa ABS dày', 'Cherry MX Brown', 'Không LED', null, true],
            ['Leopold', 'Văn phòng', 'Leopold FC900R PD', ['Fullsize'], 3090000, ['1 Mode'], 'Nhựa ABS dày', 'Cherry MX Silent Red', 'Không LED', null, false],
            ['Leopold', 'Có dây', 'Leopold FC660M PD', ['65%'], 2690000, ['1 Mode'], 'Nhựa ABS dày', 'Cherry MX Blue', 'Không LED', null, false],
            ['Leopold', 'Không dây', 'Leopold FC750RBT', ['TKL'], 3490000, ['3 Mode'], 'Nhựa ABS dày', 'Cherry MX Red', 'Không LED', '2 pin AAA', false],
            ['Razer', 'Gaming', 'Razer BlackWidow V4 75%', ['75%'], 4490000, ['1 Mode'], 'Nhôm, gasket mount', 'Razer Orange Tactile Gen-3', 'Razer Chroma RGB', null, true],
            ['Razer', 'Gaming', 'Razer BlackWidow V4 Pro', ['Fullsize'], 5490000, ['1 Mode'], 'Nhôm + nhựa ABS', 'Razer Green Clicky', 'Razer Chroma RGB', null, false],
            ['Razer', 'Có dây', 'Razer BlackWidow V4 X', ['Fullsize'], 2990000, ['1 Mode'], 'Nhựa ABS', 'Razer Yellow Linear', 'Razer Chroma RGB', null, false],
            ['Razer', 'Không dây', 'Razer BlackWidow V4 Mini HyperSpeed', ['65%'], 4790000, ['3 Mode'], 'Nhôm + nhựa ABS', 'Razer Yellow Linear', 'Razer Chroma RGB', '5000 mAh', true],
            ['Razer', 'Không dây', 'Razer BlackWidow V3 Mini HyperSpeed', ['65%'], 3290000, ['3 Mode'], 'Nhôm + nhựa ABS', 'Razer Green Clicky', 'Razer Chroma RGB', 'Lên đến 200 giờ', false],
            ['Razer', 'Gaming', 'Razer Huntsman V3 Pro', ['Fullsize'], 6290000, ['1 Mode'], 'Nhôm phay xước', 'Razer Analog Optical Gen-2', 'Razer Chroma RGB', null, false],
            ['Razer', 'Gaming', 'Razer Huntsman V3 Pro TKL', ['TKL'], 5490000, ['1 Mode'], 'Nhôm phay xước', 'Razer Analog Optical Gen-2', 'Razer Chroma RGB', null, true],
            ['Razer', 'Gaming', 'Razer Huntsman V3 Pro Mini', ['60%'], 4290000, ['1 Mode'], 'Nhôm phay xước', 'Razer Analog Optical Gen-2', 'Razer Chroma RGB', null, false],
            ['Razer', 'Gaming', 'Razer Huntsman Mini', ['60%'], 2290000, ['1 Mode'], 'Nhôm + nhựa ABS', 'Razer Linear Optical (Red)', 'Razer Chroma RGB', null, false],
            ['Razer', 'Có dây', 'Razer Huntsman V2 TKL', ['TKL'], 3490000, ['1 Mode'], 'Nhôm + nhựa ABS', 'Razer Linear Optical (Red)', 'Razer Chroma RGB', null, false],
            ['Razer', 'Không dây', 'Razer DeathStalker V2 Pro', ['Fullsize'], 5290000, ['3 Mode'], 'Nhôm siêu mỏng', 'Razer Low-Profile Optical', 'Razer Chroma RGB', 'Lên đến 40 giờ (có LED)', false],
            ['Razer', 'Văn phòng', 'Razer DeathStalker V2 Pro TKL', ['TKL'], 4790000, ['3 Mode'], 'Nhôm siêu mỏng', 'Razer Low-Profile Optical', 'Razer Chroma RGB', 'Lên đến 50 giờ (có LED)', false],
            ['Akko', 'Không dây', 'Akko Tac75 HE', ['75%'], 2190000, ['3 Mode', '1 Mode'], 'Nhựa ABS, gasket mount', 'Akko Glare Magnetic', 'RGB', '3000 mAh', false],
            ['Keychron', 'Gaming', 'Keychron Q3 HE', ['TKL'], 5290000, ['3 Mode'], 'Nhôm CNC nguyên khối', 'Gateron Double-Rail Nebula', 'RGB nam hướng', '4000 mAh', false],
            ['Aula', 'Không dây', 'Aula F68', ['68%'], 1090000, ['3 Mode'], 'Nhựa ABS, gasket mount', 'LEOBOG Ice Vein', 'RGB', '4000 mAh', false],
        ];

        $colorNames = array_keys(self::COLORS);
        $mounts = ['Gasket mount', 'Tray mount', 'Top mount'];
        $keycaps = ['PBT double-shot', 'PBT dye-sub', 'ABS double-shot'];

        foreach ($items as $idx => [$brand, $cat, $name, $layouts, $price, $connections, $case, $switch, $led, $battery, $featured]) {
            $code = strtoupper(Str::substr(Str::slug($brand, ''), 0, 3)).'-'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);

            $product = Product::create([
                'brand_id' => $brands[$brand]->id,
                'category_id' => $categories[$cat]->id,
                'name' => $name,
                'code' => $code,
                'slug' => Str::slug($name),
                'short_description' => "Bàn phím cơ {$layouts[0]} ".(in_array('3 Mode', $connections, true) ? 'kết nối 3 Mode' : 'có dây')." – switch {$switch}, LED {$led}.",
                'description' => "{$name} là mẫu bàn phím cơ đến từ {$brand} với vỏ {$case}, trang bị switch {$switch} cho cảm giác gõ "
                    .($idx % 2 ? 'êm ái, chắc chắn' : 'nảy, rõ ràng').'. Hỗ trợ hotswap giúp bạn dễ dàng thay switch theo sở thích. '
                    ."Keycap {$keycaps[$idx % 3]} bền màu, chống bóng tay. Phù hợp cho cả làm việc lẫn giải trí hằng ngày.",
                'specs' => array_filter([
                    'case_material' => $case,
                    'switch' => $switch,
                    'keycap' => $keycaps[$idx % 3],
                    'battery' => $battery,
                    'led' => $led,
                    'hotswap' => 'Có (3/5 pin)',
                    'mount' => $mounts[$idx % 3],
                    'weight' => (700 + ($idx * 37) % 900).' g',
                ]),
                'is_featured' => $featured,
                'is_active' => true,
            ]);

            // 2-3 mau x cac layout x cac kieu ket noi
            $variantColors = [
                $colorNames[$idx % count($colorNames)],
                $colorNames[($idx + 3) % count($colorNames)],
            ];
            if ($idx % 3 === 0) {
                $variantColors[] = $colorNames[($idx + 6) % count($colorNames)];
            }

            $n = 0;
            foreach ($variantColors as $color) {
                foreach ($layouts as $layout) {
                    foreach ($connections as $conn) {
                        $n++;
                        $vPrice = $price - ($conn === '1 Mode' && count($connections) > 1 ? 300000 : 0) + ($n === 3 ? 100000 : 0);
                        $stock = ($idx + $n) % 11 === 0 ? 0 : 5 + (($idx * 7 + $n * 13) % 40);

                        $variant = $product->variants()->create([
                            'sku' => $code.'-'.$n,
                            'color' => $color,
                            'color_hex' => self::COLORS[$color][0],
                            'keycap_hex' => self::COLORS[$color][1],
                            'layout' => $layout,
                            'connection_type' => $conn,
                            'price' => $vPrice,
                            'cost_price' => (int) (round($vPrice * 0.68 / 10000) * 10000),
                            'stock' => $stock,
                            'is_active' => true,
                        ]);

                        if ($stock > 0) {
                            InventoryLog::create([
                                'keyboard_variant_id' => $variant->id,
                                'type' => 'import',
                                'quantity' => $stock,
                                'stock_after' => $stock,
                                'unit_cost' => $variant->cost_price,
                                'note' => 'Nhập kho ban đầu',
                            ]);
                        }
                    }
                }
            }
        }
    }
}
