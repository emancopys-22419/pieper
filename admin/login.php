<?php
require __DIR__ . '/_auth.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['user'] ?? '';
    $p = $_POST['pass'] ?? '';
    if (hash_equals(ADMIN_USER, $u) && hash_equals(ADMIN_PASS, $p)) {
        $_SESSION['pieper_admin_ok'] = true;
        session_regenerate_id(true);
        header('Location: index.php');
        exit;
    }
    $err = 'Falscher Benutzer oder falsches Passwort.';
}
?>
<!doctype html>
<html lang="de"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login · Pieper Admin</title>
<style>
  * { box-sizing:border-box; }
  body { margin:0; background: #0e1613; color: #fff; font-family: -apple-system, BlinkMacSystemFont, Inter, Segoe UI, sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; }
  .box { background: #fff; color: #1a2420; padding: 36px 32px; border-radius: 14px; width: 360px; box-shadow: 0 20px 60px rgba(0,0,0,.4); }
  .brand { font-weight: 900; letter-spacing: 0.08em; text-align:center; margin-bottom: 18px; font-size: 20px; }
  .brand span { color:#85C441; }
  input { width: 100%; padding: 12px 14px; border: 1px solid #e5e9e7; border-radius: 8px; font-size: 15px; margin-bottom: 12px; font-family:inherit; }
  input:focus { outline: 2px solid #85C441; border-color: transparent; }
  button { width: 100%; background: #85C441; color: #0e1613; padding: 12px; border: 0; border-radius: 8px; font-weight: 700; font-size: 15px; cursor: pointer; }
  button:hover { background:#6ba532; color:#fff; }
  .err { background:#fde8e8; color:#9b2c2c; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
</style>
</head><body>
<form class="box" method="post">
  <div class="brand">PIEPER<span>·</span>Admin</div>
  <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <input name="user" placeholder="Benutzer" autofocus required>
  <input name="pass" type="password" placeholder="Passwort" required>
  <button type="submit">Anmelden</button>
</form>
</body></html>
