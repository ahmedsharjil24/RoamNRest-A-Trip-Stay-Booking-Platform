<?php view('partials/header', compact('title', 'page')); ?>
<main class="page">
  <h1>Become a service provider</h1>
  <p class="lead">Register your transport or hotel business.</p>

  <section class="card provider-card" style="margin-top:40px">
    <?php if ($success): ?><div class="notice" role="status"><?= h($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="notice error" role="alert"><?= h($error) ?></div><?php endif; ?>
    <div class="notice error form-msg" id="form-msg" role="alert"></div>
    <form id="provider-form" method="post" action="index.php?action=provider_submit" novalidate>
      <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
      <div class="field">
        <label for="businessName">Business / contact name</label>
        <input type="text" id="businessName" name="businessName" value="<?= h($old['businessName']) ?>" required>
        <div class="err"></div>
      </div>
      <div class="field">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" autocomplete="email" value="<?= h($old['email']) ?>" required>
        <div class="err"></div>
      </div>
      <div class="field">
        <label for="phone">Phone number</label>
        <input type="tel" id="phone" name="phone" autocomplete="tel" value="<?= h($old['phone']) ?>" required>
        <div class="err"></div>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required>
        <div class="err"></div>
      </div>
      <div class="field">
        <label for="serviceType">Service type</label>
        <select id="serviceType" name="serviceType">
          <option value="Transport" <?= $old['serviceType'] === 'Transport' ? 'selected' : '' ?>>Transport</option>
          <option value="Hotel" <?= $old['serviceType'] === 'Hotel' ? 'selected' : '' ?>>Hotel</option>
        </select>
      </div>
      <div class="notice">After submission, your application will appear in the Admin Panel. Your service will be listed after admin approval.</div>
      <button type="submit" class="btn">Submit provider application</button>
    </form>
  </section>
</main>
<?php view('partials/footer'); ?>
