<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: login.php");
include 'db.php';
$id = (int)$_GET['id'];
$pdo->query("UPDATE news SET deleted = 1 WHERE id = $id");
header("Location: news.php");
?>