<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $source = trim($_POST['source'] ?? 'Site web');
    $interest = trim($_POST['interest'] ?? '');

    if ($name === '') $errors[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'email n'est pas valide.";

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO leads (name, email, phone, source, interest) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $email, $phone, $source, $interest]);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Nouveau lead';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <p class="eyebrow">Nouveau lead</p>
    <h1>Ajouter un lead</h1>
  </div>
</div>

<?php foreach ($errors as $e): ?>
  <p class="alert-error"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form method="post" class="crm-form">
  <div class="form-row">
    <label>Nom complet
      <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    </label>
    <label>Email
      <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </label>
  </div>
  <div class="form-row">
    <label>Téléphone
      <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    </label>
    <label>Source
      <input type="text" name="source" value="<?= htmlspecialchars($_POST['source'] ?? 'Site web') ?>">
    </label>
  </div>
  <label>Intérêt (suite, service...)
    <input type="text" name="interest" value="<?= htmlspecialchars($_POST['interest'] ?? '') ?>">
  </label>
  <button type="submit" class="btn btn-primary">Enregistrer le lead</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
