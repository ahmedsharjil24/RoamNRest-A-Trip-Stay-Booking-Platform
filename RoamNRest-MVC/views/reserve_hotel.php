<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Hotel reservation</p>
    <h1>Reserve <?= h($hotel['name']) ?></h1>
    <p class="lead"><?= h($hotel['area'] !== '' ? $hotel['area'] . ', ' . $hotel['city'] : $hotel['city']) ?> &middot; <?= taka($hotel['price_per_night']) ?> per night</p>

    <section class="card" style="margin-top:30px;max-width:560px">
      <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>
      <form method="post" action="index.php?action=reserve_hotel_submit">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <input type="hidden" name="hotel_id" value="<?= (int)$hotel['hotel_id'] ?>">
        <div class="row">
          <div class="field">
            <label for="check_in">Check-in</label>
            <input type="date" id="check_in" name="check_in" min="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="field">
            <label for="check_out">Check-out</label>
            <input type="date" id="check_out" name="check_out" min="<?= date('Y-m-d') ?>" required>
          </div>
        </div>
        <div class="field">
          <label for="rooms">Number of rooms (1-5)</label>
          <input type="number" id="rooms" name="rooms" min="1" max="5" value="1" required>
        </div>
        <button type="submit" class="btn">Confirm reservation</button>
        <a href="index.php?action=hotels" style="margin-left:14px">Cancel</a>
      </form>
    </section>
  </main>
<?php view('partials/footer'); ?>
