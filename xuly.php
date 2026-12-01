<?php
    $area = 0;

    if ($_POST) {
        $length = $_POST['length'];
        $width = $_POST['width'];
        $area = $length * $width;
    }
    ?>
    <?php
    if($area > 90) {
        echo "<span style='color: red;'>Xuất sắc</span>";
    } elseif ($area >= 80) {
        echo "<span style='color: blue;'>Giỏi</span>";
    } elseif ($area >= 70) {
        echo "<span style='color: green;'>Khá</span>";
    } elseif ($area >= 60) {
        echo "<span style='color: orange;'>Trung bình</span>";
    } else {
        echo "<span style='color: yellow;'>Yếu</span>";
    }
    ?> 