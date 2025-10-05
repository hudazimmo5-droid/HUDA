<?php
try {
    $con = new PDO('mysql:host=localhost;dbname=user_system;charset=utf8', 'root', '');
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('ما في اتصال: ' . $e->getMessage());
}
?>