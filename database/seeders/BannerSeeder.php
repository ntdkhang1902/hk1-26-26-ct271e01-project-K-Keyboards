<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['Gõ là nghiện, bấm là mê', 'Bộ sưu tập bàn phím cơ 75% mới nhất – hotswap, gasket mount, LED RGB rực rỡ.', 'Khám phá ngay', '/products'],
            ['Không dây – Không giới hạn', 'Kết nối 3 Mode: Bluetooth, 2.4GHz và USB-C. Pin trâu cả tuần.', 'Xem phím không dây', '/products?category=khong-day'],
            ['Chiến game cực đã', 'Switch tốc độ cao, tần số phản hồi 1000Hz – chuẩn thi đấu chuyên nghiệp.', 'Phím Gaming', '/products?category=gaming'],
            ['Bền bỉ, gõ cực êm', 'Bàn phím full-size cho dân văn phòng – layout đầy đủ, switch êm ái, gõ cả ngày không mỏi.', 'Phím văn phòng', '/products?category=van-phong'],
        ];

        foreach ($banners as $i => [$title, $subtitle, $button, $link]) {
            Banner::create([
                'title' => $title,
                'subtitle' => $subtitle,
                'image' => ['images/banners/banner-1.png', 'images/banners/banner-2.jpg', 'images/banners/banner-3.jpg', 'images/banners/banner-4.jpg'][$i],
                'button_text' => $button,
                'link' => $link,
                'position' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
