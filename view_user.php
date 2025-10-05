<?php
require 'db.php';
$id = (int)$_GET['id'];
$stmt = $con->prepare("SELECT * FROM users WHERE id = ? AND deleted = 0");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    die('المستخدم محذوف أو ما فيو!');
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>تفاصيل المستخدم</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 30px; }
        .card { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 6px #ddd; }
        h2 { text-align: center; color: #333; }
        p { font-size: 18px; margin: 12px 0; }
        strong { color: #000; }
        a { display: inline-block; margin-top: 20px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>معلومات المستخدم</h2>
        <p><strong>الرقم:</strong> <?= $user['id'] ?></p>
        <p><strong>الاسم:</strong> <?= htmlspecialchars($user['username']) ?></p>
        <p><strong>البريد:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <a href="dashboard.php">← رجوع</a>
    </div>
</body>
</html>