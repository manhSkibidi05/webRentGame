# Web Rent Game

Web Rent Game là ứng dụng PHP và MySQL cho phép quản trị viên quản lý trò chơi, tài khoản game và đơn thuê; khách hàng có thể xem trò chơi, thêm vào giỏ hàng và theo dõi đơn hàng.

## Công nghệ

- PHP chạy trên Apache, ví dụ Laragon.
- MySQL hoặc MariaDB.
- HTML và CSS viết trực tiếp trong các trang PHP.
- Session PHP dùng để lưu thông tin đăng nhập và giỏ hàng.

## Cài đặt và chạy

1. Tạo database bằng cách chạy [`database.sql`](./database.sql). File này tạo database `web_rent_game`, các bảng và event tự động chuyển tài khoản game hết hạn sang bảo trì.
2. Có thể chạy [`du_lieu_mau.sql`](./du_lieu_mau.sql) để thêm dữ liệu mẫu.
3. Nếu thông tin MySQL của bạn khác môi trường Laragon mặc định, cập nhật host, username, password và tên database trong [`config/connect.php`](./config/connect.php).
4. Chạy ứng dụng qua Apache/Laragon và mở `http://localhost/web-rent-game/auth/dangNhap.php`.
5. Để event MySQL hoạt động, tài khoản MySQL cần quyền bật Event Scheduler. Kiểm tra MySQL Event Scheduler đang bật sau khi khởi động máy chủ.

## Cấu trúc dự án

```text
web-rent-game/
├── admin/                 # Trang và chức năng quản trị
│   ├── danhmuc/           # Quản lý thể loại
│   ├── donHang/           # Quản lý đơn hàng
│   ├── taiKhoan/          # Quản lý người dùng
│   ├── taiKhoanGame/      # Quản lý tài khoản game cho thuê
│   └── troChoi/           # Quản lý trò chơi và ảnh bìa
├── auth/                  # Đăng ký, đăng nhập, đăng xuất
├── config/                # Kết nối MySQL
├── nguoiDung/             # Giao diện khách hàng
│   ├── donHang/
│   ├── gioHang/
│   ├── taiKhoan/
│   ├── thanhToan/
│   └── troChoi/
├── database.sql           # Cấu trúc database và event hết hạn thuê
└── du_lieu_mau.sql        # Dữ liệu ví dụ
```

Ứng dụng không dùng `index.php` ở thư mục gốc. Sau khi đăng nhập, admin được chuyển tới `admin/index.php`, khách hàng tới `nguoiDung/index.php`; hai file này điều hướng các trang con bằng `switch/case`.

## Hai tác nhân

### Khách hàng

- Đăng ký và đăng nhập.
- Xem danh sách trò chơi, ảnh bìa, mô tả, giá thuê và số tài khoản sẵn sàng.
- Mở trang chi tiết trò chơi.
- Chọn số ngày thuê từ 1 đến 30 và thêm trò chơi vào giỏ.
- Xem giỏ, cập nhật số ngày hoặc xóa trò chơi.
- Tạo đơn thuê, xem lịch sử và chi tiết đơn.
- Hủy đơn khi đơn vẫn đang chờ thanh toán.
- Xem thông tin đăng nhập tài khoản game sau khi đơn đã được admin xác nhận thanh toán.

Các trang quản lý hồ sơ khách hàng hiện chưa được triển khai; các trang tương ứng trong `nguoiDung/taiKhoan/` vẫn là placeholder.

### Quản trị viên

- Xem tổng quan số liệu quản trị.
- Thêm, xem, sửa và xóa tài khoản người dùng.
- Quản lý thể loại trò chơi.
- Thêm, xem, sửa và xóa trò chơi, bao gồm ảnh bìa và giá thuê.
- Quản lý tài khoản game trong kho: thêm, xem, sửa trạng thái hoặc xóa.
- Xem đơn hàng và chi tiết đơn.
- Xác nhận đơn chờ thanh toán thành đã thanh toán hoặc hủy đơn.

## Các luồng chức năng quan trọng

### Admin thêm trò chơi và tài khoản cho thuê

1. Admin đăng nhập và mở mục **Danh mục** để tạo thể loại nếu thể loại cần dùng chưa có.
2. Mở mục **Trò chơi**, chọn thêm trò chơi và nhập tên, mô tả, giá thuê mỗi ngày, thể loại và ảnh bìa.
3. Ảnh được tải lên thư mục `admin/troChoi/images/`; thông tin trò chơi được lưu ở bảng `tro_choi`.
4. Mở mục **Tài khoản game**, thêm tài khoản đăng nhập thực tế và liên kết tài khoản đó với trò chơi vừa tạo. Tài khoản ở trạng thái `dang_hoat_dong` mới được tính là sẵn sàng cho thuê.
5. Trò chơi hiển thị cho khách ở trang danh sách. Nếu chưa có tài khoản hoạt động, khách sẽ thấy trạng thái tạm hết tài khoản.

> Bản dữ liệu mẫu hiện có thể đặt ảnh dưới dạng `/images/ten-anh.jpg`; helper ở `nguoiDung/xuLy.php` lấy tên file và trỏ tới thư mục ảnh admin. Khi thêm game qua trang admin, đường dẫn thường được lưu dạng `troChoi/images/ten-anh.jpg`.

### Khách chọn trò chơi và thêm vào giỏ

1. Khách đăng nhập; `auth/dangNhap.php` lưu ID, username và vai trò vào session, sau đó chuyển khách hàng đến `nguoiDung/index.php`.
2. Khách mở **Trò chơi**. Danh sách lấy thông tin từ `tro_choi` và đếm các tài khoản `dang_hoat_dong` tương ứng trong `tai_khoan_game`.
3. Khách có thể bấm ảnh, tên trò chơi hoặc **Xem chi tiết** để xem trang chi tiết theo ID.
4. Chọn số ngày thuê (1–30) và bấm **Thêm vào giỏ**. Giỏ hàng được lưu trong session theo ID trò chơi và số ngày; thêm lại cùng trò chơi sẽ cập nhật số ngày, không tạo dòng trùng. Giá không được tin từ trình duyệt mà được đọc lại từ database.
5. Tại trang giỏ, khách có thể cập nhật số ngày, xóa trò chơi hoặc tiếp tục sang bước xác nhận.

### Giỏ hàng tạo đơn và thanh toán

1. Trang xác nhận tính lại tổng tiền từ giá thuê hiện lưu trong database, đồng thời kiểm tra trò chơi còn tài khoản hoạt động hay không.
2. Khi khách bấm **Tạo đơn chờ thanh toán**, hệ thống dùng transaction để chọn và khóa tài khoản phù hợp, tạo bản ghi trong `don_hang`, tạo dòng thuê trong `chi_tiet_don_hang` và chuyển tài khoản game sang `dang_thue`. Nếu có lỗi hoặc tài khoản vừa được khách khác lấy, transaction được rollback.
3. Đơn ban đầu có trạng thái `cho_thanh_toan`. Thời gian thuê được ghi lúc tạo đơn, nhưng khi admin xác nhận thanh toán, hệ thống tính lại mốc bắt đầu và hết hạn từ thời điểm xác nhận.
4. Thanh toán hiện chưa kết nối cổng thanh toán tự động. Admin kiểm tra việc nhận tiền bên ngoài ứng dụng rồi cập nhật trạng thái tại trang quản trị đơn hàng.
5. Khi admin xác nhận `da_thanh_toan`, khách xem được tên đăng nhập và mật khẩu tài khoản game trong chi tiết đơn.
6. Nếu khách hủy đơn đang chờ, hoặc admin chuyển đơn chờ sang `da_huy`, tài khoản đang được giữ sẽ được trả về `dang_hoat_dong`. Đơn đã thanh toán không thể hủy bằng thao tác hủy của khách.
7. MySQL Event Scheduler chạy mỗi phút để chuyển tài khoản `dang_thue` đã hết thời gian sang `bao_tri`. Admin đổi mật khẩu/kiểm tra tài khoản rồi có thể đưa tài khoản về `dang_hoat_dong`.

## Mô hình dữ liệu

- `nguoi_dung`: tài khoản đăng nhập và vai trò (`khach_hang`, `admin`).
- `the_loai`: thể loại game.
- `tro_choi`: thông tin trò chơi, ảnh, giá/ngày và thể loại.
- `tai_khoan_game`: thông tin đăng nhập game được cho thuê và trạng thái (`dang_hoat_dong`, `dang_thue`, `bao_tri`).
- `don_hang`: khách đặt thuê, tổng tiền, phương thức và trạng thái (`cho_thanh_toan`, `da_thanh_toan`, `da_huy`).
- `chi_tiet_don_hang`: tài khoản game cụ thể trong đơn cùng thời gian bắt đầu/kết thúc thuê.
- `danh_gia`: cấu trúc dữ liệu đánh giá game; giao diện đánh giá chưa được triển khai.

Giỏ hàng chưa lưu vào database: nó thuộc session của khách cho tới khi khách tạo đơn. Khi tạo đơn, dữ liệu chính thức được ghi vào `don_hang` và `chi_tiet_don_hang`.

## Các file điều hướng chính

- [`auth/dangNhap.php`](./auth/dangNhap.php): đăng nhập và điều hướng theo vai trò.
- [`auth/dangKy.php`](./auth/dangKy.php): đăng ký khách hàng.
- [`admin/index.php`](./admin/index.php): router và menu quản trị.
- [`nguoiDung/index.php`](./nguoiDung/index.php): router và menu khách hàng.
- [`nguoiDung/xuLy.php`](./nguoiDung/xuLy.php): xử lý POST, giỏ hàng, tạo/hủy đơn và helper đường dẫn ảnh.

## Giới hạn cần lưu ý

- Chưa có tích hợp thanh toán trực tuyến; admin xác nhận thanh toán thủ công.
- Tài khoản game đang được giữ ở trạng thái `dang_thue` ngay khi tạo đơn chờ; đơn bị hủy sẽ giải phóng lại.
- Database hiện lưu mật khẩu đăng nhập dưới dạng văn bản thường. Đây chỉ phù hợp dữ liệu thử nghiệm; triển khai thực tế nên lưu mật khẩu website bằng `password_hash()` và xác thực bằng `password_verify()`.
- Chi tiết đơn hiển thị mật khẩu tài khoản game cho chủ đơn sau khi thanh toán. Cần bảo vệ các thông tin này và chỉ dùng tài khoản game dành riêng cho thuê.
- Trang hồ sơ khách hàng, đánh giá và tự động hủy đơn chờ quá hạn chưa được triển khai.
