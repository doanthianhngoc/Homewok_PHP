<?php
    class BankAccount{
        private float $balance=0.0;
        
        public function deposit(float $amount): void{
            if($amount>0){
                $this->balance+=$amount;
                echo "Nạp tiền thành công!"."<br>";
            }
        }
        public function getBalance(): float{
            return $this->balance;
        }
    }

    $naptien = new BankAccount();
    $naptien->deposit(3000);
    echo "Số dư hiện tại: ".$naptien->getBalance()." VNĐ";
?>