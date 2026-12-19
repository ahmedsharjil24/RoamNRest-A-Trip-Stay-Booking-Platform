<?php
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/controller/bookingController.php';
require_once __DIR__ . '/model/dashboardModel.php';
require_once __DIR__ . '/view/bookingTable.php';
require_once __DIR__ . '/view/pagination.php';

$user = require_role('traveller');
handle_cancel_post($user);

$tab = in_array($_GET['tab'] ?? '', ['upcoming', 'past', 'cancelled'], true) ? $_GET['tab'] : 'upcoming';
$page = page_no(); $per = 10;
$stats = traveller_stats($user['user_id']);
$counts = [];
foreach (['upcoming', 'past', 'cancelled'] as $t) $counts[$t] = booking_count(['user_id' => $user['user_id'], 'when' => $t]);
$rows = booking_list(['user_id' => $user['user_id'], 'when' => $tab], $per, ($page - 1) * $per);

$pageTitle = 'My dashboard';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow">Your trips</p><h1>Welcome back, <?= e($user['name']) ?></h1>
<p class="lead">Your upcoming trips, stays and payments in one place.</p>
<div class="grid stats">
  <div class="card stat"><span>Upcoming trips</span><strong><?= (int)$stats['upcoming_trips'] ?></strong></div>
  <div class="card stat"><span>Upcoming hotel stays</span><strong><?= (int)$stats['hotel_stays'] ?></strong></div>
  <div class="card stat"><span>Total bookings</span><strong><?= (int)$stats['total'] ?></strong></div>
  <div class="card stat"><span>Refund due to you</span><strong><?= e(money($stats['refund_due'])) ?></strong></div>
</div>
<section class="card table-card" style="min-height:0">
  <h2 class="form-title">My bookings</h2>
  <div class="tabs">
    <?php foreach (['upcoming' => 'Upcoming', 'past' => 'Past', 'cancelled' => 'Cancelled'] as $k => $label): ?>
      <a class="tab<?= $tab === $k ? ' active' : '' ?>" href="?tab=<?= e($k) ?>"><?= e($label) ?> (<?= (int)$counts[$k] ?>)</a>
    <?php endforeach; ?>
  </div>
  <?php render_booking_table($rows, false, true); render_pagination($page, $counts[$tab], $per, ['tab' => $tab]); ?>
</section>
<?php require __DIR__ . '/view/footer.php';
