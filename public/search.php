<?php
require '../config/db.php';
require '../includes/functions.php';


$q = '%' . $_GET['q'] . '%';
$stmt = $pdo->prepare("SELECT * FROM perfumes WHERE name LIKE ? OR brand LIKE ?");
$stmt->execute([$q, $q]);


foreach ($stmt as $p) {
echo '<tr>';
echo '<td>'.e($p['name']).'</td>';
echo '<td>'.e($p['brand']).'</td>';
echo '<td>'.e($p['price']).'</td>';
echo '<td>Edit/Delete</td>';
echo '</tr>';
}
?>