<?php view('admin/header', compact('title')); ?>
<p class="lead">Total bookings: <?= count($bookings) ?></p>

<section class="card">
  <div class="table-scroll">
    <table class="admin-table" style="min-width:1000px">
      <thead><tr><th>ID</th><th>Customer</th><th>Type</th><th>Details</th><th>Date</th><th>Qty</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$bookings): ?><tr><td colspan="9">No bookings yet.</td></tr><?php endif; ?>
        <?php foreach ($bookings as $b): ?>
        <tr>
          <td>#<?= (int)$b['booking_id'] ?></td>
          <td><?= h($b['full_name']) ?></td>
          <td><?= h($b['type']) ?></td>
          <td><?= h($b['details']) ?></td>
          <td><?= h($b['booking_date']) ?><?= $b['check_out'] ? ' &rarr; ' . h($b['check_out']) : '' ?></td>
          <td><?= (int)$b['quantity'] ?></td>
          <td><?= taka($b['total']) ?></td>
          <td><span class="status-pill status-<?= strtolower(h($b['status'])) ?>"><?= h($b['status']) ?></span></td>
          <td>
            <div class="row-actions">
              <form class="provider-actions" method="post" action="index.php?action=admin_booking_status">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
                <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                <select name="status">
                  <?php foreach ($statuses as $st): ?><option<?= $b['status'] === $st ? ' selected' : '' ?>><?= $st ?></option><?php endforeach; ?>
                </select>
                <button class="approve-btn" type="submit">Update</button>
              </form>
              <form method="post" action="index.php?action=admin_booking_delete" onsubmit="return confirm('Delete this booking?')">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
                <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                <button class="reject-btn" type="submit">Delete</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php view('admin/footer'); ?>
