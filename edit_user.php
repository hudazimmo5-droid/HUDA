<?php
require 'db.php';
$id = (int)$_GET['id'];
$stmt = $con->prepare("SELECT * FROM users WHERE id = ? AND deleted = 0");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    die('ما في مستخدم!');
}

$error = '';

if ($_POST) {
    $name = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if ($name && $email) {
        $check = $con->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $check->execute([$name, $email, $id]);
        if ($check->fetch()) {
            $error = 'الاسم أو البريد مستخدم من قبل!';
        } else {
            if (!empty($pass)) {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $con->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?")
                     ->execute([$name, $email, $hash, $id]);
            } else {
                $con->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?")
                     ->execute([$name, $email, $id]);
            }
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $error = 'الاسم والبريد مطلوبين!';
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>تعديل مستخدم</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 30px; }
        .form-box { max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 5px #ccc; }
        input { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #ffc107; color: black; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; text-align: center; margin: 10px 0; }
        a { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>تعديل المستخدم</h2>
        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            <input type="password" name="password" placeholder="اترك فارغ لو ما بدك تغيير كلمة المرور">
            <button type="submit">تحديث</button>
            <a href="dashboard.php">← إلغاء</a>
        </form>
    </div>
</body>
</html>