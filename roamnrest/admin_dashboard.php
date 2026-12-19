<?php
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/model/dashboardModel.php';

$user = require_role('admin');
$s = admin_stats();
$pending = db_rows("SELECT p.business_name, p.service_type, u.created_at FROM users u JOIN provider_profiles p ON p.provider_id = u.user_id WHERE u.status = 'pending' AND u.role = 'provider' ORDER BY u.created_at LIMIT 5");
$activity = recent_activity(8);

$pageTitle = 'Admin dashboard';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow">Admin</p><h1>Platform overview</h1>
<p class="lead"><a href="operations.php">Open live overview</a></p>
<div class="grid stats">
  <div class="card stat"><span>Total users</span><strong><?= (int)$s['users'] ?></strong></div>
  <div class="card stat"><span>Active providers</span><strong><?= (int)$s['providers'] ?></strong></div>
  <div class="card stat"><span>Pending providers</span><strong><a href="admin_providers.php"><?= (int)$s['pending'] ?></a></strong></div>
  <div class="card stat"><span>Today's bookings</span><strong><?= (int)$s['today'] ?></strong></div>
  <div class="card stat"><span>Refund due</span><strong><a href="admin_payments.php?status=refund_due"><?= (int)$s['refund_cnt'] ?> · <?= e(money($s['refund_amt'])) ?></a></strong></div>
  <div class="card stat"><span>Total paid</span><strong><?= e(money($s['paid_total'])) ?></strong></div>
  <div class="card stat"><span>Open complaints</span><strong><a href="support_ticket.php"><?= (int)$s['complaints'] ?></a></strong></div>
</div>
<div class="two">
  <section class="card" style="min-height:0"><h2 class="form-title">Pending providers</h2>
    <?php if (!$pending): ?><p class="muted">No pending providers.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Business</th><th>Type</th><th>Applied</th></tr></thead><tbody>
    <?php foreach ($pending as $p): ?><tr><td><?= e($p['business_name']) ?></td><td><?= e($p['service_type']) ?></td><td><?= e($p['created_at']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div><p class="muted"><a href="admin_providers.php">Review applications</a></p><?php endif; ?></section>
  <section class="card" style="min-height:0"><h2 class="form-title">Recent activity</h2>
    <ul class="log"><?php foreach ($activity as $a): ?><li><?= e($a['name']) ?>: <?= e($a['action']) ?> <?= e($a['details']) ?><time><?= e($a['created_at']) ?></time></li><?php endforeach; ?></ul></section>
</div>
<?php require __DIR__ . '/view/footer.php';
