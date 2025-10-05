<?php
require 'db.php';
$users = $con->query("SELECT id, username, email FROM users WHERE deleted = 0")->fetchAll();
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>لوحة التحكم</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: center; border: 1px solid #ccc; }
        a { display: inline-block; margin: 4px; padding: 6px 12px; color: white; text-decoration: none; border-radius: 4px; }
        .btn-add { background: #28a745; }
        .btn-view { background: #007bff; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-del { background: #dc3545; }
    </style>
</head>
<body>
    <h2>نظام إدارة المستخدمين</h2>
    <a href="add_user.php" class="btn-add">➕ إضافة مستخدم</a>

    <table>
        <tr>
            <th>الرقم</th>
            <th>اسم المستخدم</th>
            <th>البريد</th>
            <th>الإجراءات</th>
        </tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
                <a href="view_user.php?id=<?= $u['id'] ?>" class="btn-view">👁️</a>
                <a href="edit_user.php?id=<?= $u['id'] ?>" class="btn-edit">✏️</a>
                <a href="delete_user.php?id=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('حذف؟')">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>