<?php
require '../includes/auth.php';
require '../config/db.php';


$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM perfumes WHERE id=?");
$stmt->execute([$id]);
header('Location: index.php');
?>