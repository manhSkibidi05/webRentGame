<style>
    .quan-ly-tai-khoan {
        max-width: 1200px;
        margin: 32px auto;
        padding: 0 24px;
        color: #1f2937;
        font-family: Arial, sans-serif;
    }
    .quan-ly-tai-khoan h1 {
        margin-bottom: 16px;
        font-size: 26px;
    }
    .nut-them,
    .nut-sua,
    .nut-xoa {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
    }
    .nut-them {
        margin-bottom: 16px;
        background: #2563eb;
        color: #fff;
    }
    .nut-sua {
        background: #e5e7eb;
        color: #1f2937;
    }
    .nut-xoa {
        background: #fee2e2;
        color: #991b1b;
        margin-left: 4px;
    }
    .bang-tai-khoan {
        overflow-x: auto;
    }
    .bang-tai-khoan table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }
    .bang-tai-khoan th,
    .bang-tai-khoan td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    .bang-tai-khoan th {
        background: #f3f4f6;
        color: #374151;
    }
    @media (max-width: 700px) {
        .quan-ly-tai-khoan {
            padding: 0 12px;
        }
    }
</style>

<main class="quan-ly-tai-khoan">
    <h1>Quản lý tài khoản người dùng</h1>
    <a class="nut-them" href="index.php?page_layout=them.php">Thêm tài khoản khách hàng</a>

    <?php
    $sql = "SELECT * FROM nguoi_dung";
    $result = mysqli_query($conn, $sql);
    ?>

    <div class="bang-tai-khoan">
        <table>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Ngày sinh</th>
                <th>Vai trò</th>
                <th>Thao tác</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo (int) $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['ho_ten'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['ngay_sinh'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <?php
                    if (isset($_SESSION['id']) && $_SESSION['id'] == $row['id']) {
                        echo 'Admin hiện tại';
                    } else {
                        echo htmlspecialchars($row['vai_tro'], ENT_QUOTES, 'UTF-8');
                    }
                    ?>
                </td>
                <td>
                    <?php if (!isset($_SESSION['id']) || $_SESSION['id'] != $row['id']) { ?>
                        <a href="index.php?page_layout=capNhat.php&id=<?php echo (int) $row['id']; ?>" class="nut-sua">Cập nhật</a>
                        <a href="index.php?page_layout=xoa.php&id=<?php echo (int) $row['id']; ?>" class="nut-xoa" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">Xóa</a>
                    <?php } ?>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>
</main>
