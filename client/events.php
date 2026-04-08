<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login('client');
$events = $pdo->query("SELECT e.*, c.category_name, u.full_name AS organizer_name
                       FROM events e
                       JOIN event_categories c ON c.id = e.category_id
                       JOIN users u ON u.id = e.organizer_id
                       WHERE e.status='approved' AND e.is_posted=1
                       ORDER BY e.event_date ASC, e.event_time ASC")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
  <h2 class="mb-3">Approved Events</h2>
  <div class="row g-3">
    <?php foreach ($events as $event): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
          <div class="card-body d-flex flex-column">
            <h5><?php echo e($event['title']); ?></h5>
            <div class="small text-muted mb-2"><?php echo e($event['category_name']); ?> • by <?php echo e($event['organizer_name']); ?></div>
            <p class="mb-2"><?php echo e(mb_strimwidth($event['description'], 0, 120, '...')); ?></p>
            <div class="mb-3 small"><?php echo e($event['event_date']); ?> <?php echo e((string)$event['event_time']); ?></div>
            <div class="mt-auto d-flex gap-2">
              <a class="btn btn-outline-primary btn-sm" href="event_view.php?id=<?php echo (int)$event['id']; ?>">View</a>
              <a class="btn btn-success btn-sm" href="join_event.php?event_id=<?php echo (int)$event['id']; ?>">Accept / Join</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
