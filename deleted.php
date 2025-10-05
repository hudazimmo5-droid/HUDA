<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';

$deleted_news = $pdo->query("
    SELECT n.*, c.name AS cat_name 
    FROM news n 
    JOIN cats c ON n.cat_id = c.id 
    WHERE n.deleted = 1
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>الأخبار المحذوفة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>الأخبار المحذوفة</h2>
    <table>
        <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>الفئة</th>
        </tr>
        <?php foreach ($deleted_news as $n): ?>
        <tr>
            <td><?= $n['id'] ?></td>
            <td><?= htmlspecialchars($n['title']) ?></td>
            <td><?= htmlspecialchars($n['cat_name']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>