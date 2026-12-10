
<?php
class student {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showinfor() {
        echo "Tên: " . $this->name . "<br>";
        echo "Tuổi: " . $this->age . "<br>";
    }
}

$name = $_POST['ten'];
$age = $_POST['tuoi'];

$student = new student($name, $age);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Information</title>
</head>
<body>

    <h3>INFORMATION</h3>

    <?php
    $student->showinfor();
    ?>

</body>
</html>
