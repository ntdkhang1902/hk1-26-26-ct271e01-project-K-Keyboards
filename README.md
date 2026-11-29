# hk1-26-26-ct271e01-project-K-Keyboards
K Keyboards là website thương mại điện tử chuyên doanh các dòng bàn phím cơ được xây dựng hoàn chỉnh trên nền tảng Laravel Framework

**K Keyboards** – Laravel 13 · PHP 8.x · Blade + Bootstrap 5.3 · SQLite / MySQL / PostgreSQL.
Đặc tả chi tiết: [YEU_CAU_WEBSITE_BAN_PHIM_CO.md](YEU_CAU_WEBSITE_BAN_PHIM_CO.md).

## Cài đặt nhanh

```bash
composer install
cp .env.example .env          # mặc định dùng SQLite (database/database.sqlite)
php artisan key:generate
php artisan storage:link      # để hiển thị ảnh upload (banner, sản phẩm)
php artisan migrate:fresh --seed
php artisan serve
```

Mở http://localhost:8000. Không cần `npm` – CSS/JS nằm sẵn trong `public/css/app.css`, `public/js/app.js`
(Bootstrap, Bootstrap Icons, Chart.js nạp qua CDN).

### Dùng MySQL / PostgreSQL

Sửa `.env`, ví dụ PostgreSQL:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=taydo_keyboards
DB_USERNAME=postgres
DB_PASSWORD=secret
```

### SSE (thời gian thực) và `php artisan serve`

`php artisan serve` chỉ xử lý **một request mỗi lúc**, nên một kết nối SSE giữ lâu sẽ làm treo các trang khác.
Khi chạy dev hãy đặt `SSE_HOLD_SECONDS=0`: máy chủ trả sự kiện rồi đóng ngay, trình duyệt tự kết nối lại sau 3 giây.
Khi triển khai Nginx + PHP-FPM, đặt `SSE_HOLD_SECONDS=20` để giữ kết nối (đã có header `X-Accel-Buffering: no`).

## Tài khoản mẫu

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | `admin@kkeyboard` | `password` |
| Khách hàng | `guest@kkeyboard` | `password` |

Seeder sinh 6 hãng (Keychron, Akko, Aula, Lingbao, Leopold, Razer), 4 danh mục, 39 bàn phím (~100 phiên bản), 4 banner, 70 đơn hàng mẫu trải đều 4 tháng để có số liệu thống kê.

## Banner trang chủ (thay đổi được)

Trang chủ có banner trượt 4 ảnh (tự chạy 5 giây/ảnh, vuốt được trên điện thoại, nút trước/sau, thanh tiến trình).
Quản lý tại **Admin › Banner trang chủ** (`/admin/banners`):

- Thêm / sửa / xóa banner, **đổi ảnh** (JPG, PNG, WEBP ≤ 2 MB, khuyến nghị 1600 × 600 px, chữ nằm bên trái).
- Sửa tiêu đề, mô tả, chữ trên nút, liên kết; bật/tắt; đổi thứ tự bằng nút ▲ ▼.
- Ảnh mặc định nằm ở `public/images/banners/`, ảnh upload lưu ở `storage/app/public/banners/` với tên ngẫu nhiên.

## Chức năng chính

- **Khách**: đăng ký / đăng nhập / quên mật khẩu (email ghi ra `storage/logs/laravel.log` khi `MAIL_MAILER=log`),
  trang cá nhân, tìm kiếm + lọc kết hợp (hãng, danh mục, layout, khoảng giá, khuyến mãi, còn hàng), phân trang 12 sp
  giữ tham số lọc, trang chi tiết chọn phiên bản (màu / layout / kết nối) cập nhật giá, tồn kho, ảnh, thông số tức thì,
  giỏ hàng Session, đặt hàng COD / chuyển khoản, lịch sử đơn và nhận trạng thái đơn **thời gian thực (SSE)**.
- **Admin** (`/admin`, middleware `admin`): dashboard, khách hàng (khóa/mở khóa), hãng & danh mục (chặn xóa khi còn
  sản phẩm), sản phẩm & phiên bản (upload ảnh, ẩn/hiện thay cho xóa), đơn hàng (Chờ duyệt → Đang giao → Đã giao,
  hủy đơn hoàn kho), kho hàng (phiếu nhập/xuất + `inventory_logs`), thống kê doanh thu & lợi nhuận theo
  ngày/tuần/tháng/năm, top bán chạy/bán chậm, giá trị tồn kho, thông báo đơn mới qua SSE.
- Sản phẩm chưa có ảnh thật sẽ dùng **ảnh minh họa SVG tự sinh** theo màu vỏ, màu keycap và layout (`app/Support/KeyboardArt.php`).

## Quy tắc nghiệp vụ & bảo mật

- Đặt hàng trong **một transaction**, khóa dòng `lockForUpdate()` các phiên bản, giá lấy từ CSDL và chốt vào
  `order_items.unit_price` (`app/Services/OrderService.php`). Hủy đơn hoàn tồn kho trong transaction.
- CSRF trên mọi form, xuất dữ liệu bằng `{{ }}`, chỉ dùng Eloquent/Query Builder, `OrderPolicy` chống IDOR,
  Form Request cho mọi form, upload chỉ nhận `jpg/jpeg/png/webp` ≤ 2 MB với tên file ngẫu nhiên,
  giới hạn số lần đăng nhập sai, tái tạo session khi đăng nhập/đăng xuất.
- HTTP caching: ETag + 304 cho `/products` và `/products/{slug}` (`app/Http/Middleware/HttpEtag.php`).

## Kiểm thử

```bash
php artisan test
```

`tests/Feature/ShopFlowTest.php` bao phủ luồng nghiệm thu: đăng ký → lọc → thêm giỏ → đặt hàng → trừ kho →
admin duyệt → SSE → thống kê, cùng các quy tắc bảo mật (IDOR, phân quyền, upload, khóa tài khoản, vượt tồn kho).
