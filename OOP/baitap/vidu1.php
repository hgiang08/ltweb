<?php
class Xe{
    public $mau;
    public $tocdo;
    function chay(){
        echo "Xe đang chạy ở tốc độ: ".$this->tocdo." km/h";
    }
}
$xe1 = new Xe();
$xe1->mau = "Đỏ";
$xe1->tocdo = 100;
echo "Xe 1 có màu: ".$xe1->mau."<br>";
$xe1->chay();       