<?php
require '../includes/auth.php';
require '../config/db.php';
require '../includes/functions.php';


$perfumes = $pdo->query("SELECT * FROM perfumes ORDER BY id DESC")->fetchAll();
?>
<a href="add.php">Add Perfume</a> | <a href="logout.php">Logout</a>
<input id="search" placeholder="Search perfume">
<table border="1">
<tr><th>Name</th><th>Brand</th><th>Price</th><th>Action</th></tr>
<tbody id="result">
<?php foreach($perfumes as $p): ?>
<tr>
<td><?= e($p['name']) ?></td>
<td><?= e($p['brand']) ?></td>
<td><?= e($p['price']) ?></td>
<td>
<a href="edit.php?id=<?= $p['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<script src="../assets/js/search.js"></script>