# Web Rent Game

Web Rent Game là ứng dụng PHP và MySQL cho phép quản trị viên quản lý trò chơi, tài khoản game và đơn thuê; khách hàng có thể xem trò chơi, thêm vào giỏ hàng và theo dõi đơn hàng.

## Công nghệ

- PHP chạy trên Apache, ví dụ Laragon.
- MySQL hoặc MariaDB.
- HTML và CSS viết trực tiếp trong các trang PHP.
- Session PHP dùng để lưu thông tin đăng nhập và giỏ hàng.

## Cài đặt và chạy

### Yêu cầu

- Laragon hoặc môi trường tương đương có Apache, PHP và MySQL/MariaDB.
- Đặt mã nguồn trong thư mục web root. Với Laragon mặc định, đường dẫn là `C:\laragon\www\web-rent-game`.

### Các bước cài đặt

1. Mở Laragon và khởi động **Apache** cùng **MySQL**.
2. Mở phpMyAdmin hoặc HeidiSQL, chạy toàn bộ file [`database.sql`](./database.sql). File này tạo database `web_rent_game`, các bảng và event tự động chuyển tài khoản game hết hạn sang bảo trì.
3. Sau khi tạo cấu trúc database thành công, chạy [`du_lieu_mau.sql`](./du_lieu_mau.sql) nếu muốn có dữ liệu và tài khoản mẫu để thử nghiệm. Không chạy lại file này trên database đã có dữ liệu mẫu vì các bản ghi có thể bị trùng.
4. Mở [`config/connect.php`](./config/connect.php), kiểm tra host, username, password và tên database. Cấu hình mặc định trong dự án là `localhost`, user `root`, mật khẩu để trống và database `web_rent_game`; sửa lại nếu MySQL của bạn dùng thông tin khác.
5. Mở trang đăng nhập tại `http://localhost/web-rent-game/auth/dangNhap.php`. Có thể xem trang khách mà chưa đăng nhập tại `http://localhost/web-rent-game/nguoiDung/index.php`; trang danh sách trò chơi là `http://localhost/web-rent-game/nguoiDung/index.php?page_layout=troChoi.php`.
6. Nếu đã nạp dữ liệu mẫu, có thể đăng nhập thử bằng khách hàng `khachhang01` / `123456` hoặc quản trị viên `admin01` / `admin123`. Đây là mật khẩu mẫu dạng văn bản thường, chỉ dùng trong môi trường thử nghiệm.
7. Để tự động chuyển tài khoản hết hạn sang bảo trì, MySQL Event Scheduler phải được bật và tài khoản MySQL cần đủ quyền để tạo event. Kiểm tra `event_scheduler` sau khi MySQL khởi động; event này chạy mỗi phút. Nếu chỉ muốn thử các chức năng còn lại, ứng dụng vẫn có thể chạy khi event scheduler chưa bật.

## Cấu trúc dự án

```text
web-rent-game/
├── admin/                 # Trang và chức năng quản trị
│   ├── danhmuc/           # Quản lý thể loại
│   ├── danhGia/           # Quản lý đánh giá game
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
- Xem trang chủ, danh sách và chi tiết trò chơi mà không cần đăng nhập.
- Xem danh sách trò chơi, ảnh bìa, mô tả, giá thuê và số tài khoản sẵn sàng.
- Tìm trò chơi theo từ khóa tên game và lọc danh sách theo thể loại.
- Mở trang chi tiết trò chơi.
- Chọn số ngày thuê từ 1 đến 30 và thêm trò chơi vào giỏ.
- Xem giỏ, cập nhật số ngày hoặc xóa trò chơi.
- Tạo đơn thuê, xem lịch sử và chi tiết đơn.
- Chọn MoMo, VNPay hoặc chuyển khoản khi tạo đơn.
- Hủy đơn khi đơn vẫn đang chờ thanh toán.
- Xem và gửi đánh giá game đã thuê sau khi đơn được thanh toán.
- Xem thông tin đăng nhập tài khoản game sau khi đơn đã được admin xác nhận thanh toán.
- Xem và cập nhật họ tên, tên tài khoản, email, ngày sinh; có thể đổi mật khẩu.

### Quản trị viên

- Xem tổng quan số liệu quản trị.
- Thêm, xem, sửa và xóa tài khoản người dùng.
- Quản lý thể loại trò chơi.
- Thêm, xem, sửa và xóa trò chơi, bao gồm ảnh bìa và giá thuê.
- Quản lý tài khoản game trong kho: thêm, xem, sửa trạng thái hoặc xóa.
- Xem đơn hàng và chi tiết đơn.
- Xác nhận đơn chờ thanh toán thành đã thanh toán hoặc hủy đơn.
- Xem danh sách và xóa đánh giá của khách hàng.

## Các luồng chức năng quan trọng

### Admin thêm trò chơi và tài khoản cho thuê

1. Admin đăng nhập và mở mục **Danh mục** để tạo thể loại nếu thể loại cần dùng chưa có.
2. Mở mục **Trò chơi**, chọn thêm trò chơi và nhập tên, mô tả, giá thuê mỗi ngày, thể loại và ảnh bìa.
3. Ảnh được tải lên thư mục `admin/troChoi/images/`; thông tin trò chơi được lưu ở bảng `tro_choi`.
4. Mở mục **Tài khoản game**, thêm tài khoản đăng nhập thực tế và liên kết tài khoản đó với trò chơi vừa tạo. Tài khoản ở trạng thái `dang_hoat_dong` mới được tính là sẵn sàng cho thuê.
5. Trò chơi hiển thị cho khách ở trang danh sách. Nếu chưa có tài khoản hoạt động, khách sẽ thấy trạng thái tạm hết tài khoản.

> Bản dữ liệu mẫu hiện có thể đặt ảnh dưới dạng `/images/ten-anh.jpg`; helper trong `nguoiDung/index.php` lấy tên file và trỏ tới thư mục ảnh admin. Khi thêm game qua trang admin, đường dẫn thường được lưu dạng `troChoi/images/ten-anh.jpg`.

### Khách chọn trò chơi và thêm vào giỏ

1. Khách có thể mở trang chủ, danh sách game và trang chi tiết mà chưa cần đăng nhập. Khi đăng nhập, `auth/dangNhap.php` lưu ID, username và vai trò vào session.
2. Danh sách lấy thông tin trò chơi từ `tro_choi`, tên thể loại từ `the_loai` và đếm số tài khoản `dang_hoat_dong` tương ứng trong `tai_khoan_game`.
3. Khách có thể nhập một phần tên game và/hoặc chọn thể loại rồi bấm **Tìm trò chơi**. Hai điều kiện được kết hợp; **Xóa bộ lọc** trở lại toàn bộ danh sách.
4. Khách có thể bấm ảnh, tên trò chơi hoặc **Xem chi tiết** để xem trang chi tiết theo ID.
5. Chọn số ngày thuê (1–30) và bấm **Thêm vào giỏ**. Nếu chưa đăng nhập, hệ thống lưu yêu cầu tạm trong session và chuyển khách tới trang đăng nhập. Sau khi đăng nhập, hệ thống kiểm tra lại game còn tài khoản hoạt động hay không rồi mới thêm vào giỏ.
6. Giỏ hàng được lưu trong session theo ID trò chơi và số ngày, không ghi vào database ở bước này. Thêm lại cùng trò chơi sẽ cập nhật số ngày, không tạo dòng trùng. Giá thuê được đọc lại từ database thay vì tin giá gửi từ trình duyệt.
7. Tại trang giỏ, khách đã đăng nhập có thể cập nhật số ngày, xóa trò chơi hoặc tiếp tục sang bước xác nhận.

### Cơ chế lọc và tìm kiếm game

1. Danh sách thể loại trong ô chọn được truy vấn từ bảng `the_loai`, nên thể loại mới do admin thêm sẽ tự xuất hiện.
2. Khi khách nhập từ khóa hoặc chọn thể loại rồi bấm **Tìm trò chơi**, biểu mẫu gửi các giá trị `tu_khoa` và `the_loai` lên URL bằng phương thức `GET`. Vì vậy bộ lọc có thể được tải lại hoặc chia sẻ qua URL.
3. Trang danh sách đọc các giá trị đó: từ khóa được bỏ khoảng trắng ở hai đầu; ID thể loại chỉ được nhận nếu là số hợp lệ. ID `0` nghĩa là không giới hạn thể loại.
4. PHP dùng câu lệnh SQL có tham số để tìm trong bảng `tro_choi`, nối với `the_loai` để lấy tên thể loại. Nếu có từ khóa, điều kiện `LIKE` với `%từ_khóa%` tìm phần tên game có chứa chuỗi đã nhập; nếu có thể loại, điều kiện ID thể loại cũng được áp dụng. Khi cùng có cả hai, game phải thỏa mãn cả hai điều kiện.
5. Kết quả được sắp xếp theo tên trò chơi. Bộ lọc chỉ thay đổi danh sách hiển thị, không sửa dữ liệu database hay nội dung giỏ hàng. Nút **Xóa bộ lọc** mở lại trang danh sách mà không truyền từ khóa và thể loại.

Với dữ liệu mẫu hiện tại, các thể loại được lấy từ database gồm Hành động - Phiêu lưu, Nhập vai (RPG), Thể thao, Kinh dị - Sinh tồn và Bắn súng (FPS / Battle Royale).

### Khách gửi đánh giá và Admin quản lý

1. Danh sách đánh giá và điểm trung bình được hiển thị trên trang chi tiết game; khách có thể xem mà chưa cần đăng nhập.
2. Để gửi đánh giá, khách phải đăng nhập và có ít nhất một đơn chứa game đó ở trạng thái `da_thanh_toan`. Đơn chờ thanh toán hoặc đã hủy không đủ điều kiện.
3. Khách chọn từ 1 đến 5 sao và nhập nội dung. Server kiểm tra dữ liệu, xác nhận lại lịch sử đơn đã thanh toán rồi lưu đánh giá vào bảng `danh_gia` với ID khách, ID game, số sao, bình luận và thời gian.
4. Mỗi khách chỉ được có một đánh giá cho mỗi game. Ràng buộc duy nhất trên cặp `(id_nguoi_dung, id_tro_choi)` trong database ngăn đánh giá trùng; giao diện cũng báo nếu khách đã đánh giá.
5. Admin mở mục **Đánh giá** để xem game, khách gửi, số sao, nội dung và thời gian. Admin có thể xóa đánh giá không phù hợp; xóa khỏi bảng `danh_gia` cũng làm đánh giá đó biến mất khỏi trang chi tiết game.

### Cơ chế giỏ hàng lưu trong session

1. PHP tạo một session cho trình duyệt và gắn với một mã session (thường được giữ trong cookie). Dữ liệu giỏ nằm phía máy chủ trong `$_SESSION`; trình duyệt chỉ gửi mã session để PHP tìm lại dữ liệu tương ứng, không gửi toàn bộ giỏ hàng làm nguồn dữ liệu đáng tin cậy.
2. Giỏ được lưu dưới khóa `$_SESSION['gio_hang']` dưới dạng mảng kết hợp: khóa là ID trò chơi, giá trị là số ngày thuê. Ví dụ: `[2 => 3, 5 => 1]` nghĩa là game ID 2 thuê 3 ngày và game ID 5 thuê 1 ngày. Giỏ chỉ thuộc session hiện tại, không phải bảng trong MySQL.
3. Khi thêm game, server kiểm tra ID, số ngày (1–30) và sự tồn tại của ít nhất một tài khoản game ở trạng thái `dang_hoat_dong`, rồi ghi/cập nhật cặp ID–số ngày trong session. Thêm lại cùng một game thay số ngày của mục đó thay vì tạo mục trùng.
4. Khách chưa đăng nhập vẫn có thể xem game. Nếu bấm thêm giỏ, hệ thống tạm giữ ID game và số ngày trong session, chuyển tới trang đăng nhập, rồi kiểm tra lại khả dụng sau khi đăng nhập trước khi đưa game vào `gio_hang`. Các trang giỏ và thanh toán yêu cầu đăng nhập.
5. Khi xem giỏ, ứng dụng dùng ID trong session để truy vấn lại tên game, giá thuê và số lượng tài khoản còn hoạt động từ database. Thành tiền được tính từ giá hiện tại nhân số ngày; giá không được lưu trong session nên thay đổi giá trong database sẽ được phản ánh khi tải lại giỏ.
6. Các thao tác cập nhật số ngày và xóa game sửa mảng session rồi lưu lại vào `$_SESSION['gio_hang']`. Nếu trò chơi không còn tồn tại, mục đó được bỏ khỏi giỏ. Nếu game hết tài khoản sau khi thêm, giỏ vẫn hiển thị cảnh báo và không cho tiếp tục thanh toán cho tới khi khách xử lý mục đó.
7. Khi tạo đơn thành công, dữ liệu đơn và chi tiết thuê được commit vào database rồi khóa `gio_hang` trong session bị xóa. Nếu tạo đơn thất bại và transaction rollback, giỏ không bị xóa để khách có thể thử lại.
8. Session không đồng bộ giữa các trình duyệt/thiết bị. Thời gian tồn tại phụ thuộc cấu hình PHP và cách session được dọn; không nên xem session như nơi lưu đơn hàng lâu dài. Sau khi tạo đơn, thông tin chính thức được lưu trong các bảng `don_hang` và `chi_tiet_don_hang`.

### Giỏ hàng tạo đơn và thanh toán

1. Khách đăng nhập, mở bước xác nhận và chọn `momo`, `vnpay` hoặc `chuyen_khoan`. Hệ thống tính lại tổng tiền từ giá trong `tro_choi`, đồng thời kiểm tra mỗi game vẫn còn tài khoản hoạt động. Chọn phương thức ở đây chỉ ghi nhận lựa chọn, chưa chuyển tiền qua cổng thanh toán.
2. Khi khách bấm **Tạo đơn hàng**, hệ thống mở transaction, khóa các tài khoản khả dụng trong `tai_khoan_game` để tránh hai đơn cùng lấy một tài khoản, rồi tính tổng tiền từ giá hiện tại và số ngày thuê.
3. Hệ thống thêm một bản ghi vào `don_hang`, gồm khách đặt (`id_nguoi_dung`), tổng tiền (`tong_tien`), phương thức (`phuong_thuc_tt`) và trạng thái ban đầu `cho_thanh_toan`. Đây là bảng lưu thông tin tổng quan của đơn.
4. Với mỗi game được thuê, hệ thống đổi trạng thái tài khoản đã chọn trong `tai_khoan_game` từ `dang_hoat_dong` sang `dang_thue`, rồi thêm một bản ghi liên kết đơn với tài khoản vào `chi_tiet_don_hang`. Bảng chi tiết lưu `id_don_hang`, `id_tai_khoan_game`, `ngay_bat_dau` và `ngay_het_han`.
5. Nếu mọi thao tác thành công, transaction được commit và giỏ hàng trong session được xóa. Nếu thiếu tài khoản hoặc có lỗi cơ sở dữ liệu, transaction rollback để không lưu dở đơn, chi tiết và trạng thái tài khoản.
6. Khách thực hiện thanh toán bên ngoài ứng dụng theo phương thức đã chọn. Không có bảng thanh toán riêng được ghi ở bước này; hiện tại `ma_giao_dich` trong `don_hang` chưa được ứng dụng sử dụng và hệ thống không tự nhận kết quả từ MoMo/VNPay/ngân hàng.
7. Admin kiểm tra tiền đã nhận bên ngoài ứng dụng, mở đơn trong trang quản trị và cập nhật trạng thái. Khi xác nhận `da_thanh_toan`, hệ thống cập nhật `don_hang.trang_thai`; đồng thời cập nhật `ngay_bat_dau` và `ngay_het_han` của các dòng liên quan trong `chi_tiet_don_hang` để thời hạn thuê bắt đầu từ lúc xác nhận. Thời lượng thuê ban đầu được giữ nguyên.
8. Khi đơn đã `da_thanh_toan`, khách là chủ đơn mới xem được thông tin đăng nhập tài khoản game. Tài khoản trong `tai_khoan_game` vẫn ở trạng thái `dang_thue` trong suốt thời gian thuê.
9. Nếu khách hủy đơn đang `cho_thanh_toan`, hoặc admin cập nhật đơn đang chờ sang `da_huy`, trạng thái đơn được ghi trong `don_hang.trang_thai`; các tài khoản của đơn được trả về `dang_hoat_dong` trong `tai_khoan_game`. Đơn đã thanh toán không thể hủy bằng thao tác hủy của khách.
10. Event MySQL chạy mỗi phút, đối chiếu `chi_tiet_don_hang` với đơn `da_thanh_toan`. Khi thuê hết hạn, event đổi trạng thái tài khoản tương ứng trong `tai_khoan_game` sang `bao_tri`. Admin kiểm tra/đổi mật khẩu rồi có thể cập nhật tài khoản về `dang_hoat_dong` để cho thuê lại.

## Mô hình dữ liệu

- `nguoi_dung`: tài khoản đăng nhập và vai trò (`khach_hang`, `admin`).
- `the_loai`: thể loại game.
- `tro_choi`: thông tin trò chơi, ảnh, giá/ngày và thể loại.
- `tai_khoan_game`: thông tin đăng nhập game được cho thuê và trạng thái (`dang_hoat_dong`, `dang_thue`, `bao_tri`).
- `don_hang`: khách đặt thuê, tổng tiền, phương thức và trạng thái (`cho_thanh_toan`, `da_thanh_toan`, `da_huy`).
- `chi_tiet_don_hang`: tài khoản game cụ thể trong đơn cùng thời gian bắt đầu/kết thúc thuê.
- `danh_gia`: đánh giá game gồm khách gửi, game, số sao, bình luận và thời gian; mỗi khách chỉ đánh giá một lần cho mỗi game.

Giỏ hàng chưa lưu vào database: nó thuộc session của khách cho tới khi khách tạo đơn. Cơ chế lưu giỏ và lọc game được mô tả ở các mục trên. Khi tạo đơn, thông tin tổng quan và phương thức được ghi vào `don_hang`, các tài khoản cùng khoảng thời gian thuê được ghi vào `chi_tiet_don_hang`, còn trạng thái từng tài khoản nằm trong `tai_khoan_game`. Trạng thái đơn hàng không được lưu ở bảng chi tiết.

## Các file điều hướng chính

- [`auth/dangNhap.php`](./auth/dangNhap.php): đăng nhập và điều hướng theo vai trò.
- [`auth/dangKy.php`](./auth/dangKy.php): đăng ký khách hàng.
- [`admin/index.php`](./admin/index.php): router và menu quản trị.
- [`nguoiDung/index.php`](./nguoiDung/index.php): router khách hàng, trang công khai, menu và helper đường dẫn ảnh.
- [`nguoiDung/xuLy.php`](./nguoiDung/xuLy.php): xử lý POST, giỏ hàng và tạo/hủy đơn.

## Giới hạn cần lưu ý

- Chưa có tích hợp thanh toán trực tuyến; admin xác nhận thanh toán thủ công.
- Chọn MoMo, VNPay hoặc chuyển khoản chỉ ghi nhận phương thức khách chọn, chưa tự chuyển sang cổng thanh toán.
- Giỏ hàng, tạo đơn, lịch sử đơn và hồ sơ tài khoản yêu cầu khách đăng nhập.
- Tài khoản game đang được giữ ở trạng thái `dang_thue` ngay khi tạo đơn chờ; đơn bị hủy sẽ giải phóng lại.
- Database hiện lưu mật khẩu đăng nhập dưới dạng văn bản thường. Đây chỉ phù hợp dữ liệu thử nghiệm; triển khai thực tế nên lưu mật khẩu website bằng `password_hash()` và xác thực bằng `password_verify()`.
- Chi tiết đơn hiển thị mật khẩu tài khoản game cho chủ đơn sau khi thanh toán. Cần bảo vệ các thông tin này và chỉ dùng tài khoản game dành riêng cho thuê.
- Chưa có chức năng sửa đánh giá của khách hoặc ẩn đánh giá tạm thời; Admin có thể xóa đánh giá.
- Tự động hủy đơn chờ quá hạn chưa được triển khai.
