<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST" action="">
        ID:
        <input type="text" name="id">
        <br><br>

        Name:
        <input type="text" name="name">
        <br><br>

        Price:
        <input type="number" name="price">
        <br><br>

        <button type="submit" name="btnAdd">OK</button>
    </form>

    <?php

    if (isset($_POST['btnAdd'])) {

        $product = (object)[
            'id' => $_POST['id'],
            'name' => $_POST['name'],
            'price' => $_POST['price']
        ];

        echo "<h2>Thông tin sản phẩm</h2>";

        echo "ID: " . $product->id . "<br>";
        echo "Name: " . $product->name . "<br>";
        echo "Price: " . $product->price . " VND<br>";

    }

    ?>

</body>
</html>