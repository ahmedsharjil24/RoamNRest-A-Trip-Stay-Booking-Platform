<?php view('admin/header', compact('title')); ?>
<p class="lead">Welcome, <?= h($adminName) ?>.</p>

<div class="admin-cards">
  <div class="card admin-stat"><span>Total Users</span><strong><?= (int)$totalUsers ?></strong></div>
  <div class="card admin-stat"><span>Providers</span><strong><?= (int)$totalProviders ?></strong><small><?= (int)$pendingCount ?> pending</small></div>
  <div class="card admin-stat"><span>Hotels</span><strong><?= (int)$totalHotels ?></strong></div>
  <div class="card admin-stat"><span>Transport trips</span><strong><?= (int)$totalTrips ?></strong></div>
  <div class="card admin-stat"><span>Bookings</span><strong><?= (int)$totalBookings ?></strong></div>
  <div class="card admin-stat"><span>Payments collected</span><strong><?= taka($paymentTotals['collected']) ?></strong><small><?= (int)$paymentTotals['records'] ?> record(s)</small></div>
</div>

<div class="card admin-note">
  <h2 class="form-title">Admin access is active</h2>
  <p>Users, Providers, Hotels, Transport, Bookings and Payments are fully working (add, edit, delete, refund).</p>
</div>
<?php view('admin/footer'); ?>
