<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';

$id = (int)$_GET['id'];
$news_item = $pdo->query("SELECT * FROM news WHERE id = $id")->fetch();
$cats = $pdo->query("SELECT * FROM cats")->fetchAll();

if ($_POST) {
    $title = $_POST['title'];
    $cat_id = $_POST['cat_id'];
    $content = $_POST['content'];
    $image = $news_item['image'];

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $pdo->query("UPDATE news SET title='$title', cat_id=$cat_id, content='$content', image='$image' WHERE id=$id");
    header("Location: news.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>تعديل خبر</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>تعديل خبر</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" value="<?= htmlspecialchars($news_item['title']) ?>" required>
        <select name="cat_id" required>
            <?php foreach ($cats as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $news_item['cat_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <textarea name="content" rows="6" required><?= htmlspecialchars($news_item['content']) ?></textarea>
        <?php if ($news_item['image']): ?>
            <p>الصورة الحالية: <img src="uploads/<?= $news_item['image'] ?>" width="100"></p>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*">
        <button type="submit">تحديث الخبر</button>
    </form>
</div>
</body>
</html>