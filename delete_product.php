<?php
require_once 'includes/config.php'; require_login();
$id=$_GET['id']??0;
$st=$mysqli->prepare("DELETE FROM products WHERE id=?");
$st->bind_param("i",$id); $st->execute();
header('Location: dashboard.php'); exit; ?>