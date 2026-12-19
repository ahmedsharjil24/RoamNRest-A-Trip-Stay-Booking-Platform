<?php view('admin/header', compact('title')); ?>
<p class="lead">Review and approve new hotel and transport provider applications.</p>
<p><span class="provider-count">Pending applications: <?= (int)$pendingCount ?></span></p>

<div class="filter-links">
  <?php foreach ($filters as $item): ?>
    <a class="<?= $filter === $item ? 'active' : '' ?>" href="index.php?action=admin_providers&status=<?= urlencode($item) ?>"><?= h($item) ?></a>
  <?php endforeach; ?>
</div>

<section class="card">
  <?php if (!$providers): ?>
    <p>No provider applications found for this filter.</p>
  <?php else: ?>
  <div class="table-scroll">
    <table class="admin-table">
      <thead>
        <tr><th>Business / Contact</th><th>Email</th><th>Phone</th><th>Service Type</th><th>Submitted</th><th>Status</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($providers as $p): ?>
        <tr>
          <td><?= h($p['business_name']) ?></td>
          <td><?= h($p['email']) ?></td>
          <td><?= h($p['phone']) ?></td>
          <td><?= h($p['service_type']) ?></td>
          <td><?= h($p['created_at']) ?></td>
          <td><span class="status-pill status-<?= strtolower(h($p['status'])) ?>"><?= h($p['status']) ?></span></td>
          <td>
            <?php if ($p['status'] === 'Pending'): ?>
            <form class="provider-actions" method="post" action="index.php?action=admin_provider_update">
              <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
              <input type="hidden" name="provider_id" value="<?= (int)$p['provider_id'] ?>">
              <input type="hidden" name="filter" value="<?= h($filter) ?>">
              <button class="approve-btn" type="submit" name="decision" value="approve">Approve</button>
              <button class="reject-btn" type="submit" name="decision" value="reject">Reject</button>
            </form>
            <?php endif; ?>
            <form class="provider-actions" method="post" action="index.php?action=admin_provider_delete" onsubmit="return confirm('Delete this provider and all of his hotels / trips?')">
              <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
              <input type="hidden" name="provider_id" value="<?= (int)$p['provider_id'] ?>">
              <input type="hidden" name="filter" value="<?= h($filter) ?>">
              <button class="reject-btn" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
<?php view('admin/footer'); ?>
