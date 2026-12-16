<?php
$loi = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idTroChoi = isset($_POST['id_tro_choi']) ? (int) $_POST['id_tro_choi'] : 0;
    $tenDangNhap = isset($_POST['ten_dang_nhap']) ? trim($_POST['ten_dang_nhap']) : "";
    $matKhau = isset($_POST['mat_khau']) ? trim($_POST['mat_khau']) : "";
    $trangThai = isset($_POST['trang_thai']) ? $_POST['trang_thai'] : "";
    $trangThaiHopLe = ['dang_hoat_dong', 'dang_thue', 'bao_tri'];

    if ($idTroChoi > 0 && $tenDangNhap !== "" && $matKhau !== "" && in_array($trangThai, $trangThaiHopLe, true)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO tai_khoan_game (id_tro_choi, ten_dang_nhap, mat_khau, trang_thai) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            $loi = "Không thể chuẩn bị truy vấn: " . $conn->error;
        } else {
            mysqli_stmt_bind_param($stmt, "isss", $idTroChoi, $tenDangNhap, $matKhau, $trangThai);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?page_layout=taiKhoanGame.php");
                exit;
            }
            $loi = "Thêm tài khoản game thất bại: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    } else {
        $loi = "Vui lòng nhập đầy đủ thông tin hợp lệ.";
    }
}

$games = mysqli_query($conn, "SELECT id, ten_tro_choi FROM tro_choi ORDER BY ten_tro_choi");
if (!$games) {
    die("Không thể tải danh sách trò chơi: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
?>
<style>
    .form-quan-ly { max-width: 560px; margin: 32px auto; padding: 24px; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; font-family: Arial, sans-serif; }
    .form-quan-ly h1 { font-size: 25px; }
    .form-quan-ly label { display: block; margin: 14px 0 6px; font-weight: bold; }
    .form-quan-ly input, .form-quan-ly select { box-sizing: border-box; width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; }
    .form-quan-ly button { margin-top: 18px; padding: 10px 16px; border: 0; border-radius: 6px; background: #2563eb; color: #fff; cursor: pointer; }
    .loi { color: #b42318; }
    .nut-quay-lai {
        display: inline-block;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: #fff;
        color: #374151;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
    }
    .nut-quay-lai:hover { background: #f3f4f6; color: #1f2937; }
</style>
<form class="form-quan-ly" method="POST" action="index.php?page_layout=themTaiKhoanGame.php">
    <a class="nut-quay-lai" href="index.php?page_layout=taiKhoanGame.php">← Quay lại danh sách</a>
    <h1>Thêm tài khoản game</h1>
    <?php if ($loi !== "") { ?><p class="loi"><?php echo htmlspecialchars($loi, ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
    <label for="id_tro_choi">Trò chơi</label>
    <select id="id_tro_choi" name="id_tro_choi" required>
        <option value="">Chọn trò chơi</option>
        <?php while ($game = mysqli_fetch_assoc($games)) { ?>
            <option value="<?php echo (int) $game['id']; ?>" <?php if (isset($idTroChoi) && $idTroChoi === (int) $game['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($game['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php } ?>
    </select>
    <label for="ten_dang_nhap">Tên đăng nhập</label>
    <input id="ten_dang_nhap" type="text" name="ten_dang_nhap" value="<?php echo isset($tenDangNhap) ? htmlspecialchars($tenDangNhap, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
    <label for="mat_khau">Mật khẩu</label>
    <input id="mat_khau" type="text" name="mat_khau" required>
    <label for="trang_thai">Trạng thái</label>
    <select id="trang_thai" name="trang_thai">
        <option value="dang_hoat_dong">Đang hoạt động</option>
        <option value="dang_thue">Đang thuê</option>
        <option value="bao_tri">Bảo trì</option>
    </select>
    <button type="submit">Thêm tài khoản</button>
</form>
