<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Booking payment</p>
    <h1>Pay for booking #<?= (int)$booking['booking_id'] ?></h1>
    <?php if ($success): ?><div class="notice" role="status" style="margin-top:20px"><?= h($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318;margin-top:20px" role="alert"><?= h($error) ?></div><?php endif; ?>
    <section class="card" style="margin-top:20px">
      <p><strong><?= h($booking['type']) ?></strong> · <?= h($booking['details']) ?></p>
      <p>Date: <?= h($booking['booking_date']) ?><?= $booking['check_out'] ? ' &rarr; ' . h($booking['check_out']) : '' ?></p>
      <p>Amount to pay: <strong><?= taka($booking['total']) ?></strong></p>
      <?php if ($payment): ?>
        <p>Payment status: <strong><?= h($payment['status']) ?></strong> via <?= h($payment['method']) ?></p>
        <p>Transaction reference: <?= h($payment['transaction_ref']) ?></p>
        <p><a class="btn" href="index.php?action=dashboard" style="display:inline-flex;align-items:center">Back to dashboard</a></p>
      <?php elseif ($booking['status'] !== 'Confirmed'): ?>
        <p>This booking is <?= h($booking['status']) ?>, so it cannot be paid.</p>
        <p><a href="index.php?action=dashboard">Back to dashboard</a></p>
      <?php else: ?>
        <form method="post" action="index.php?action=pay_booking_submit">
          <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
          <input type="hidden" name="booking_id" value="<?= (int)$booking['booking_id'] ?>">
          <p><label><input type="radio" name="method" value="bKash" required> bKash</label></p>
          <p><label><input type="radio" name="method" value="Card"> Card</label></p>
          <p><label><input type="radio" name="method" value="Cash"> Cash</label></p>
          <button class="btn" type="submit">Pay <?= taka($booking['total']) ?></button>
        </form>
        <p style="margin-top:12px">Demo payment for this course project. No real money is charged.</p>
      <?php endif; ?>
    </section>
  </main>
<?php view('partials/footer'); ?>
