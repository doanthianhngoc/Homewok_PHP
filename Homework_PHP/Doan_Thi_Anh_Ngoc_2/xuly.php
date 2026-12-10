
<?php
session_start();


interface Notification {
    public function send(string $msg): string;
}

class EmailNotification implements Notification {

    public function send(string $msg): string {

        return "Gửi từ Email với nội dung: ".$msg;

    }

}

class SMSNotification implements Notification {

    public function send(string $msg): string {

        return "Gửi từ SMS với nội dung: ".$msg;

    }

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $msg = trim($_POST['msg'] ?? '');
    $type = $_POST['type'] ?? '';

    if ($msg == '') {

        $_SESSION['error'] = "Vui lòng nhập nội dung thông báo!";
        header("Location: index.php");
        exit;

    }

    if ($type == "email") {

        $notification = new EmailNotification();

    } elseif ($type == "sms") {

        $notification = new SMSNotification();

    } else {

        $_SESSION['error'] = "Hình thức thông báo hông hợp lệ!";
        header("Location: index.php");
        exit;


    }


    $result = $notification->send($msg);

    $_SESSION['result'] = $result;

    header("Location: hienthi.php");
    exit;

}
header("Location: index.php");
exit;
?>
