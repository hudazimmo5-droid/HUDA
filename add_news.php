<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';
$cats = $pdo->query("SELECT * FROM cats")->fetchAll();

if ($_POST) {
    $title = $_POST['title'];
    $cat_id = $_POST['cat_id'];
    $content = $_POST['content'];
    $user_id = $_SESSION['id'];
    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $pdo->query("INSERT INTO news (title, cat_id, content, image, user_id) 
                 VALUES ('$title', $cat_id, '$content', '$image', $user_id)");
    header("Location: news.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>إضافة خبر</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>إضافة خبر جديد</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="عنوان الخبر" required>
        <select name="cat_id" required>
            <option value="">اختر فئة</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <textarea name="content" placeholder="تفاصيل الخبر" rows="6" required></textarea>
        <input type="file" name="image" accept="image/*">
        <button type="submit">حفظ الخبر</button>
    </form>
</div>
</body>
</html>