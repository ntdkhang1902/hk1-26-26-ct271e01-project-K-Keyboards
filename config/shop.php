<?php

return [
    // So giay giu mot ket noi SSE truoc khi de trinh duyet tu ket noi lai.
    // Dat 0 khi chay "php artisan serve" (may chu dev chi xu ly 1 request mot luc).
    'sse_hold_seconds' => (int) env('SSE_HOLD_SECONDS', 20),

    'hotline' => env('SHOP_HOTLINE', '097 710 1952'),
    'email' => env('SHOP_EMAIL', 'kadmin@kkeyboards.vn'),
    'address' => env('SHOP_ADDRESS', 'Thới Sơn, An Giang'),

    // Thong tin chuyen khoan hien thi cho don "Chuyen khoan ngan hang"
    'bank' => [
        'name' => env('SHOP_BANK_NAME', 'MB Bank – CN An Giang'),
        'account' => env('SHOP_BANK_ACCOUNT', '0123 456 789'),
        'holder' => env('SHOP_BANK_HOLDER', 'CONG TY TNHH KEYBOARDS'),
    ],
];
