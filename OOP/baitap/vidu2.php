<?php
class student{
      function __construct(
        public $id,
        public $name,
        public $age,
)
    { if ($age < 0) {
        throw new Exception("Tuổi không hợp lệ");
    }
}
}
$student = new student(1,"Nguyen Van A",20);
echo "Sinh viên có ID là: ".$student->id."<br>";echo "Tên: ".$student->name."<br>";echo "Tuổi: ".$student->age."<br>";