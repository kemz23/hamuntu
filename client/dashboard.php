<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('client');
$userId = (int)$_SESSION['user']['id'];
$stats = [
    'approved events' => (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status='approved' AND is_posted=1")->fetchColumn(),
    'joined events' => (int)$pdo->query("SELECT COUNT(*) FROM event_joins WHERE client_id={$userId}")->fetchColumn(),
    'my comments' => (int)$pdo->query("SELECT COUNT(*) FROM event_comments WHERE user_id={$userId}")->fetchColumn(),
];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <h2 class="mb-4">Client Dashboard</h2>
  <div class="row g-3">
    <?php foreach ($stats as $label => $value): ?>
      <div class="col-md-4 col-6"><div class="card shadow-sm"><div class="card-body"><h3><?php echo $value; ?></h3><div class="text-capitalize text-muted"><?php echo e($label); ?></div></div></div></div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
