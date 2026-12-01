<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    session_start();
    $_SESSION['products'] = array(
        array(
            'name' => 'Mũ',
            'price' => 100000,
            'image' => 'https://bizweb.dktcdn.net/thumb/1024x1024/100/340/361/products/taixuong20241207t091055021330c-839f73d0-762a-4558-9ff1-206367a9b586.png?v=1742786264350'
        ),
        array(
            'name' => 'Áo',
            'price' => 200000,
            'image' => 'https://bizweb.dktcdn.net/thumb/1024x1024/100/340/361/products/taixuong20241207t091055021330c-839f73d0-762a-4558-9ff1-206367a9b586.png?v=1742786264350'
        ),
        array(
            'name' => 'Quần',
            'price' => 300000,
            'image' => 'https://bizweb.dktcdn.net/thumb/1024x1024/100/340/361/products/taixuong20241207t091055021330c-839f73d0-762a-4558-9ff1-206367a9b586.png?v=1742786264350'
        )
    );
    foreach ($_SESSION['products'] as $index => $item) {
        echo "Sản phẩm " . ($index + 1) . ":<br>";
        echo "Tên: " . $item['name'] . "<br>";
        echo "Giá: " . number_format($item['price']) . " VNĐ<br>";
        echo "<img src='" . $item['image'] . "' width='100'><br><br>";
    }
    ?>
</body>
</html>