<?php
session_start();

$errors = [];
$ho_ten = trim($_POST['ho_ten'] ?? '');
$email = trim($_POST['email'] ?? '');
$ten_dn = trim($_POST['ten_dn'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mat_khau = $_POST['mat_khau'] ?? '';

    if ($ho_ten === '' || $email === '' || $ten_dn === '' || $mat_khau === '') {
        $errors[] = 'Vui lòng nhập đầy đủ thông tin.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không đúng định dạng.';
    } else {
        // Chỉ lưu thông tin cần hiển thị; không lưu hoặc hiển thị mật khẩu.
        $_SESSION['ho_ten'] = $ho_ten;
        $_SESSION['email'] = $email;
        $_SESSION['ten_dn'] = $ten_dn;
        header('Location: doc_session.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tạo Session</title>
<style>
body{
    font-family:Arial,sans-serif
}
table{
    width:380px;
    max-width:95%;
    margin:35px auto 15px;
    border-collapse:collapse
}
td{
    padding:10px;
    background:#009FAA
}
.heading{
    background:#006666;
    color:white;
    text-align:center
}
input{
    box-sizing:border-box;
    width:100%;
    padding:7px
}
.errors{
    width:380px;
    max-width:95%;
    margin:15px auto;
    color:red
}
button{
    padding:7px 18px;
    cursor:pointer
}
</style>

</head>
<body>
<form method="post" action="session.php">
<table>
    <tr>
        <td class="heading" colspan="2">
            <h3>THÔNG TIN ĐĂNG NHẬP</h3>
        </td>
    </tr>
    <tr>
        <td>
            <strong>Họ và tên:</strong>
        </td>
        <td>
            <input type="text" name="ho_ten" value="<?= htmlspecialchars($ho_ten, ENT_QUOTES, 'UTF-8') ?>" required>
        </td>
    </tr>
    <tr>
        <td>
            <strong>Email:</strong>
        </td>
        <td>
            <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
        </td>
    </tr>
    <tr>
        <td>
            <strong>Tên đăng nhập:</strong>
        </td>
        <td>
            <input type="text" name="ten_dn" value="<?= htmlspecialchars($ten_dn, ENT_QUOTES, 'UTF-8') ?>" required>
        </td>
    </tr>
    <tr>
        <td>
            <strong>Mật khẩu:</strong>
        </td>
        <td>
            <input type="password" name="mat_khau" required>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="text-align:center">
            <button type="submit">Đăng nhập</button>
        </td>
    </tr>
</table>
</form>
<?php foreach ($errors as $error): ?>
<p class="errors">
    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
</p>
<?php endforeach; ?>
</body>
</html>
