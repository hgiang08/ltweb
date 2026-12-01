<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$couse = array(
    'Front-end' => array(
        'title' => 'khoa hoc lap trinh front-end online',
        'fee' => 1200000
    ),
    'PHP-MySQL' => array(
        'title' => 'khoa hoc lap trinh web PHP-MySQL online',
        'fee' => 1500000
    )
);

foreach ($couse as $key => $value) {
    echo "$key <br/>";
    echo $value['title'] . "<br/>";
    echo $value['fee'] . "<br/>";
}
?>
</body>
</html>
