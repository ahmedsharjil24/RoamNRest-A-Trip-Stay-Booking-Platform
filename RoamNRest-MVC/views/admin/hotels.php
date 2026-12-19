<?php view('admin/header', compact('title')); ?>
<?php $e = $editing; // $e = hotel being edited, or null when adding ?>
<section class="card">
  <h2 class="form-title"><?= $e && !empty($e['hotel_id']) ? 'Edit hotel #' . (int)$e['hotel_id'] : 'Add a new hotel' ?></h2>
  <form class="admin-form" method="post" action="index.php?action=admin_hotel_save">
    <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
    <input type="hidden" name="hotel_id" value="<?= (int)($e['hotel_id'] ?? 0) ?>">
    <div><label for="name">Hotel name</label><input id="name" name="name" required value="<?= h($e['name'] ?? '') ?>"></div>
    <div><label for="city">City</label><input id="city" name="city" required value="<?= h($e['city'] ?? '') ?>"></div>
    <div><label for="area">Area (optional)</label><input id="area" name="area" value="<?= h($e['area'] ?? '') ?>"></div>
    <div><label for="amenities">Amenities</label><input id="amenities" name="amenities" placeholder="Free Wi-Fi · Breakfast" value="<?= h($e['amenities'] ?? '') ?>"></div>
    <div><label for="price">Price per night (৳)</label><input id="price" name="price" type="number" min="1" step="1" required value="<?= h($e['price_per_night'] ?? '') ?>"></div>
    <div class="form-actions">
      <button class="btn" type="submit"><?= $e && !empty($e['hotel_id']) ? 'Save changes' : 'Add hotel' ?></button>
      <?php if ($e && !empty($e['hotel_id'])): ?><a href="index.php?action=admin_hotels">Cancel</a><?php endif; ?>
    </div>
  </form>
</section>

<section class="card section-gap">
  <form class="admin-search" method="get" action="index.php">
    <input type="hidden" name="action" value="admin_hotels">
    <input type="search" name="q" placeholder="Search by name, city, area or amenities" value="<?= h($search) ?>">
    <button class="approve-btn" type="submit">Search</button>
    <?php if ($search !== ''): ?><a href="index.php?action=admin_hotels">Clear</a><?php endif; ?>
  </form>
  <p class="lead" style="margin-top:0"><?= $search !== '' ? 'Found' : 'All hotels' ?>: <?= count($hotels) ?></p>
  <div class="table-scroll">
    <table class="admin-table">
      <thead><tr><th>ID</th><th>Name</th><th>City</th><th>Area</th><th>Amenities</th><th>Price / night</th><th>Added by</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$hotels): ?><tr><td colspan="8"><?= $search !== '' ? 'No hotels match your search.' : 'No hotels yet. Add one above.' ?></td></tr><?php endif; ?>
        <?php foreach ($hotels as $ht): ?>
        <tr>
          <td><?= (int)$ht['hotel_id'] ?></td>
          <td><?= h($ht['name']) ?></td>
          <td><?= h($ht['city']) ?></td>
          <td><?= h($ht['area']) ?></td>
          <td><?= h($ht['amenities']) ?></td>
          <td><?= taka($ht['price_per_night']) ?></td>
          <td><?= h($ht['provider_name'] ?? 'Admin') ?></td>
          <td>
            <div class="row-actions">
              <a class="edit-btn" href="index.php?action=admin_hotels&edit=<?= (int)$ht['hotel_id'] ?>">Edit</a>
              <form method="post" action="index.php?action=admin_hotel_delete" onsubmit="return confirm('Delete this hotel?')">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
                <input type="hidden" name="hotel_id" value="<?= (int)$ht['hotel_id'] ?>">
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
