<?php
require_once 'includes/config.php';
if (is_logged_in()) { header('Location: dashboard.php'); exit; }

$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=$_POST['username']; $p=$_POST['password'];
  $st=$mysqli->prepare("SELECT id,username,password,fullname FROM users WHERE username=?");
  $st->bind_param("s",$u); $st->execute();
  $r=$st->get_result()->fetch_assoc();
  if($r && password_verify($p,$r['password'])){
    $_SESSION['user_id']=$r['id'];
    $_SESSION['username']=$r['username'];
    $_SESSION['fullname']=$r['fullname'];
    header('Location: dashboard.php'); exit;
  } else { $msg='Credenciales incorrectas'; }
}
?>
<!DOCTYPE html><html><head>
<meta charset="UTF-8"><title>Login</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head><body class="centered">
<div class="card login-card">
<h1>Restaurante</h1>
<?php if($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
<form method="post">
<label>Usuario<input name="username" required></label>
<label>Contraseña<input type="password" name="password" required></label>
<button>Entrar</button>
</form>
</div></body></html>