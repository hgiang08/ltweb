<?php
$arr = array("Nam", "Chi", "Hung", "Huy", "Hai", "Hanh", "Ha", "Huong");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $search = $_POST['search'];
    $found = false;

    foreach ($arr as $value) {
        if (in_array($search, haystack: $arr)) {
            echo "Tìm thấy: " . $search . "<br>";
            $found = true;
            break; // Dung vong lap khi tim thay ket qua
        }
    }

    if (!$found) {
        echo "Không tìm thấy kết quả nào.";
    }
}
?>