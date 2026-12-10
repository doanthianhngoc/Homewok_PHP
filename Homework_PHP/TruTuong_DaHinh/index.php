
<?php

// =====================================
// 1. ABSTRACT CLASS - LỚP TRỪU TƯỢNG
// =====================================

abstract class Payment {

    protected $amount;

    public function __construct($amount) {
        $this->amount = $amount;
    }

    // Phương thức trừu tượng
    abstract public function processPayment();

    // Phương thức thông thường
    public function showAmount() {
        echo "Tổng tiền: " . number_format($this->amount) . " VNĐ<br>";
    }
}


// =====================================
// 2. CLASS COD - THANH TOÁN KHI NHẬN HÀNG
// =====================================

class COD extends Payment {

    public function processPayment() {
        echo "Phương thức: Thanh toán khi nhận hàng<br>";
        echo "Bạn sẽ thanh toán khi nhận được áo dài.<br>";
        echo "Trạng thái: Chờ thanh toán<br>";
    }
}


// =====================================
// 3. CLASS BANK - CHUYỂN KHOẢN
// =====================================

class BankTransfer extends Payment {

    public function processPayment() {
        echo "Phương thức: Chuyển khoản ngân hàng<br>";
        echo "Vui lòng chuyển khoản đến STK: 123456789<br>";
        echo "Trạng thái: Chờ xác nhận chuyển khoản<br>";
    }
}


// =====================================
// 4. CLASS EWALLET - VÍ ĐIỆN TỬ
// =====================================

class EWallet extends Payment {

    public function processPayment() {
        echo "Phương thức: Ví điện tử<br>";
        echo "Đang tạo yêu cầu thanh toán ví điện tử...<br>";
        echo "Trạng thái: Đang chờ thanh toán<br>";
    }
}


// =====================================
// 5. HÀM XỬ LÝ THANH TOÁN - ĐA HÌNH
// =====================================

function checkout(Payment $payment) {

    echo "<h3>THÔNG TIN ĐƠN HÀNG</h3>";

    $payment->showAmount();

    $payment->processPayment();

    echo "<hr>";
}


// =====================================
// 6. TẠO CÁC ĐỐI TƯỢNG
// =====================================

$cod = new COD(1200000);

$bank = new BankTransfer(1500000);

$wallet = new EWallet(2000000);


// =====================================
// 7. GỌI HÀM CHECKOUT
// =====================================

echo "<h2>ĐƠN HÀNG 1</h2>";
checkout($cod);

echo "<h2>ĐƠN HÀNG 2</h2>";
checkout($bank);

echo "<h2>ĐƠN HÀNG 3</h2>";
checkout($wallet);

?>
