<?php
session_start();
// Tạo danh sách sản phẩm nếu chưa có
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
// Lấy danh sách sản phẩm
$products = $_SESSION['products'];
// Kiểm tra có đang sửa sản phẩm không
$editIndex = $_GET['edit'] ?? -1;
// Lấy thông tin sản phẩm cần sửa
$name = "";
$price = "";
if ($editIndex != -1 && isset($products[$editIndex])) {
    $name = $products[$editIndex]['name'];
    $price = $products[$editIndex]['price'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>

    <h1>Quản lý sản phẩm</h1>

    <!-- Form thêm hoặc sửa -->
    <form action="process.php" method="POST">
        <input type="hidden" name="index" value="<?= $editIndex ?>">
        <label>Tên sản phẩm:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
        <br><br>

        <label>Giá sản phẩm:</label>
        <input type="number" name="price" value="<?= htmlspecialchars((string)$price) ?>" required>
        <br><br>

        <button type="submit" name="action"
                value="<?= $editIndex == -1 ? 'add' : 'update' ?>">
            <?= $editIndex == -1 ? 'Thêm sản phẩm' : 'Cập nhật' ?>
        </button>

        <?php if ($editIndex != -1): ?>
            <a href="index.php">Hủy sửa</a>
        <?php endif; ?>

    </form>

    <h2>Danh sách sản phẩm</h2>
    <?php foreach ($products as $index => $product): ?>
        <p>
            <?= htmlspecialchars($product['name']) ?> -
            <?= htmlspecialchars((string)$product['price']) ?> VNĐ
            <a href="index.php?edit=<?= $index ?>">Sửa</a>
            <a href="process.php?action=delete&index=<?= $index ?>"
               onclick="return confirm('Bạn có muốn xóa không?')">
                Xóa
            </a>
        </p>

    <?php endforeach; ?>

</body>
</html>
