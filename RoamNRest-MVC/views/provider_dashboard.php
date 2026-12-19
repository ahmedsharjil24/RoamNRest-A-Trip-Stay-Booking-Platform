<?php
view('partials/header', compact('title', 'page'));

$status = $provider['status'];
$badge  = ['Pending' => 'background:#fff4d6;color:#8a6100', 'Approved' => '', 'Rejected' => 'background:#fdecea;color:#b42318'][$status] ?? '';
$what   = $isHotel ? 'hotel' : 'transport';
$e      = $editing; // listing being edited, or null when adding
$editId = $isHotel ? (int)($e['hotel_id'] ?? 0) : (int)($e['trip_id'] ?? 0);
?>
  <main class="page prov">
    <p class="eyebrow">Provider dashboard</p>
    <h1>Welcome, <?= h($provider['business_name']) ?></h1>
    <p class="lead" style="text-align:center">Manage your <?= h($what) ?> business on Roam-N-Rest.</p>

    <?php if ($success): ?><div class="notice" role="status"><?= h($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>

    <?php if ($status === 'Pending'): ?>
      <div class="notice" style="background:#fff4d6;border-color:#f1e0a6;color:#8a6100" role="status">Your application is waiting for admin approval. After approval you can add your <?= h($what) ?> listings here and customers will see them.</div>
    <?php elseif ($status === 'Rejected'): ?>
      <div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert">Your application was rejected by the admin, so your listings are hidden from customers. Please contact support for help.</div>
    <?php endif; ?>

    <?php if ($approved): ?>
    <div class="grid stats">
      <div class="card stat"><span><?= $isHotel ? 'My hotels' : 'My trips' ?></span><strong><?= (int)$stats['listings'] ?></strong></div>
      <div class="card stat"><span>Active bookings</span><strong><?= (int)$stats['bookings'] ?></strong></div>
      <div class="card stat"><span>Paid by customers</span><strong><?= taka($stats['earned']) ?></strong></div>
    </div>

    <!-- Add / edit form -->
    <section class="card prov-card">
      <h2 class="form-title"><?php
        if ($editId) echo $isHotel ? 'Edit hotel #' . $editId : 'Edit trip #' . $editId;
        else echo $isHotel ? 'Add a new hotel' : 'Add a new trip';
      ?></h2>
      <form method="post" action="index.php?action=provider_listing_save">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <?php if ($isHotel): ?>
        <input type="hidden" name="hotel_id" value="<?= $editId ?>">
        <div class="prov-form">
          <div class="field"><label for="name">Hotel name</label><input id="name" name="name" required value="<?= h($e['name'] ?? '') ?>"></div>
          <div class="field"><label for="city">City</label><input id="city" name="city" required value="<?= h($e['city'] ?? '') ?>"></div>
          <div class="field"><label for="area">Area (optional)</label><input id="area" name="area" value="<?= h($e['area'] ?? '') ?>"></div>
          <div class="field"><label for="amenities">Amenities</label><input id="amenities" name="amenities" placeholder="Free Wi-Fi · Breakfast" value="<?= h($e['amenities'] ?? '') ?>"></div>
          <div class="field"><label for="price">Price per night (৳)</label><input id="price" name="price" type="number" min="1" step="1" required value="<?= h($e['price_per_night'] ?? '') ?>"></div>
        </div>
        <?php else: ?>
        <input type="hidden" name="trip_id" value="<?= $editId ?>">
        <div class="prov-form">
          <div class="field">
            <label for="mode">Type</label>
            <select id="mode" name="mode">
              <?php foreach (['bus' => 'Bus', 'train' => 'Train', 'air' => 'Air'] as $val => $label): ?>
              <option value="<?= $val ?>"<?= ($e['mode'] ?? 'bus') === $val ? ' selected' : '' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label for="name">Name</label><input id="name" name="name" required placeholder="Green Line AC" value="<?= h($e['name'] ?? '') ?>"></div>
          <div class="field"><label for="from_city">From</label><input id="from_city" name="from_city" required value="<?= h($e['from_city'] ?? '') ?>"></div>
          <div class="field"><label for="to_city">To</label><input id="to_city" name="to_city" required value="<?= h($e['to_city'] ?? '') ?>"></div>
          <div class="field"><label for="depart_time">Departure</label><input id="depart_time" name="depart_time" type="time" required value="<?= h(substr($e['depart_time'] ?? '', 0, 5)) ?>"></div>
          <div class="field"><label for="arrive_time">Arrival</label><input id="arrive_time" name="arrive_time" type="time" required value="<?= h(substr($e['arrive_time'] ?? '', 0, 5)) ?>"></div>
          <div class="field"><label for="price">Price per seat (৳)</label><input id="price" name="price" type="number" min="1" step="1" required value="<?= h($e['price'] ?? '') ?>"></div>
          <div class="field"><label for="total_seats">Total seats</label><input id="total_seats" name="total_seats" type="number" min="1" max="1000" step="1" required value="<?= h($e['total_seats'] ?? 40) ?>"><div class="hint">Bus 40 · Air 72 · Train 120</div></div>
        </div>
        <?php endif; ?>
        <div class="prov-actions">
          <button class="btn" type="submit"><?= $editId ? 'Save changes' : ($isHotel ? 'Add hotel' : 'Add trip') ?></button>
          <?php if ($editId): ?><a href="index.php?action=provider_dashboard">Cancel</a><?php endif; ?>
        </div>
        <p class="muted" style="margin-top:14px">Your listings are shown to customers right away while your account is approved.</p>
      </form>
    </section>

    <!-- My listings -->
    <section class="card prov-card table-card">
      <h2 class="form-title"><?= $isHotel ? 'My hotels' : 'My trips' ?></h2>
      <div class="table-wrap">
        <table>
          <?php if ($isHotel): ?>
          <thead><tr><th>Name</th><th>Location</th><th>Amenities</th><th>Price / night</th><th></th></tr></thead>
          <tbody>
            <?php if (!$listings): ?><tr><td colspan="5">No hotels yet. Add your first hotel above.</td></tr><?php endif; ?>
            <?php foreach ($listings as $l): ?>
            <tr>
              <td><?= h($l['name']) ?></td>
              <td><?= h($l['area'] !== '' ? $l['area'] . ', ' . $l['city'] : $l['city']) ?></td>
              <td><?= h($l['amenities']) ?></td>
              <td><?= taka($l['price_per_night']) ?></td>
              <td class="prov-row">
                <a href="index.php?action=provider_dashboard&amp;edit=<?= (int)$l['hotel_id'] ?>">Edit</a>
                <form method="post" action="index.php?action=provider_listing_delete" onsubmit="return confirm('Delete this hotel?')">
                  <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                  <input type="hidden" name="hotel_id" value="<?= (int)$l['hotel_id'] ?>">
                  <button type="submit" class="link-danger">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <?php else: ?>
          <thead><tr><th>Type</th><th>Name</th><th>Route</th><th>Time</th><th>Price</th><th>Seats</th><th></th></tr></thead>
          <tbody>
            <?php if (!$listings): ?><tr><td colspan="7">No trips yet. Add your first trip above.</td></tr><?php endif; ?>
            <?php foreach ($listings as $l): ?>
            <tr>
              <td><?= h(ucfirst($l['mode'])) ?></td>
              <td><?= h($l['name']) ?></td>
              <td><?= h($l['from_city']) ?> &rarr; <?= h($l['to_city']) ?></td>
              <td><?= h(substr($l['depart_time'], 0, 5)) ?> &rarr; <?= h(substr($l['arrive_time'], 0, 5)) ?></td>
              <td><?= taka($l['price']) ?></td>
              <td><?= (int)$l['total_seats'] ?></td>
              <td class="prov-row">
                <a href="index.php?action=provider_dashboard&amp;edit=<?= (int)$l['trip_id'] ?>">Edit</a>
                <form method="post" action="index.php?action=provider_listing_delete" onsubmit="return confirm('Delete this trip?')">
                  <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                  <input type="hidden" name="trip_id" value="<?= (int)$l['trip_id'] ?>">
                  <button type="submit" class="link-danger">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <?php endif; ?>
        </table>
      </div>
    </section>

    <!-- Bookings on my listings -->
    <section class="card prov-card table-card">
      <h2 class="form-title">Customer bookings</h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Booking</th><th>Customer</th><th>Details</th><th>Date</th><th><?= $isHotel ? 'Rooms' : 'Seats' ?></th><th>Total</th><th>Status</th><th>Payment</th></tr></thead>
          <tbody>
            <?php if (!$bookings): ?><tr><td colspan="8">No bookings yet. They will appear here when customers book your <?= h($what) ?>.</td></tr><?php endif; ?>
            <?php foreach ($bookings as $b): ?>
            <tr>
              <td>#<?= (int)$b['booking_id'] ?></td>
              <td><?= h($b['full_name']) ?></td>
              <td><?= h($b['details']) ?></td>
              <td><?= h($b['booking_date']) ?><?= $b['check_out'] ? ' &rarr; ' . h($b['check_out']) : '' ?></td>
              <td><?= (int)$b['quantity'] ?></td>
              <td><?= taka($b['total']) ?></td>
              <td><?= h($b['status']) ?></td>
              <td><?= h($b['payment_status'] ?? 'Unpaid') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
    <?php endif; ?>

    <!-- Business details -->
    <section class="card profile-card provider-dash prov-card">
      <h2 class="form-title">Business details</h2>
      <dl class="details">
        <div><dt>Business / contact name</dt><dd><?= h($provider['business_name']) ?></dd></div>
        <div><dt>Service type</dt><dd><?= h($provider['service_type']) ?></dd></div>
        <div><dt>Email</dt><dd><?= h($provider['email']) ?></dd></div>
        <div><dt>Phone</dt><dd><?= h($provider['phone']) ?></dd></div>
        <div><dt>Application status</dt><dd><span class="badge" style="<?= $badge ?>"><?= h($status) ?></span></dd></div>
        <div><dt>Applied on</dt><dd><?= h(date('d M Y', strtotime($provider['created_at']))) ?></dd></div>
        <?php if (!empty($provider['reviewed_at'])): ?>
        <div><dt>Reviewed on</dt><dd><?= h(date('d M Y', strtotime($provider['reviewed_at']))) ?></dd></div>
        <?php endif; ?>
      </dl>
      <p style="margin-top:24px"><a href="index.php?action=provider_logout">Log out</a></p>
    </section>
  </main>
<?php view('partials/footer'); ?>
