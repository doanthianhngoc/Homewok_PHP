
<?php
session_start();

// Lấy thông báo lỗi nếu có
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống thông báo</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

<div class="container">

    <h1>Hệ thống thông báo</h1>

    <p class="description">
        Gửi thông báo qua Email hoặc SMS
    </p>

    <?php if ($error != ''): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="xuly.php" method="POST">

        <label>Chọn hình thức thông báo</label>

        <select name="type" required>
            <option value="email">Email Notification</option>
            <option value="sms">SMS Notification</option>
        </select>

        <label>Nội dung thông báo</label>

        <textarea
            name="msg"
            placeholder="Nhập nội dung thông báo..."
            required
        ></textarea>

        <button type="submit" name="submit">
            Gửi thông báo
        </button>

    </form>

</div>

</body>
</html>
