<?php
require_once 'includes/config.php'; require_login();
if($_POST){
 $st=$mysqli->prepare("INSERT INTO products(name,description,price,category) VALUES(?,?,?,?)");
 $st->bind_param("ssds",$_POST['name'],$_POST['description'],$_POST['price'],$_POST['category']);
 $st->execute(); header('Location: dashboard.php'); exit;
}
?>
<!DOCTYPE html><html><head>
<meta charset="UTF-8"><title>Agregar</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body>
<?php include 'includes/header.php'; ?>
<main class="container">
<h2>Agregar Producto</h2>
<form method="post">
<label>Nombre <input name="name"></label>
<label>Descripción <textarea name="description"></textarea></label>
<label>Categoría <input name="category"></label>
<label>Precio <input name="price" type="number" step="0.01"></label>
<button>Guardar</button>
</form>
</main>
</body></html>