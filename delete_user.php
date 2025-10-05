<?php
require 'db.php';
if (isset($_GET['id'])) {
    $con->prepare("UPDATE users SET deleted = 1 WHERE id = ?")->execute([(int)$_GET['id']]);
}
header('Location: dashboard.php');
exit;
?>