<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';

$news = $pdo->query("
    SELECT n.*, c.name AS cat_name 
    FROM news n 
    JOIN cats c ON n.cat_id = c.id 
    WHERE n.deleted = 0
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>جميع الأخبار</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>جميع الأخبار</h2>
    <table>
        <tr>
            <th>#</th>
            <th>العنوان</th>
            <th>الفئة</th>
            <th>إجراءات</th>
        </tr>
        <?php foreach ($news as $n): ?>
        <tr>
            <td><?= $n['id'] ?></td>
            <td><?= htmlspecialchars($n['title']) ?></td>
            <td><?= htmlspecialchars($n['cat_name']) ?></td>
            <td>
                <a href="edit_news.php?id=<?= $n['id'] ?>">تعديل</a>
                <a href="del_news.php?id=<?= $n['id'] ?>" class="red" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>