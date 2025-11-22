<?php ?>
<header class="site-header">
  <div class="wrap">
    <h1 class="logo">🍔 Restaurante Rápido</h1>
    <nav>
      <a href="dashboard.php">Menú</a>
      <a href="add_product.php">Agregar</a>
      <a href="logout.php">Salir (<?= e($_SESSION['username'] ?? '') ?>)</a>
    </nav>
  </div>
</header>