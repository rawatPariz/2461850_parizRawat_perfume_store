<?php
require '../includes/auth.php';
require '../config/db.php';
require '../includes/functions.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if (!verify_csrf($_POST['csrf'])) die('CSRF error');


$stmt = $pdo->prepare("INSERT INTO perfumes (name, brand, price, category, description)
VALUES (?, ?, ?, ?, ?)");
$stmt->execute([
$_POST['name'], $_POST['brand'], $_POST['price'],
$_POST['category'], $_POST['description']
]);
header('Location: index.php');
}
?>
<form method="post">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<input name="name" placeholder="Perfume Name" required>
<input name="brand" placeholder="Brand" required>
<input name="price" required>
<input name="category">
<textarea name="description"></textarea>
<button>Add</button>
</form>