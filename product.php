<?php
// 1. Tạo mảng chứa thông tin sản phẩm
$sanPham = [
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
    </style>
</head>

<body>

<div class="container">

    <h3>Sản phẩm bán chạy</h3>

    <div class="product-list">

        <?php foreach ($sanPham as $sp) { ?>

            <div class="card">

                <img src="<?php echo $sp['hinh']; ?>" alt="Áo dài">

                <p>
                    <?php echo $sp['ten']; ?>
                </p>

                <div class="price">
                    <?php echo number_format($sp['gia'], 0, ',', '.') . 'đ'; ?>
                </div>

                <button>🛒</button>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>