<?php
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/model/paymentModel.php';
require_once __DIR__ . '/view/pagination.php';

$user = require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['payment_id'] ?? 0);
    if (($_POST['action'] ?? '') === 'record_paid')        [$ok, $msg] = record_payment($id, $_POST['method'] ?? '', $_POST['reference'] ?? '', $_POST['note'] ?? '', $user);
    elseif (($_POST['action'] ?? '') === 'record_refund')  [$ok, $msg] = record_refund($id, $_POST['reference'] ?? '', $_POST['note'] ?? '', $user);
    else [$ok, $msg] = [false, 'Unknown action.'];
    flash($msg, $ok ? 'ok' : 'error');
    redirect('admin_payments.php' . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''));
}
$status = in_array($_GET['status'] ?? '', ['unpaid', 'paid', 'refund_due', 'refunded'], true) ? $_GET['status'] : '';
$q = trim($_GET['q'] ?? '');
$page = page_no(); $per = 10;
$sum = payment_summary();
$total = payment_count($status, $q);
$rows = payment_list($status, $q, $per, ($page - 1) * $per);

$pageTitle = 'Payments';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow">Admin · Payments</p><h1>Payment &amp; refund ledger</h1>
<div class="note-box"><strong>Note:</strong> This system does not take or send real money. Admin only records payments and refunds that happened outside (cash / bKash / bank).</div>
<div class="grid stats">
  <div class="card stat"><span>Unpaid (<?= (int)$sum['unpaid']['count'] ?>)</span><strong><?= e(money($sum['unpaid']['total'])) ?></strong></div>
  <div class="card stat"><span>Paid (<?= (int)$sum['paid']['count'] ?>)</span><strong><?= e(money($sum['paid']['total'])) ?></strong></div>
  <div class="card stat"><span>Refund due (<?= (int)$sum['refund_due']['count'] ?>)</span><strong><?= e(money($sum['refund_due']['total'])) ?></strong></div>
  <div class="card stat"><span>Refunded (<?= (int)$sum['refunded']['count'] ?>)</span><strong><?= e(money($sum['refunded']['total'])) ?></strong></div>
</div>
<section class="card table-card" style="min-height:0">
  <div class="tabs">
    <?php foreach (['' => 'All', 'unpaid' => 'Unpaid', 'paid' => 'Paid', 'refund_due' => 'Refund due', 'refunded' => 'Refunded'] as $k => $l): ?>
      <a class="tab<?= $status === (string)$k ? ' active' : '' ?>" href="?<?= e(http_build_query(['status' => $k, 'q' => $q])) ?>"><?= e($l) ?></a>
    <?php endforeach; ?>
  </div>
  <form method="get" class="inline-form" style="margin-bottom:16px"><input type="hidden" name="status" value="<?= e($status) ?>">
    <input name="q" value="<?= e($q) ?>" placeholder="Search booking code" aria-label="Search booking code"><button class="btn-sm" type="submit">Search</button></form>
  <?php if (!$rows): ?><p class="muted">No payment records found.</p><?php else: ?>
  <div class="table-wrap"><table><thead><tr><th>Booking</th><th>Traveller</th><th>Amount</th><th>Status</th><th>Method / Ref</th><th>Recorded by</th><th>Action</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr>
    <td><?= e($r['booking_code']) ?><?= $r['booking_status'] === 'cancelled' ? '<span class="reason">booking cancelled</span>' : '' ?></td>
    <td><?= e($r['traveller']) ?></td><td><?= e(money($r['amount'])) ?></td><td><?= pay_badge($r['status']) ?></td>
    <td><?= e(trim(($r['method'] ?? '') . ' ' . ($r['reference'] ?? ''))) ?: '–' ?></td><td><?= e($r['recorded_by'] ?? '–') ?></td>
    <td>
      <?php if ($r['status'] === 'unpaid' && $r['booking_status'] === 'confirmed'): ?>
        <details class="act"><summary class="btn-sm">Record payment</summary>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="record_paid"><input type="hidden" name="payment_id" value="<?= (int)$r['payment_id'] ?>">
            <select name="method" aria-label="Method"><?php foreach (['cash', 'bkash', 'bank', 'card', 'other'] as $m): ?><option value="<?= e($m) ?>"><?= e($m) ?></option><?php endforeach; ?></select>
            <input name="reference" required maxlength="100" placeholder="Reference (required)"><input name="note" maxlength="500" placeholder="Note (optional)">
            <button class="btn-sm" type="submit">Save payment</button></form></details>
      <?php elseif ($r['status'] === 'refund_due'): ?>
        <details class="act"><summary class="btn-sm">Record refund</summary>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="record_refund"><input type="hidden" name="payment_id" value="<?= (int)$r['payment_id'] ?>">
            <input name="reference" required maxlength="100" placeholder="Reference (required)"><input name="note" maxlength="500" placeholder="Note (optional)">
            <button class="btn-sm" type="submit">Save full refund</button></form></details>
      <?php elseif ($r['status'] === 'refunded'): ?><span class="muted">Locked</span><?php endif; ?>
    </td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php render_pagination($page, $total, $per, ['status' => $status, 'q' => $q]); ?>
</section>
<?php require __DIR__ . '/view/footer.php';
