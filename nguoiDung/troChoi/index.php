<?php
$tuKhoa = isset($_GET['tu_khoa']) ? trim($_GET['tu_khoa']) : '';
$idTheLoai = 0;
if (isset($_GET['the_loai']) && ctype_digit((string) $_GET['the_loai'])) {
    $idTheLoai = (int) $_GET['the_loai'];
}

$resultTheLoai = $conn->query("SELECT id, ten_the_loai FROM the_loai ORDER BY ten_the_loai");
if (!$resultTheLoai) {
    die("Không thể tải danh sách thể loại: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$sql = "SELECT tc.id, tc.ten_tro_choi, tc.mo_ta, tc.anh_bia, tc.gia_thue_ngay,
               tl.ten_the_loai,
               (SELECT COUNT(*) FROM tai_khoan_game tk
                WHERE tk.id_tro_choi = tc.id AND tk.trang_thai = 'dang_hoat_dong') AS so_tai_khoan
        FROM tro_choi tc
        LEFT JOIN the_loai tl ON tl.id = tc.id_the_loai
        WHERE (? = 0 OR tc.id_the_loai = ?)
          AND tc.ten_tro_choi LIKE ?
        ORDER BY tc.ten_tro_choi";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Không thể tải danh sách trò chơi: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
$tuKhoaTimKiem = '%' . $tuKhoa . '%';
$stmt->bind_param("iis", $idTheLoai, $idTheLoai, $tuKhoaTimKiem);
$stmt->execute();
$result = $stmt->get_result();
?>
<style>
    .danh-sach-tro-choi { max-width: 1200px; margin: 32px auto; padding: 0 24px; color: #f1faee; }
    .danh-sach-tro-choi h1 { color: #ffd166; }
    .luoi-tro-choi { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }
    .the-tro-choi { overflow: hidden; border: 2px solid #30363d; background: #10172a; box-shadow: 4px 4px 0 #070b16; }
    .anh-tro-choi { display: block; }
    .the-tro-choi img { display: block; width: 100%; height: 190px; object-fit: cover; background: #161b22; }
    .noi-dung-tro-choi { padding: 16px; }
    .noi-dung-tro-choi h2 { margin: 0 0 10px; color: #ffd166; font-size: 19px; }
    .mo-ta-tro-choi { min-height: 48px; color: #c4d1ce; line-height: 1.5; }
    .gia-tro-choi { color: #2ec4b6; font-weight: bold; }
    .bo-loc-tro-choi { display: flex; flex-wrap: wrap; align-items: end; gap: 12px; margin: 20px 0; padding: 16px; border: 2px solid #30363d; background: #10172a; }
    .bo-loc-tro-choi label { display: grid; gap: 6px; color: #ffd166; font-size: 13px; font-weight: bold; }
    .bo-loc-tro-choi input, .bo-loc-tro-choi select { min-width: 190px; padding: 10px; border: 2px solid #30363d; background: #0b1020; color: #f1faee; font: inherit; }
    .bo-loc-tro-choi input:focus, .bo-loc-tro-choi select:focus { outline: 2px solid #2ec4b6; outline-offset: 2px; }
    .nut-loc-tro-choi { padding: 10px 14px; border: 2px solid #e63946; background: #e63946; color: #fff; font: inherit; font-weight: bold; cursor: pointer; }
    .nut-loc-tro-choi:hover { background: #c92f3b; }
    .nut-xoa-bo-loc { padding: 10px 12px; border: 2px solid #2ec4b6; color: #2ec4b6; font-weight: bold; text-decoration: none; }
    .nut-xoa-bo-loc:hover { background: #1b7a6e; color: #fff; }
    .the-loai-tro-choi { color: #ffd166; font-size: 13px; }
    .form-them-gio { display: flex; flex-wrap: wrap; align-items: end; gap: 8px; margin-top: 16px; }
    .form-them-gio label { display: grid; gap: 5px; color: #ffd166; font-size: 12px; }
    .form-them-gio input { width: 74px; padding: 8px; border: 2px solid #30363d; background: #0b1020; color: #f1faee; }
    .nut-chinh, .nut-chi-tiet { padding: 9px 12px; border: 2px solid #e63946; background: #e63946; color: #fff; font: inherit; font-weight: bold; cursor: pointer; text-decoration: none; }
    .nut-chinh:hover { background: #c92f3b; }
    .nut-chi-tiet { display: inline-block; margin-top: 8px; border-color: #2ec4b6; background: #1b7a6e; }
    .nut-chi-tiet:hover { background: #176b60; }
    .het-hang { color: #ff9a9e; font-weight: bold; }
    @media (max-width: 700px) { .danh-sach-tro-choi { padding: 0 16px; } }
</style>

<main class="danh-sach-tro-choi">
    <h1>Trò chơi cho thuê</h1>
    <form class="bo-loc-tro-choi" method="GET" action="index.php">
        <input type="hidden" name="page_layout" value="troChoi.php">
        <label for="tu_khoa">
            Tìm theo tên game
            <input id="tu_khoa" type="search" name="tu_khoa"
                   value="<?php echo htmlspecialchars($tuKhoa, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="Nhập tên trò chơi">
        </label>
        <label for="the_loai">
            Lọc theo thể loại
            <select id="the_loai" name="the_loai">
                <option value="0">Tất cả thể loại</option>
                <?php while ($theLoai = $resultTheLoai->fetch_assoc()) { ?>
                    <option value="<?php echo (int) $theLoai['id']; ?>"
                        <?php echo $idTheLoai === (int) $theLoai['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($theLoai['ten_the_loai'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php } ?>
            </select>
        </label>
        <button class="nut-loc-tro-choi" type="submit">Tìm trò chơi</button>
        <a class="nut-xoa-bo-loc" href="index.php?page_layout=troChoi.php">Xóa bộ lọc</a>
    </form>

    <?php if ($result->num_rows === 0) { ?>
        <p>Không tìm thấy trò chơi phù hợp với bộ lọc.</p>
    <?php } else { ?>
        <p>Tìm thấy <?php echo (int) $result->num_rows; ?> trò chơi.</p>
        <section class="luoi-tro-choi">
            <?php while ($troChoi = $result->fetch_assoc()) { ?>
                <article class="the-tro-choi">
                    <?php $anhBia = duongDanAnhTroChoi($troChoi['anh_bia']); ?>
                    <?php if ($anhBia !== '') { ?>
                        <a class="anh-tro-choi" href="index.php?page_layout=chiTietTroChoi.php&id=<?php echo (int) $troChoi['id']; ?>">
                            <img src="<?php echo htmlspecialchars($anhBia, ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?php echo htmlspecialchars($troChoi['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?>">
                        </a>
                    <?php } ?>
                    <div class="noi-dung-tro-choi">
                        <h2>
                            <a href="index.php?page_layout=chiTietTroChoi.php&id=<?php echo (int) $troChoi['id']; ?>"
                               style="color: inherit; text-decoration: none;">
                                <?php echo htmlspecialchars($troChoi['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h2>
                        <?php if (!empty($troChoi['ten_the_loai'])) { ?>
                            <p class="the-loai-tro-choi"><?php echo htmlspecialchars($troChoi['ten_the_loai'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php } ?>
                        <p class="mo-ta-tro-choi"><?php echo htmlspecialchars($troChoi['mo_ta'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="gia-tro-choi"><?php echo number_format((float) $troChoi['gia_thue_ngay'], 0, ',', '.'); ?> đ / ngày</p>
                        <a class="nut-chi-tiet" href="index.php?page_layout=chiTietTroChoi.php&id=<?php echo (int) $troChoi['id']; ?>">Xem chi tiết</a>
                        <?php if ((int) $troChoi['so_tai_khoan'] > 0) { ?>
                            <form class="form-them-gio" method="POST" action="index.php?page_layout=troChoi.php">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="trang_quay_lai" value="troChoi.php">
                                <input type="hidden" name="action" value="them_vao_gio">
                                <input type="hidden" name="id_tro_choi" value="<?php echo (int) $troChoi['id']; ?>">
                                <label>
                                    Số ngày thuê
                                    <input type="number" name="so_ngay" value="1" min="1" max="30" required>
                                </label>
                                <button class="nut-chinh" type="submit">
                                    <?php echo $isLoggedIn ? 'Thêm vào giỏ' : 'Đăng nhập để thêm vào giỏ'; ?>
                                </button>
                            </form>
                        <?php } else { ?>
                            <p class="het-hang">Tạm hết tài khoản cho thuê</p>
                        <?php } ?>
                    </div>
                </article>
            <?php } ?>
        </section>
    <?php } ?>
</main>
<?php $stmt->close(); ?>