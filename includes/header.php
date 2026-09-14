<?php require_once __DIR__ . '/auth.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Mini CRM' ?> — Mini CRM</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a href="index.php" class="brand">
    <span class="brand-mark">CRM</span>
    <span>Mini CRM · Leads</span>
  </a>
  <nav class="topbar-nav">
    <a href="index.php">Tableau de bord</a>
    <a href="lead_add.php">+ Nouveau lead</a>
  </nav>
  <div class="topbar-user">
    <span><?= htmlspecialchars(currentAdminName()) ?></span>
    <a href="logout.php" class="btn-logout">Déconnexion</a>
  </div>
</header>
<main class="page">
