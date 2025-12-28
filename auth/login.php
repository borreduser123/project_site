<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $email = $_POST['email'] ?? '';
  $pass = $_POST['password'] ?? '';
  $st = $pdo->prepare("SELECT * FROM users WHERE email=?");
  $st->execute([$email]);
  $u = $st->fetch(PDO::FETCH_ASSOC);
  if ($u && password_verify($pass, $u['password_hash'])) {
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['user_name'] = $u['name'];
    header("Location: /");
    exit;
  }
}
?>
<form method="post">
<input type="hidden" name="csrf" value="<?=csrf_token()?>">
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<button>Login</button>
</form>