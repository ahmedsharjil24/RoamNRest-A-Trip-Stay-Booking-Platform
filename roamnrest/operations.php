<?php
require_once __DIR__ . '/controller/common.php';
$user = require_role(['provider', 'admin']);
$pageTitle = 'Live overview';
$extraJs = ['assets/js/overview.js'];
require __DIR__ . '/view/header.php';
$isAdmin = $user['role'] === 'admin';
?>
<p class="eyebrow"><?= $isAdmin ? 'Admin' : 'Provider' ?></p><h1>Live overview</h1>
<p class="live"><span class="dot"></span>Updates every 10 seconds (AJAX polling) · last update: <span id="ov-updated">–</span></p>
<div class="notice error" id="ov-msg" hidden></div>
<div class="grid stats">
  <div class="card stat"><span>Bookings today</span><strong id="ov-today">–</strong></div>
  <div class="card stat"><span>Departures in 24h</span><strong id="ov-dep">–</strong></div>
  <div class="card stat"><span>Check-ins in 24h</span><strong id="ov-chk">–</strong></div>
  <div class="card stat"><span>Open complaints</span><strong id="ov-cmp">–</strong></div>
  <?php if ($isAdmin): ?><div class="card stat"><span>Refund due</span><strong id="ov-refund">–</strong></div><?php endif; ?>
</div>
<section class="card table-card" style="min-height:0"><h2 class="form-title">Latest bookings</h2>
  <div class="table-wrap"><table><thead><tr><th>Code</th><th>Traveller</th><th>Details</th><th>Amount</th><th>Status</th></tr></thead><tbody id="ov-recent"></tbody></table></div></section>
<?php require __DIR__ . '/view/footer.php';
