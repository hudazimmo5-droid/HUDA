<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>مرحباً بك في نظام إدارة الأخبار</h2>
    <p><a href="add_cat.php">إضافة فئة جديدة</a></p>
    <p><a href="cats.php">عرض جميع الفئات</a></p>
    <p><a href="add_news.php">إضافة خبر جديد</a></p>
    <p><a href="news.php">عرض جميع الأخبار</a></p>
    <p><a href="deleted.php">عرض الأخبار المحذوفة</a></p>
    <p><a href="logout.php" class="red">تسجيل الخروج</a></p>
</div>
</body>
</html>