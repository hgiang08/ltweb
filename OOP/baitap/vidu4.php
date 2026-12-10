<?php
class bankaccount{
    private float $balance = 0;
    public function deposit(float $amount): void {
        if ($amount <= 0) {
            throw new Exception("Số tiền gửi phải lớn hơn 0");
        }
        $this->balance += $amount;
    }
    public function getBalance(): float {
        return $this->balance;
    }
}
$naptien = new bankaccount();
$naptien->deposit(1000000);
echo "Số dư hiện tại: ".$naptien->getBalance()." VNĐ";