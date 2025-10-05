<?php
require 'db.php';
$error = '';

if ($_POST) {
    $name = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if ($name && $email && $pass) {
        $check = $con->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$name, $email]);
        if ($check->fetch()) {
            $error = 'الاسم أو البريد مستخدم!';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $con->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)")
                 ->execute([$name, $email, $hash]);
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $error = 'كل الحقول مطلوبة!';
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>إضافة مستخدم</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 30px; }
        .form-box { max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 5px #ccc; }
        input { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; text-align: center; margin: 10px 0; }
        a { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>إضافة مستخدم جديد</h2>
        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">حفظ</button>
            <a href="dashboard.php">← رجوع</a>
        </form>
    </div>
</body>
</html>