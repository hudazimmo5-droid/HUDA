<?php
session_start();
include 'db.php';
if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $user = $pdo->query("SELECT * FROM users WHERE email = '$email'")->fetch();
    if ($user && password_verify($pass, $user['pass'])) {
        $_SESSION['id'] = $user['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "البريد أو كلمة المرور غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>تسجيل الدخول</h2>
    <?php if (isset($error)) echo "<p class='red'>$error</p>"; ?>
    <form method="post">
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="pass" placeholder="كلمة المرور" required>
        <button type="submit">دخول</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a>
    </p>
</div>
</body>
</html>