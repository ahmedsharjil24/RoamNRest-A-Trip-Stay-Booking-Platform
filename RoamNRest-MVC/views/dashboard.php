<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Your trips</p>
    <h1 id="dash-title">Dashboard</h1>
    <?php if (!$loggedIn): ?>
    <p class="lead" id="dash-sub">Log in to see your bookings.</p>
    <p style="margin-top:20px"><a class="btn" href="index.php?action=login" style="display:inline-flex;align-items:center">Log in</a></p>
    <?php else: ?>
    <p class="lead" id="dash-sub">Welcome, <?= h($name) ?>.</p>

    <?php if ($success): ?><div class="notice" role="status" style="margin-top:20px"><?= h($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318;margin-top:20px" role="alert"><?= h($error) ?></div><?php endif; ?>

    <div class="grid stats">
      <div class="card stat"><span>Upcoming trips</span><strong><?= (int)$stats['upcoming'] ?></strong></div>
      <div class="card stat"><span>Hotel stays</span><strong><?= (int)$stats['hotels'] ?></strong></div>
      <div class="card stat"><span>Total bookings</span><strong><?= (int)$stats['total'] ?></strong></div>
    </div>

    <section class="card table-card">
      <h2 class="form-title">Recent bookings</h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Booking</th><th>Type</th><th>Details</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th><th></th></tr></thead>
          <tbody>
            <?php if (!$bookings): ?><tr><td colspan="8">No bookings yet. Book a <a href="index.php?action=transport">ticket</a> or reserve a <a href="index.php?action=hotels">hotel</a>.</td></tr><?php endif; ?>
            <?php foreach ($bookings as $b): ?>
            <tr>
              <td>#<?= (int)$b['booking_id'] ?></td>
              <td><?= h($b['type']) ?></td>
              <td><?= h($b['details']) ?><?= $b['type'] === 'Hotel' ? ' · ' . (int)$b['quantity'] . ' room(s)' : ' · ' . (int)$b['quantity'] . ' seat(s)' ?></td>
              <td><?= h($b['booking_date']) ?><?= $b['check_out'] ? ' &rarr; ' . h($b['check_out']) : '' ?></td>
              <td><?= taka($b['total']) ?></td>
              <td><?= h($b['status']) ?></td>
              <td><?php if (isset($payments[(int)$b['booking_id']])): ?><?= h($payments[(int)$b['booking_id']]['status']) ?><?php elseif ($b['status'] === 'Confirmed'): ?><a href="index.php?action=pay_booking&amp;booking_id=<?= (int)$b['booking_id'] ?>">Pay now</a><?php else: ?>Unpaid<?php endif; ?></td>
              <td>
                <?php if ($b['status'] === 'Confirmed'): ?>
                <form method="post" action="index.php?action=cancel_booking" onsubmit="return confirm('Cancel this booking?')">
                  <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                  <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                  <button type="submit" style="border:0;background:none;color:#b42318;cursor:pointer;font:inherit">Cancel</button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
    <?php endif; ?>
  </main>
<?php view('partials/footer'); ?>
