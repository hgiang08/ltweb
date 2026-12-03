
<?php
session_start();

// Lấy danh sách sản phẩm
$sanPham = $_SESSION['sanPham'] ?? [];

// 1. XỬ LÝ THÊM SẢN PHẨM
if (isset($_POST['them'])) {

    $sanPham[] = [
        "ten" => $_POST['ten'],
        "gia" => $_POST['gia'],
        "hinh" => $_POST['hinh']
    ];

    $_SESSION['sanPham'] = $sanPham;

    header("Location: sanpham.php");
    exit;
}

// 2. XỬ LÝ SỬA SẢN PHẨM
if (isset($_POST['sua'])) {

    $vitri = $_POST['vitri'];

    if (isset($sanPham[$vitri])) {

        $sanPham[$vitri] = [
            "ten" => $_POST['ten'],
            "gia" => $_POST['gia'],
            "hinh" => $_POST['hinh']
        ];

        $_SESSION['sanPham'] = $sanPham;
    }

    header("Location: sanpham.php");
    exit;
}

// 3. XỬ LÝ XÓA SẢN PHẨM
if (isset($_GET['xoa'])) {

    $vitri = $_GET['xoa'];

    if (isset($sanPham[$vitri])) {

        unset($sanPham[$vitri]);

        // Đánh lại số thứ tự của mảng
        $sanPham = array_values($sanPham);

        $_SESSION['sanPham'] = $sanPham;
    }

    header("Location: sanpham.php");
    exit;
}
?>
