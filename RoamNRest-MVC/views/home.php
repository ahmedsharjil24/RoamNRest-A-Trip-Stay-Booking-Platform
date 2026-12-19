<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page home">
    <section class="home-hero">
      <p class="eyebrow">Travel, simplified</p>
      <h1>Roam freely. Rest easy.</h1>
      <p class="lead">Book bus, train and air tickets and reserve hotel stays across Bangladesh, all in one place.</p>
      <div class="home-actions">
        <a class="btn" href="index.php?action=transport">Find transport</a>
        <a class="btn btn-alt" href="index.php?action=hotels">Find hotels</a>
      </div>
      <p class="muted home-sub">New here? <a href="index.php?action=register">Create an account</a> &middot; Already a member? <a href="index.php?action=login">Log in</a></p>
    </section>

    <section class="home-cards">
      <article class="card"><h3>Transport</h3><p class="muted">Search bus, train and air trips by route and book your seats in minutes.</p><a href="index.php?action=transport">Browse trips &rarr;</a></article>
      <article class="card"><h3>Hotels</h3><p class="muted">Search by city, compare prices per night and reserve your room.</p><a href="index.php?action=hotels">Browse hotels &rarr;</a></article>
      <article class="card"><h3>For providers</h3><p class="muted">Own a hotel or transport business? Join Roam-N-Rest and reach more travellers.</p><a href="index.php?action=provider">Become a provider</a> &middot; <a href="index.php?action=provider_login">Provider login</a></article>
    </section>

    <?php if (!empty($hotels)): ?>
    <section class="home-featured">
      <h2>Popular stays</h2>
      <div class="grid">
        <?php foreach ($hotels as $ht): ?>
        <article class="card hotel"><h3><?= h($ht['name']) ?></h3><p><?= h($ht['area'] !== '' ? $ht['area'] . ', ' . $ht['city'] : $ht['city']) ?></p><p class="muted"><?= h($ht['amenities']) ?></p><div class="item-side"><strong><?= taka($ht['price_per_night']) ?> / night</strong><a class="btn" href="index.php?action=reserve_hotel&id=<?= (int)$ht['hotel_id'] ?>">Reserve</a></div></article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
  </main>
<?php view('partials/footer'); ?>
