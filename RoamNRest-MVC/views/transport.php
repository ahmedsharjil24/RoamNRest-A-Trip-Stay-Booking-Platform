<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Bus / Train / Air</p>
    <h1>Find your ride</h1>
    <p class="lead">Compare tickets across bus, train and air.</p>

    <form class="card search-bar" method="get" action="index.php">
      <input type="hidden" name="action" value="transport">
      <div class="field"><label for="from">From</label><input type="text" id="from" name="from" placeholder="Dhaka" value="<?= h($from) ?>"></div>
      <div class="field"><label for="to">To</label><input type="text" id="to" name="to" placeholder="Chattogram" value="<?= h($to) ?>"></div>
      <div class="field"><label for="date">Date</label><input type="date" id="date" name="date" min="<?= date('Y-m-d') ?>" value="<?= h($date) ?>"></div>
      <button type="submit" class="btn">Search</button>
    </form>

    <div class="tabs" id="mode-tabs">
      <button class="tab active" data-mode="all">All</button>
      <button class="tab" data-mode="bus">Bus</button>
      <button class="tab" data-mode="train">Train</button>
      <button class="tab" data-mode="air">Air</button>
    </div>

    <div class="list" id="trip-list">
      <?php if (!$trips): ?><p class="notice">No trips found for this search.</p><?php endif; ?>
      <?php foreach ($trips as $t): ?>
      <article class="item card" data-mode="<?= h($t['mode']) ?>">
        <div class="item-main"><span class="badge"><?= h(ucfirst($t['mode'])) ?></span><h3><?= h($t['name']) ?></h3><p><?= h($t['from_city']) ?> &rarr; <?= h($t['to_city']) ?> &middot; <?= h(substr($t['depart_time'], 0, 5)) ?> &rarr; <?= h(substr($t['arrive_time'], 0, 5)) ?></p>
          <?php if ($t['has_date']): ?>
            <?php $seatClass = $t['available'] < 1 ? 'seats-full' : ($t['available'] <= 5 ? 'seats-low' : 'seats-ok'); ?>
            <p class="seats <?= $seatClass ?>"><?= $t['available'] < 1 ? 'Sold out' : 'Available seats: ' . (int)$t['available'] ?> <span>/ <?= (int)$t['total_seats'] ?> total</span></p>
          <?php else: ?>
            <p class="seats seats-info"><?= (int)$t['total_seats'] ?> seats &middot; choose a date to see available seats</p>
          <?php endif; ?>
        </div>
        <div class="item-side"><strong><?= taka($t['price']) ?></strong>
          <?php if ($t['has_date'] && $t['available'] < 1): ?>
          <span class="btn btn-disabled" aria-disabled="true">Sold out</span>
          <?php else: ?>
          <a class="btn" href="index.php?action=book_trip&id=<?= (int)$t['trip_id'] ?><?= $date ? '&date=' . h($date) : '' ?>">Book</a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </main>
<?php view('partials/footer'); ?>
