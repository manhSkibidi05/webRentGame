<?php
$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$loi = "";

if ($id < 1) {
    echo "<p>ID tài khoản game không hợp lệ.</p>";
    return;
}

$stmt = mysqli_prepare($conn, "SELECT id_tro_choi, ten_dang_nhap, mat_khau, trang_thai FROM tai_khoan_game WHERE id = ?");
if (!$stmt) {
    die("Không thể chuẩn bị truy vấn: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$taiKhoan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$taiKhoan) {
    echo "<p>Không tìm thấy tài khoản game.</p>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idTroChoi = isset($_POST['id_tro_choi']) ? (int) $_POST['id_tro_choi'] : 0;
    $tenDangNhap = isset($_POST['ten_dang_nhap']) ? trim($_POST['ten_dang_nhap']) : "";
    $matKhau = isset($_POST['mat_khau']) ? trim($_POST['mat_khau']) : "";
    $trangThai = isset($_POST['trang_thai']) ? $_POST['trang_thai'] : "";
    $trangThaiHopLe = ['dang_hoat_dong', 'dang_thue', 'bao_tri'];

    if ($idTroChoi > 0 && $tenDangNhap !== "" && $matKhau !== "" && in_array($trangThai, $trangThaiHopLe, true)) {
        $stmt = mysqli_prepare($conn, "UPDATE tai_khoan_game SET id_tro_choi = ?, ten_dang_nhap = ?, mat_khau = ?, trang_thai = ? WHERE id = ?");
        if (!$stmt) {
            $loi = "Không thể chuẩn bị truy vấn: " . $conn->error;
        } else {
            mysqli_stmt_bind_param($stmt, "isssi", $idTroChoi, $tenDangNhap, $matKhau, $trangThai, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?page_layout=taiKhoanGame.php");
                exit;
            }
            $loi = "Cập nhật tài khoản game thất bại: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
        $taiKhoan['id_tro_choi'] = $idTroChoi;
        $taiKhoan['ten_dang_nhap'] = $tenDangNhap;
        $taiKhoan['mat_khau'] = $matKhau;
        $taiKhoan['trang_thai'] = $trangThai;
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
<form class="form-quan-ly" method="POST" action="index.php?page_layout=capNhatTaiKhoanGame.php&id=<?php echo $id; ?>">
    <a class="nut-quay-lai" href="index.php?page_layout=taiKhoanGame.php">← Quay lại danh sách</a>
    <h1>Cập nhật tài khoản game</h1>
    <?php if ($loi !== "") { ?><p class="loi"><?php echo htmlspecialchars($loi, ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
    <label for="id_tro_choi">Trò chơi</label>
    <select id="id_tro_choi" name="id_tro_choi" required>
        <?php while ($game = mysqli_fetch_assoc($games)) { ?>
            <option value="<?php echo (int) $game['id']; ?>" <?php if ((int) $taiKhoan['id_tro_choi'] === (int) $game['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($game['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php } ?>
    </select>
    <label for="ten_dang_nhap">Tên đăng nhập</label>
    <input id="ten_dang_nhap" type="text" name="ten_dang_nhap" value="<?php echo htmlspecialchars($taiKhoan['ten_dang_nhap'], ENT_QUOTES, 'UTF-8'); ?>" required>
    <label for="mat_khau">Mật khẩu</label>
    <input id="mat_khau" type="text" name="mat_khau" value="<?php echo htmlspecialchars($taiKhoan['mat_khau'], ENT_QUOTES, 'UTF-8'); ?>" required>
    <label for="trang_thai">Trạng thái</label>
    <select id="trang_thai" name="trang_thai">
        <option value="dang_hoat_dong" <?php if ($taiKhoan['trang_thai'] === 'dang_hoat_dong') echo 'selected'; ?>>Đang hoạt động</option>
        <option value="dang_thue" <?php if ($taiKhoan['trang_thai'] === 'dang_thue') echo 'selected'; ?>>Đang thuê</option>
        <option value="bao_tri" <?php if ($taiKhoan['trang_thai'] === 'bao_tri') echo 'selected'; ?>>Bảo trì</option>
    </select>
    <button type="submit">Lưu thay đổi</button>
</form>
