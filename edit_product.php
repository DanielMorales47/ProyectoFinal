<?php
require_once 'includes/config.php'; require_login();
$id=$_GET['id']??0;
$st=$mysqli->prepare("SELECT * FROM products WHERE id=?");
$st->bind_param("i",$id); $st->execute();
$p=$st->get_result()->fetch_assoc();
if($_POST){
 $st=$mysqli->prepare("UPDATE products SET name=?,description=?,price=?,category=? WHERE id=?");
 $st->bind_param("ssdsi",$_POST['name'],$_POST['description'],$_POST['price'],$_POST['category'],$id);
 $st->execute(); header('Location: dashboard.php'); exit;
}
?>
<!DOCTYPE html><html><head>
<meta charset="UTF-8"><title>Editar</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body>
<?php include 'includes/header.php'; ?>
<main class="container">
<h2>Editar Producto</h2>
<form method="post">
<label>Nombre <input name="name" value="<?= e($p['name']) ?>"></label>
<label>Descripción <textarea name="description"><?= e($p['description']) ?></textarea></label>
<label>Categoría <input name="category" value="<?= e($p['category']) ?>"></label>
<label>Precio <input name="price" type="number" step="0.01" value="<?= e($p['price']) ?>"></label>
<button>Actualizar</button>
</form>
</main></body></html>