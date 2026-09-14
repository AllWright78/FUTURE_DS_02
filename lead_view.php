<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM leads WHERE id = ?');
$stmt->execute([$id]);
$lead = $stmt->fetch();

if (!$lead) {
    header('Location: index.php');
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = $_POST['status'] ?? $lead['status'];
    if (in_array($newStatus, ['new','contacted','converted','lost'], true)) {
        $upd = $pdo->prepare('UPDATE leads SET status = ? WHERE id = ?');
        $upd->execute([$newStatus, $id]);
        $lead['status'] = $newStatus;
    }
}

// Handle new note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
    $note = trim($_POST['note'] ?? '');
    $followUp = $_POST['follow_up_date'] ?: null;
    if ($note !== '') {
        $ins = $pdo->prepare('INSERT INTO lead_notes (lead_id, admin_id, note, follow_up_date) VALUES (?, ?, ?, ?)');
        $ins->execute([$id, $_SESSION['admin_id'], $note, $followUp]);
        header("Location: lead_view.php?id=$id");
        exit;
    }
}

$notesStmt = $pdo->prepare('SELECT * FROM lead_notes WHERE lead_id = ? ORDER BY created_at DESC');
$notesStmt->execute([$id]);
$notes = $notesStmt->fetchAll();

$statusLabels = ['new'=>'Nouveau','contacted'=>'Contacté','converted'=>'Converti','lost'=>'Perdu'];
$pageTitle = htmlspecialchars($lead['name']);
require __DIR__ . '/includes/header.php';
?>

<a href="index.php" class="link back-link">← Retour au tableau de bord</a>

<div class="page-head">
  <div>
    <p class="eyebrow">Lead #<?= $lead['id'] ?></p>
    <h1><?= htmlspecialchars($lead['name']) ?></h1>
  </div>
  <span class="badge badge-<?= $lead['status'] ?>"><?= $statusLabels[$lead['status']] ?></span>
</div>

<div class="detail-grid">
  <section class="detail-card">
    <h3>Informations de contact</h3>
    <dl class="detail-list">
      <dt>Email</dt><dd><?= htmlspecialchars($lead['email']) ?></dd>
      <dt>Téléphone</dt><dd><?= htmlspecialchars($lead['phone'] ?? '—') ?></dd>
      <dt>Source</dt><dd><?= htmlspecialchars($lead['source']) ?></dd>
      <dt>Intérêt</dt><dd><?= htmlspecialchars($lead['interest'] ?? '—') ?></dd>
      <dt>Reçu le</dt><dd><?= date('d/m/Y à H:i', strtotime($lead['created_at'])) ?></dd>
    </dl>

    <form method="post" class="status-form">
      <label>Changer le statut
        <select name="status">
          <?php foreach ($statusLabels as $val => $label): ?>
            <option value="<?= $val ?>" <?= $lead['status']===$val?'selected':'' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button type="submit" name="update_status" value="1" class="btn btn-primary">Mettre à jour</button>
    </form>
  </section>

  <section class="detail-card">
    <h3>Notes &amp; suivis</h3>
    <form method="post" class="note-form">
      <label>Nouvelle note
        <textarea name="note" rows="3" required placeholder="Ex. : Appelé le client, propose la Suite Kente pour le 12/09..."></textarea>
      </label>
      <label>Relance prévue (optionnel)
        <input type="date" name="follow_up_date">
      </label>
      <button type="submit" name="add_note" value="1" class="btn btn-ghost">Ajouter la note</button>
    </form>

    <ul class="note-list">
      <?php if (!$notes): ?>
        <li class="empty">Aucune note pour le moment.</li>
      <?php endif; ?>
      <?php foreach ($notes as $n): ?>
        <li>
          <p><?= nl2br(htmlspecialchars($n['note'])) ?></p>
          <span class="muted">
            <?= date('d/m/Y H:i', strtotime($n['created_at'])) ?>
            <?php if ($n['follow_up_date']): ?> · Relance le <?= date('d/m/Y', strtotime($n['follow_up_date'])) ?><?php endif; ?>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
