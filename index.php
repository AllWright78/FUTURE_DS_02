<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/config/database.php';

$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');

$sql = 'SELECT * FROM leads WHERE 1=1';
$params = [];

if ($statusFilter !== '' && in_array($statusFilter, ['new','contacted','converted','lost'], true)) {
    $sql .= ' AND status = ?';
    $params[] = $statusFilter;
}
if ($search !== '') {
    $sql .= ' AND (name LIKE ? OR email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();

$counts = $pdo->query("SELECT status, COUNT(*) c FROM leads GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitle = 'Tableau de bord';
require __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <p class="eyebrow">Tableau de bord</p>
    <h1>Leads clients</h1>
  </div>
  <a href="lead_add.php" class="btn btn-primary">+ Nouveau lead</a>
</div>

<div class="stat-row">
  <div class="stat"><span class="stat-num"><?= array_sum($counts) ?></span><span class="stat-lbl">Total</span></div>
  <div class="stat"><span class="stat-num"><?= $counts['new'] ?? 0 ?></span><span class="stat-lbl">Nouveaux</span></div>
  <div class="stat"><span class="stat-num"><?= $counts['contacted'] ?? 0 ?></span><span class="stat-lbl">Contactés</span></div>
  <div class="stat"><span class="stat-num"><?= $counts['converted'] ?? 0 ?></span><span class="stat-lbl">Convertis</span></div>
  <div class="stat"><span class="stat-num"><?= $counts['lost'] ?? 0 ?></span><span class="stat-lbl">Perdus</span></div>
</div>

<form method="get" class="filter-bar">
  <input type="text" name="q" placeholder="Rechercher un nom ou un email..." value="<?= htmlspecialchars($search) ?>">
  <select name="status" onchange="this.form.submit()">
    <option value="">Tous les statuts</option>
    <option value="new" <?= $statusFilter==='new'?'selected':'' ?>>Nouveau</option>
    <option value="contacted" <?= $statusFilter==='contacted'?'selected':'' ?>>Contacté</option>
    <option value="converted" <?= $statusFilter==='converted'?'selected':'' ?>>Converti</option>
    <option value="lost" <?= $statusFilter==='lost'?'selected':'' ?>>Perdu</option>
  </select>
  <button type="submit" class="btn btn-ghost">Filtrer</button>
</form>

<div class="table-wrap">
<table class="leads-table">
  <thead>
    <tr>
      <th>Nom</th><th>Contact</th><th>Source</th><th>Intérêt</th><th>Statut</th><th>Reçu le</th><th></th>
    </tr>
  </thead>
  <tbody>
    <?php if (!$leads): ?>
      <tr><td colspan="7" class="empty">Aucun lead ne correspond à ces critères.</td></tr>
    <?php endif; ?>
    <?php foreach ($leads as $lead): ?>
    <tr>
      <td><?= htmlspecialchars($lead['name']) ?></td>
      <td><?= htmlspecialchars($lead['email']) ?><br><span class="muted"><?= htmlspecialchars($lead['phone'] ?? '') ?></span></td>
      <td><?= htmlspecialchars($lead['source']) ?></td>
      <td><?= htmlspecialchars($lead['interest'] ?? '—') ?></td>
      <td><span class="badge badge-<?= $lead['status'] ?>"><?= [
            'new'=>'Nouveau','contacted'=>'Contacté','converted'=>'Converti','lost'=>'Perdu'
          ][$lead['status']] ?></span></td>
      <td class="muted"><?= date('d/m/Y', strtotime($lead['created_at'])) ?></td>
      <td><a href="lead_view.php?id=<?= $lead['id'] ?>" class="link">Ouvrir →</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
