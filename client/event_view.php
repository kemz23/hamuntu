<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('client');
$eventId = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = trim($_POST['comment'] ?? '');
    if ($comment !== '') {
        $stmt = $pdo->prepare('INSERT INTO event_comments (event_id, user_id, comment) VALUES (?, ?, ?)');
        $stmt->execute([$eventId, (int)$_SESSION['user']['id'], $comment]);
        log_activity($pdo, (int)$_SESSION['user']['id'], 'Comment Event', 'Commented on event ID: ' . $eventId);
        header('Location: event_view.php?id=' . $eventId);
        exit;
    }
}

$stmt = $pdo->prepare("SELECT e.*, c.category_name, u.full_name AS organizer_name
                       FROM events e
                       JOIN event_categories c ON c.id=e.category_id
                       JOIN users u ON u.id=e.organizer_id
                       WHERE e.id=? LIMIT 1");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

$stmt2 = $pdo->prepare("SELECT ec.*, u.full_name FROM event_comments ec JOIN users u ON u.id = ec.user_id WHERE ec.event_id=? ORDER BY ec.id DESC");
$stmt2->execute([$eventId]);
$comments = $stmt2->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <div class="card shadow-sm mb-3"><div class="card-body">
    <h2><?php echo e($event['title'] ?? 'Event'); ?></h2>
    <div class="text-muted mb-2"><?php echo e($event['category_name'] ?? ''); ?> • by <?php echo e($event['organizer_name'] ?? ''); ?></div>
    <div class="mb-2"><strong>Date:</strong> <?php echo e($event['event_date'] ?? ''); ?> <?php echo e((string)($event['event_time'] ?? '')); ?></div>
    <div class="mb-2"><strong>Venue:</strong> <?php echo e((string)($event['venue'] ?? '')); ?></div>
    <p><?php echo e($event['description'] ?? ''); ?></p>
    <a class="btn btn-success btn-sm" href="join_event.php?event_id=<?php echo $eventId; ?>">Accept / Join</a>
  </div></div>

  <div class="card shadow-sm"><div class="card-body">
    <h4>Comments</h4>
    <form method="post" class="mb-3">
      <textarea name="comment" class="form-control mb-2" rows="3" placeholder="Write your comment..." required></textarea>
      <button class="btn btn-primary btn-sm">Post Comment</button>
    </form>
    <?php foreach ($comments as $comment): ?>
      <div class="border rounded p-2 mb-2">
        <strong><?php echo e($comment['full_name']); ?></strong>
        <div class="small text-muted mb-1"><?php echo e($comment['created_at']); ?></div>
        <div><?php echo e($comment['comment']); ?></div>
      </div>
    <?php endforeach; ?>
  </div></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
