<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Stays</p>
    <h1>Book a hotel stay</h1>
    <p class="lead">Search by city.</p>

    <form class="card search-bar search-one" onsubmit="return false">
      <div class="field"><label for="city">City</label><input type="text" id="city" placeholder="Dhaka, Cox&#39;s Bazar, Sylhet..."></div>
    </form>

    <div class="grid" id="hotel-list">
      <?php foreach ($hotels as $ht): ?>
      <article class="card hotel" data-city="<?= h(mb_strtolower($ht['city'])) ?>"><h3><?= h($ht['name']) ?></h3><p><?= h($ht['area'] !== '' ? $ht['area'] . ', ' . $ht['city'] : $ht['city']) ?></p><p class="muted"><?= h($ht['amenities']) ?></p><div class="item-side"><strong><?= taka($ht['price_per_night']) ?> / night</strong><a class="btn" href="index.php?action=reserve_hotel&id=<?= (int)$ht['hotel_id'] ?>">Reserve</a></div></article>
      <?php endforeach; ?>
    </div>
    <p class="notice" id="no-hotels" style="display:<?= $hotels ? 'none' : 'block' ?>;margin-top:20px">No hotels match that city.</p>
  </main>
<?php view('partials/footer'); ?>
