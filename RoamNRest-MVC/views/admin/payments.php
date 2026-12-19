<?php view('admin/header', compact('title')); ?>
<section class="card">
  <p>Total collected: <strong><?= taka($totals['collected']) ?></strong> ·
     Refunded: <strong><?= taka($totals['refunded']) ?></strong> ·
     Records: <strong><?= (int)$totals['records'] ?></strong></p>
</section>
<section class="card table-card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Payment</th><th>Customer</th><th>Booking</th><th>Amount</th><th>Method</th><th>Status</th><th>Reference</th><th></th></tr></thead>
      <tbody>
        <?php if (!$payments): ?><tr><td colspan="8">No payments yet.</td></tr><?php endif; ?>
        <?php foreach ($payments as $p): ?>
        <tr>
          <td>#<?= (int)$p['payment_id'] ?></td>
          <td><?= h($p['full_name']) ?></td>
          <td>#<?= (int)$p['booking_id'] ?> · <?= h($p['type']) ?> · <?= h($p['details']) ?> (<?= h($p['booking_status']) ?>)</td>
          <td><?= taka($p['amount']) ?></td>
          <td><?= h($p['method']) ?></td>
          <td><?= h($p['status']) ?></td>
          <td><?= h($p['transaction_ref']) ?></td>
          <td>
            <?php if ($p['status'] === 'Paid'): ?>
            <form method="post" action="index.php?action=admin_payment_refund" onsubmit="return confirm('Record a refund for this payment?')">
              <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
              <input type="hidden" name="payment_id" value="<?= (int)$p['payment_id'] ?>">
              <button type="submit" style="border:0;background:none;color:#b42318;cursor:pointer;font:inherit">Refund</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php view('admin/footer'); ?>
