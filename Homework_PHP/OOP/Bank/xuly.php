
<?php
session_start();

// =================================
// 1. TÍNH TRỪU TƯỢNG
// =================================

abstract class Payment {

    protected float $amount;

    public function __construct(float $amount) {
        $this->amount = $amount;
    }

    abstract public function processPayment();

    public function showAmount() {
        return number_format($this->amount) . " VNĐ";
    }
}


// =================================
// 2. CÁC LỚP CON - TÍNH ĐA HÌNH
// =================================

class COD extends Payment {

    public function processPayment() {
        return "Thanh toán khi nhận hàng";
    }
}

class BankTransfer extends Payment {

    public function processPayment() {
        return "Thanh toán bằng chuyển khoản ngân hàng";
    }
}

class EWallet extends Payment {

    public function processPayment() {
        return "Thanh toán bằng ví điện tử";
    }
}


// =================================
// 3. TÍNH ĐÓNG GÓI
// =================================

class BankAccount {

    private float $balance = 0;

    public function __construct(float $balance = 0) {
        $this->balance = $balance;
    }

    public function deposit(float $amount): bool {

        if ($amount > 0) {
            $this->balance += $amount;
            return true;
        }

        return false;
    }

    public function getBalance(): float {
        return $this->balance;
    }
}


// =================================
// 4. HÀM CHECKOUT - ĐA HÌNH
// =================================

function checkout(Payment $payment) {

    echo "<h3>THÔNG TIN ĐƠN HÀNG</h3>";

    echo "Tổng tiền: " . $payment->showAmount() . "<br>";

    echo "Phương thức: " . $payment->processPayment();
}


// =================================
// 5. NHẬN DỮ LIỆU TỪ INDEX.PHP
// =================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST["action"] ?? "";
    $amount = (float)($_POST["amount"] ?? 0);

    if ($action == "payment") {

        $method = $_POST["method"] ?? "";

        // Tạo đối tượng theo phương thức thanh toán
        switch ($method) {

            case "cod":
                $payment = new COD($amount);
                break;

            case "bank":
                $payment = new BankTransfer($amount);
                break;

            case "wallet":
                $payment = new EWallet($amount);
                break;

            default:
                die("Phương thức thanh toán không hợp lệ!");
        }

        // Gọi hàm đa hình
        checkout($payment);

    } elseif ($action == "deposit") {

        // Lấy số dư cũ
        $account = new BankAccount($_SESSION["balance"]);

        // Nạp tiền
        if ($account->deposit($amount)) {

            // Cập nhật số dư
            $_SESSION["balance"] = $account->getBalance();

            echo "<h3>NẠP TIỀN THÀNH CÔNG!</h3>";

            echo "Số dư hiện tại: "
                . number_format($account->getBalance())
                . " VNĐ";

        } else {
            echo "Số tiền nạp không hợp lệ!";
        }

    } else {
        echo "Không xác định được chức năng!";
    }

} else {
    echo "Vui lòng gửi dữ liệu từ trang chủ!";
}

?>

<br><br>
<a href="index.php">Quay lại trang chủ</a>
