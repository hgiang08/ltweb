
<?php
session_start();

// 1. Tạo mảng chứa thông tin sản phẩm
if (!isset($_SESSION['sanPham'])) {
    $_SESSION['sanPham'] = [
        [
            "ten" => "Áo dài thêu họa tiết vtc",
            "gia" => 122000,
            "hinh" => "https://i.pinimg.com/736x/ec/25/4b/ec254ba61dca43f996bf310f4e25b5a6.jpg"
        ],
        [
            "ten" => "Áo dài truyền thống",
            "gia" => 400000,
            "hinh" => "https://i.pinimg.com/1200x/4d/fe/67/4dfe67902d942916388b2a70e2908f51.jpg"
        ],
        [
            "ten" => "Áo dài",
            "gia" => 350000,
            "hinh" => "https://i.pinimg.com/1200x/b2/9a/37/b29a37be81d0def2fc07e56871e92251.jpg"
        ],
        [
            "ten" => "Áo dài hiện đại",
            "gia" => 564000,
            "hinh" => "https://i.pinimg.com/1200x/4f/40/e6/4f40e680537e42c54c3a89b739234ad8.jpg"
        ]
    ];
}

$sanPham = $_SESSION['sanPham'];

// 2. Lấy sản phẩm cần sửa
$spSua = null;
$vitri = "";

if (isset($_GET['sua'])) {
    $vitri = $_GET['sua'];

    if (isset($sanPham[$vitri])) {
        $spSua = $sanPham[$vitri];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>

    <style>
        .container {
            width: 95%;
            margin: 20px auto;
        }

        .container h3 {
            font-weight: normal;
            margin-bottom: 25px;
        }

        .product-list {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            width: 160px;
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .card p {
            margin: 5px 0;
            font-size: 14px;
        }

        .price {
            font-size: 13px;
        }

        .card button {
            margin-top: 5px;
            padding: 5px 10px;
            background: white;
            border: 1px solid #d4c35b;
            cursor: pointer;
        }

        .form input {
            display: block;
            margin: 10px 0;
            padding: 8px;
            width: 250px;
        }
    </style>
</head>

<body>

<div class="container">

    <h3>Quản lý sản phẩm</h3>

    <!-- FORM THÊM VÀ SỬA -->
    <form action="xulysp.php" method="POST" class="form">

        <input type="text" name="ten"
            placeholder="Tên sản phẩm"
            value="<?php echo htmlspecialchars($spSua['ten'] ?? ''); ?>"
            required>

        <input type="number" name="gia"
            placeholder="Giá sản phẩm"
            value="<?php echo $spSua['gia'] ?? ''; ?>"
            required>

        <input type="text" name="hinh"
            placeholder="Link hình ảnh"
            value="<?php echo htmlspecialchars($spSua['hinh'] ?? ''); ?>"
            required>

        <?php if ($spSua) { ?>

            <input type="hidden" name="vitri"
                value="<?php echo $vitri; ?>">

            <button type="submit" name="sua">Cập nhật</button>

            <a href="sanpham.php">Hủy</a>

        <?php } else { ?>

            <button type="submit" name="them">Thêm sản phẩm</button>

        <?php } ?>

    </form>

    <hr>

    <h3>Sản phẩm bán chạy</h3>

    <div class="product-list">

        <?php foreach ($sanPham as $i => $sp) { ?>

            <div class="card">

                <img src="<?php echo htmlspecialchars($sp['hinh']); ?>" alt="Áo dài">

                <p>
                    <?php echo htmlspecialchars($sp['ten']); ?>
                </p>

                <div class="price">
                    <?php echo number_format($sp['gia'], 0, ',', '.') . 'đ'; ?>
                </div>

                <!-- NÚT SỬA -->
                <a href="sanpham.php?sua=<?php echo $i; ?>">
                    <button type="button">Sửa</button>
                </a>

                <!-- NÚT XÓA -->
                <a href="xulysp.php?xoa=<?php echo $i; ?>"
                   onclick="return confirm('Bạn có chắc muốn xóa?')">
                    <button type="button">Xóa</button>
                </a>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
