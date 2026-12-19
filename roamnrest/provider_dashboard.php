<?php
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/model/dashboardModel.php';
require_once __DIR__ . '/view/bookingTable.php';
require_once __DIR__ . '/view/pagination.php';

$user = require_role('provider');
$page = page_no(); $per = 10;
$f = ['provider_id' => $user['user_id']];      // ownership: every provider query is scoped to the logged-in provider
$stats = provider_stats($user['user_id']);
$total = booking_count($f);
$rows = booking_list($f, $per, ($page - 1) * $per);

$pageTitle = 'Provider dashboard';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow">Provider</p><h1>My services overview</h1>
<p class="lead">Only your own schedules, hotels and bookings.</p>
<div class="grid stats">
  <div class="card stat"><span>Active schedules</span><strong><?= (int)$stats['schedules'] ?></strong></div>
  <div class="card stat"><span>Hotels</span><strong><?= (int)$stats['hotels'] ?></strong></div>
  <div class="card stat"><span>Upcoming bookings</span><strong><?= (int)$stats['upcoming'] ?></strong></div>
  <div class="card stat"><span>Total earnings (paid)</span><strong><?= e(money($stats['earnings'])) ?></strong></div>
  <div class="card stat"><span>Open complaints</span><strong><a href="support_ticket.php"><?= (int)$stats['complaints'] ?></a></strong></div>
</div>
<section class="card table-card" style="min-height:0">
  <h2 class="form-title">Bookings on my services</h2>
  <?php render_booking_table($rows, true, false); render_pagination($page, $total, $per); ?>
</section>
<?php require __DIR__ . '/view/footer.php';
