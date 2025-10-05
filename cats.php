<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';
$cats = $pdo->query("SELECT * FROM cats")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>الفئات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>جميع الفئات</h2>
    <table>
        <tr>
            <th>رقم</th>
            <th>اسم الفئة</th>
        </tr>
        <?php foreach ($cats as $cat): ?>
        <tr>
            <td><?= $cat['id'] ?></td>
            <td><?= htmlspecialchars($cat['name']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>