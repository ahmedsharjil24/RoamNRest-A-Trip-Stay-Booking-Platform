<?php
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/controller/bookingController.php';
require_once __DIR__ . '/view/bookingTable.php';
require_once __DIR__ . '/view/pagination.php';

$user = require_role('admin');
handle_cancel_post($user);

$f = ['q' => trim($_GET['q'] ?? ''), 'kind' => $_GET['kind'] ?? '', 'when' => $_GET['when'] ?? '', 'pay' => $_GET['pay'] ?? ''];
$page = page_no(); $per = 10;
$total = booking_count($f);
$rows = booking_list($f, $per, ($page - 1) * $per);
$sel = function ($name, $val) use ($f) { return ($f[$name] === $val) ? ' selected' : ''; };

$pageTitle = 'All bookings';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow">Admin · Bookings</p><h1>All bookings</h1>
<form class="card filters" method="get" style="min-height:0">
  <div class="field"><label for="q">Booking code</label><input id="q" name="q" value="<?= e($f['q']) ?>" placeholder="RNR-T-000001"></div>
  <div class="field"><label for="kind">Type</label><select id="kind" name="kind"><option value="">All</option><option value="transport"<?= $sel('kind', 'transport') ?>>Transport</option><option value="hotel"<?= $sel('kind', 'hotel') ?>>Hotel</option></select></div>
  <div class="field"><label for="when">Time</label><select id="when" name="when"><option value="">All</option><option value="upcoming"<?= $sel('when', 'upcoming') ?>>Upcoming</option><option value="past"<?= $sel('when', 'past') ?>>Past</option><option value="cancelled"<?= $sel('when', 'cancelled') ?>>Cancelled</option></select></div>
  <div class="field"><label for="pay">Payment</label><select id="pay" name="pay"><option value="">All</option>
    <?php foreach (['unpaid' => 'Unpaid', 'paid' => 'Paid', 'refund_due' => 'Refund due', 'refunded' => 'Refunded'] as $k => $l): ?><option value="<?= e($k) ?>"<?= $sel('pay', $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
  <button class="btn" style="height:48px" type="submit">Filter</button>
</form>
<section class="card table-card" style="min-height:0">
  <?php render_booking_table($rows, true, true); render_pagination($page, $total, $per, ['q' => $f['q'], 'kind' => $f['kind'], 'when' => $f['when'], 'pay' => $f['pay']]); ?>
</section>
<?php require __DIR__ . '/view/footer.php';
