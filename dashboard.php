<?php
require_once 'includes/config.php'; require_login();
$st=$mysqli->prepare("SELECT * FROM products ORDER BY id DESC");
$st->execute(); $res=$st->get_result();
?>
<!DOCTYPE html><html><head>
<meta charset="UTF-8"><title>Dashboard</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body>
<?php include 'includes/header.php'; ?>
<main class="container">
<h2>Productos</h2>
<a class="btn" href="add_product.php">Agregar</a>
<table class="table">
<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Cat</th><th>Precio</th><th>Acciones</th></tr>
<?php while($p=$res->fetch_assoc()): ?>
<tr>
<td><?= e($p['id']) ?></td>
<td><?= e($p['name']) ?></td>
<td><?= e($p['description']) ?></td>
<td><?= e($p['category']) ?></td>
<td>$<?= e($p['price']) ?></td>
<td>
<a class="btn small" href="edit_product.php?id=<?= $p['id'] ?>">Editar</a>
<a class="btn small danger" href="delete_product.php?id=<?= $p['id'] ?>">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</main>
<?php include 'includes/footer.php'; ?>
</body></html>