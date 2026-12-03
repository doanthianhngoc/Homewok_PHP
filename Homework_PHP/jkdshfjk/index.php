<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chương trình xét học lực</title>
</head>
<body>

    <h1>CHƯƠNG TRÌNH XÉT HỌC LỰC</h1>

    <form action="xuly.php" method="POST">

        <label>Chọn năm học:</label>
        <select name="year">
            <option value="">-- Chọn năm --</option>
            <option value="1" <?= $year == "1" ? "selected" : "" ?>>1</option>
            <option value="2" <?= $year == "2" ? "selected" : "" ?>>2</option>
        </select>

        <p style="color:red"><?= $errYear ?></p>

        <label>Điểm học kỳ 1:</label>
        <input type="number" name="diem1"
               min="0" max="10" step="0.1"
               value="<?= htmlspecialchars((string)$diem1) ?>">

        <p style="color:red"><?= $errDiem1 ?></p>

        <label>Điểm học kỳ 2:</label>
        <input type="number" name="diem2"
               min="0" max="10" step="0.1"
               value="<?= htmlspecialchars((string)$diem2) ?>">

        <p style="color:red"><?= $errDiem2 ?></p>

        <label>Email:</label>
        <input type="text" name="email"
               value="<?= htmlspecialchars((string)$email) ?>">

        <p style="color:red"><?= $errEmail ?></p>

        <br>

        <button type="submit">Xét học lực</button>
        <a href="index.php">
            <button type="button">Làm lại</button>
        </a>

    </form>

    <?php if ($valid == true) { ?>

        <h2>KẾT QUẢ HỌC TẬP</h2>

        <p>Năm học: <?= $year ?></p>
        <p>Điểm học kỳ 1: <?= $diem1 ?></p>
        <p>Điểm học kỳ 2: <?= $diem2 ?></p>
        <p>Email: <?= htmlspecialchars($email) ?></p>
        <p>Điểm trung bình: <?= $diemTB ?></p>
        <p>Học lực: <?= $hocLuc ?></p>

    <?php } ?>

</body>
</html>
