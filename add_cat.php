<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';
if ($_POST) {
    $name = $_POST['name'];
    $pdo->query("INSERT INTO cats (name) VALUES ('$name')");
    header("Location: cats.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>إضافة فئة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>إضافة فئة</h2>
    <form method="post">
        <input type="text" name="name" placeholder="مثال: أخبار رياضية" required>
        <button type="submit">حفظ الفئة</button>
    </form>
</div>
</body>
</html>