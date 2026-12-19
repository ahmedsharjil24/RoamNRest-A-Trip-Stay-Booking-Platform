<?php view('admin/header', compact('title')); ?>
<?php $e = $editing; // $e = trip being edited, or null when adding ?>
<section class="card">
  <h2 class="form-title"><?= $e && !empty($e['trip_id']) ? 'Edit trip #' . (int)$e['trip_id'] : 'Add a new trip' ?></h2>
  <form class="admin-form" method="post" action="index.php?action=admin_trip_save">
    <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
    <input type="hidden" name="trip_id" value="<?= (int)($e['trip_id'] ?? 0) ?>">
    <div>
      <label for="mode">Type</label>
      <select id="mode" name="mode">
        <?php foreach (['bus' => 'Bus', 'train' => 'Train', 'air' => 'Air'] as $val => $label): ?>
        <option value="<?= $val ?>"<?= ($e['mode'] ?? 'bus') === $val ? ' selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div><label for="name">Name</label><input id="name" name="name" required placeholder="Green Line AC" value="<?= h($e['name'] ?? '') ?>"></div>
    <div><label for="from_city">From</label><input id="from_city" name="from_city" required value="<?= h($e['from_city'] ?? '') ?>"></div>
    <div><label for="to_city">To</label><input id="to_city" name="to_city" required value="<?= h($e['to_city'] ?? '') ?>"></div>
    <div><label for="depart_time">Departure</label><input id="depart_time" name="depart_time" type="time" required value="<?= h(substr($e['depart_time'] ?? '', 0, 5)) ?>"></div>
    <div><label for="arrive_time">Arrival</label><input id="arrive_time" name="arrive_time" type="time" required value="<?= h(substr($e['arrive_time'] ?? '', 0, 5)) ?>"></div>
    <div><label for="price">Price per seat (৳)</label><input id="price" name="price" type="number" min="1" step="1" required value="<?= h($e['price'] ?? '') ?>"></div>
    <div><label for="total_seats">Total seats (bus 40 · air 72 · train 120)</label><input id="total_seats" name="total_seats" type="number" min="1" max="1000" step="1" required value="<?= h($e['total_seats'] ?? 40) ?>"></div>
    <div class="form-actions">
      <button class="btn" type="submit"><?= $e && !empty($e['trip_id']) ? 'Save changes' : 'Add trip' ?></button>
      <?php if ($e && !empty($e['trip_id'])): ?><a href="index.php?action=admin_transport">Cancel</a><?php endif; ?>
    </div>
  </form>
</section>

<section class="card section-gap">
  <form class="admin-search" method="get" action="index.php">
    <input type="hidden" name="action" value="admin_transport">
    <input type="search" name="q" placeholder="Search by name, from or to city" value="<?= h($search) ?>">
    <select name="mode">
      <option value="">All types</option>
      <?php foreach (['bus' => 'Bus', 'train' => 'Train', 'air' => 'Air'] as $val => $label): ?>
      <option value="<?= $val ?>"<?= $mode === $val ? ' selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>
    <button class="approve-btn" type="submit">Search</button>
    <?php if ($search !== '' || $mode !== ''): ?><a href="index.php?action=admin_transport">Clear</a><?php endif; ?>
  </form>
  <p class="lead" style="margin-top:0"><?= ($search !== '' || $mode !== '') ? 'Found' : 'All trips' ?>: <?= count($trips) ?></p>
  <div class="table-scroll">
    <table class="admin-table">
      <thead><tr><th>ID</th><th>Type</th><th>Name</th><th>Route</th><th>Time</th><th>Price</th><th>Seats</th><th>Added by</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$trips): ?><tr><td colspan="9"><?= ($search !== '' || $mode !== '') ? 'No trips match your search.' : 'No trips yet. Add one above.' ?></td></tr><?php endif; ?>
        <?php foreach ($trips as $t): ?>
        <tr>
          <td><?= (int)$t['trip_id'] ?></td>
          <td><?= h(ucfirst($t['mode'])) ?></td>
          <td><?= h($t['name']) ?></td>
          <td><?= h($t['from_city']) ?> &rarr; <?= h($t['to_city']) ?></td>
          <td><?= h(substr($t['depart_time'], 0, 5)) ?> &rarr; <?= h(substr($t['arrive_time'], 0, 5)) ?></td>
          <td><?= taka($t['price']) ?></td>
          <td><?= (int)$t['total_seats'] ?></td>
          <td><?= h($t['provider_name'] ?? 'Admin') ?></td>
          <td>
            <div class="row-actions">
              <a class="edit-btn" href="index.php?action=admin_transport&edit=<?= (int)$t['trip_id'] ?>">Edit</a>
              <form method="post" action="index.php?action=admin_trip_delete" onsubmit="return confirm('Delete this trip?')">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
                <input type="hidden" name="trip_id" value="<?= (int)$t['trip_id'] ?>">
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
<script>
// When adding a new trip, fill the usual seat count for the chosen type
(function () {
  var mode = document.getElementById('mode'), seats = document.getElementById('total_seats');
  var isEdit = <?= $e && !empty($e['trip_id']) ? 'true' : 'false' ?>;
  var usual = { bus: 40, air: 72, train: 120 };
  if (mode && seats && !isEdit) {
    mode.addEventListener('change', function () { seats.value = usual[mode.value]; });
    seats.value = usual[mode.value];
  }
})();
</script>
<?php view('admin/footer'); ?>
