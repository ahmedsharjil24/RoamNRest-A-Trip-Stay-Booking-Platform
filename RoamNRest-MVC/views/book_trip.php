<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow"><?= h(ucfirst($trip['mode'])) ?> ticket</p>
    <h1>Book <?= h($trip['name']) ?></h1>
    <p class="lead"><?= h($trip['from_city']) ?> &rarr; <?= h($trip['to_city']) ?> &middot; <?= h(substr($trip['depart_time'], 0, 5)) ?> &rarr; <?= h(substr($trip['arrive_time'], 0, 5)) ?> &middot; <?= taka($trip['price']) ?> per seat</p>
    <?php $soldOut = $available !== null && $available < 1; ?>
    <?php if ($available === null): ?>
      <p id="seats-info" class="seats seats-info"><?= (int)$trip['total_seats'] ?> seats in total &middot; choose a travel date to see available seats</p>
    <?php elseif ($soldOut): ?>
      <p id="seats-info" class="seats seats-full">Sold out on this date &middot; please choose another date</p>
    <?php else: ?>
      <p id="seats-info" class="seats <?= $available <= 5 ? 'seats-low' : 'seats-ok' ?>">Available seats: <?= (int)$available ?> <span>/ <?= (int)$trip['total_seats'] ?> total</span></p>
    <?php endif; ?>

    <section class="card" style="margin-top:30px;max-width:560px">
      <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>
      <form method="post" action="index.php?action=book_trip_submit">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <input type="hidden" name="trip_id" value="<?= (int)$trip['trip_id'] ?>">
        <div class="field">
          <label for="travel_date">Travel date</label>
          <input type="date" id="travel_date" name="travel_date" min="<?= date('Y-m-d') ?>" value="<?= h($date) ?>" required>
        </div>
        <div class="field">
          <label for="seats" id="seats-label">Number of seats (1-<?= $available === null ? 6 : max(1, min(6, $available)) ?>)</label>
          <input type="number" id="seats" name="seats" min="1" max="<?= $available === null ? 6 : max(1, min(6, $available)) ?>" value="1" required<?= $soldOut ? ' disabled' : '' ?>>
        </div>
        <button type="submit" id="book-btn" class="btn"<?= $soldOut ? ' disabled style="opacity:.5;cursor:not-allowed"' : '' ?>>Confirm booking</button>
        <a href="index.php?action=transport" style="margin-left:14px">Cancel</a>
      </form>
    </section>
  </main>
  <script>
  // AJAX: when a date is chosen, ask the server for the free seats (JSON) and update the page without reloading.
  (function () {
    var tripId = <?= (int)$trip['trip_id'] ?>;
    var dateInput = document.getElementById('travel_date');
    var info = document.getElementById('seats-info');
    var seats = document.getElementById('seats');
    var label = document.getElementById('seats-label');
    var btn = document.getElementById('book-btn');

    function setBooking(enabled, max) {
      seats.disabled = !enabled;
      btn.disabled = !enabled;
      btn.style.opacity = enabled ? '' : '.5';
      btn.style.cursor = enabled ? '' : 'not-allowed';
      seats.max = max;
      if (+seats.value > max) seats.value = max;
      label.textContent = 'Number of seats (1-' + max + ')';
    }

    dateInput.addEventListener('change', function () {
      if (!dateInput.value) return;
      info.className = 'seats seats-info';
      info.textContent = 'Checking available seats...';

      fetch('index.php?action=trip_seats&id=' + tripId + '&date=' + encodeURIComponent(dateInput.value), { headers: { 'Accept': 'application/json' } })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (!data.ok) {
            info.className = 'seats seats-full';
            info.textContent = data.error;
            setBooking(false, 1);
            return;
          }
          if (data.available < 1) {
            info.className = 'seats seats-full';
            info.textContent = 'Sold out on this date \u00b7 please choose another date';
            setBooking(false, 1);
          } else {
            info.className = 'seats ' + (data.available <= 5 ? 'seats-low' : 'seats-ok');
            info.textContent = 'Available seats: ' + data.available + ' / ' + data.total + ' total';
            setBooking(true, Math.max(1, Math.min(6, data.available)));
          }
          history.replaceState(null, '', 'index.php?action=book_trip&id=' + tripId + '&date=' + encodeURIComponent(dateInput.value));
        })
        .catch(function () {
          info.className = 'seats seats-info';
          info.textContent = 'Could not check seats right now. You can still try to book.';
          setBooking(true, 6);
        });
    });
  })();
  </script>
<?php view('partials/footer'); ?>
