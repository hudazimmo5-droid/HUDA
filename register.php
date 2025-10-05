<?php
include 'db.php';
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $pdo->query("INSERT INTO users (name, email, pass) VALUES ('$name', '$email', '$pass')");
    header("Location: login.php?msg=تم إنشاء الحساب بنجاح");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>إنشاء حساب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>إنشاء حساب جديد</h2>
    <?php if (isset($_GET['msg'])) echo "<p class='green'>{$_GET['msg']}</p>"; ?>
    <form method="post">
        <input type="text" name="name" placeholder="الاسم الكامل" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="pass" placeholder="كلمة المرور" required>
        <button type="submit">إنشاء الحساب</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        لديك حساب؟ <a href="login.php">تسجيل الدخول</a>
    </p>
</div>
</body>
</html>