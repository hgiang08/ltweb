<?php
session_start();
// Lấy danh sách sản phẩm
$products = $_SESSION['products'] ?? [];
// Lấy hành động người dùng chọn
$action = $_REQUEST['action'] ?? '';
// Lấy vị trí sản phẩm
$index = $_REQUEST['index'] ?? -1;
// THÊM SẢN PHẨM
if ($action == 'add') {

    $name = $_POST['name'];
    $price = $_POST['price'];

    $products[] = [
        'name' => $name,
        'price' => $price
    ];
}
// SỬA SẢN PHẨM
if ($action == 'update') {

    $name = $_POST['name'];
    $price = $_POST['price'];

    if (isset($products[$index])) {
        $products[$index] = [
            'name' => $name,
            'price' => $price
        ];
    }
}
// XÓA SẢN PHẨM
if ($action == 'delete') {

    if (isset($products[$index])) {
        unset($products[$index]);
    }
}
// Lưu lại danh sách sản phẩm
$_SESSION['products'] = $products;

// Quay về trang chính
header("Location: index.php");
exit;
?>
