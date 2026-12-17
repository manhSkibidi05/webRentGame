<style>
    .quan-ly-danh-muc {
        max-width: 1200px;
        margin: 32px auto;
        padding: 0 24px;
        color: #1f2937;
        font-family: Arial, sans-serif;
    }
    .quan-ly-danh-muc h1 {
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
    .bang-danh-muc {
        overflow-x: auto;
    }
    .bang-danh-muc table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }
    .bang-danh-muc th,
    .bang-danh-muc td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    .bang-danh-muc th {
        background: #f3f4f6;
        color: #374151;
    }
    @media (max-width: 700px) {
        .quan-ly-danh-muc {
            padding: 0 12px;
        }
    }
</style>

<main class="quan-ly-danh-muc">
    <h1>Quản lý danh mục</h1>
    <a class="nut-them" href="index.php?page_layout=themdanhmuc.php">Thêm thể loại</a>

    <?php
    $sql = "SELECT * FROM the_loai ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    ?>

    <div class="bang-danh-muc">
        <table>
            <tr>
                <th>ID</th>
                <th>Tên thể loại</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['ten_the_loai'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a class="nut-sua" href="index.php?page_layout=capnhatdanhmuc.php&id=<?php echo (int) $row['id']; ?>">Sửa</a>
                        <a class="nut-xoa" href="index.php?page_layout=xoadanhmuc.php&id=<?php echo (int) $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa thể loại này?')">Xóa</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</main>
