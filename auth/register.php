<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $pass2 = $_POST['password2'] ?? '';

  if ($pass === $pass2 && strlen($pass) >= 8) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $st = $pdo->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?)");
    $st->execute([$name,$email,$hash]);
    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['user_name'] = $name;
    header("Location: /");
    exit;
  }
}
?>
<form method="post">
<input type="hidden" name="csrf" value="<?=csrf_token()?>">
<input name="name" placeholder="Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<input name="password2" type="password" placeholder="Repeat password" required>
<button>Sign Up</button>
</form>