<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Identifiants incorrects. Veuillez réessayer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — Mini CRM</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-card">
  <div class="brand center">
    <span class="brand-mark">CRM</span>
    <span>Mini CRM</span>
  </div>
  <p class="auth-sub">Gestion des leads clients</p>
  <?php if ($error): ?>
    <p class="alert-error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  <form method="post" class="auth-form">
    <label>Email
      <input type="email" name="email" required autofocus placeholder="admin@minicrm.tg">
    </label>
    <label>Mot de passe
      <input type="password" name="password" required placeholder="••••••••">
    </label>
    <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
  </form>
  <p class="auth-hint">Compte de démonstration : admin@minicrm.tg — voir README.</p>
</div>
</body>
</html>
