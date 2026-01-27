<?php
require '../includes/auth.php';
require '../config/db.php';
require '../includes/functions.php';


$id = $_GET['id'];
$perfume = $pdo->prepare("SELECT * FROM perfumes WHERE id=?");
$perfume->execute([$id]);
$p = $perfume->fetch();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$stmt = $pdo->prepare("UPDATE perfumes SET name=?, brand=?, price=?, category=?, description=? WHERE id=?");
$stmt->execute([
$_POST['name'], $_POST['brand'], $_POST['price'],
$_POST['category'], $_POST['description'], $id
]);
header('Location: index.php');
}
?>
<form method="post">
<input name="name" value="<?= e($p['name']) ?>">
<input name="brand" value="<?= e($p['brand']) ?>">
<input name="price" value="<?= e($p['price']) ?>">
<input name="category" value="<?= e($p['category']) ?>">
<textarea name="description"><?= e($p['description']) ?></textarea>
<button>Update</button>
</form>