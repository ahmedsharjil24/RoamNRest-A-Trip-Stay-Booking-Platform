<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Service providers</p>
    <h1>Provider login</h1>
    <p class="lead">Log in to manage your hotel or transport business.</p>

    <div class="auth-grid">
      <div class="hero-card">
        <span class="tag">Hotel / Transport</span>
        <h2>Grow your<br>business with us.</h2>
        <span class="tag">Bangladesh, connected.</span>
      </div>

      <section class="card">
        <h2 class="form-title">Log in to your provider account</h2>
        <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>
        <div class="notice error form-msg" id="form-msg" role="alert"></div>
        <form id="login-form" method="post" action="index.php?action=provider_login_submit" novalidate>
          <div class="field">
            <label for="identifier">Business email</label>
            <input type="text" id="identifier" name="identifier" autocomplete="username" value="<?= h($email) ?>">
            <div class="err"></div>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password">
            <div class="err"></div>
          </div>
          <button type="submit" class="btn block">Log in &rarr;</button>
        </form>
        <p class="switch">No provider account? <a href="index.php?action=provider">Apply to become a provider</a></p>
        <p class="switch">Looking to book a trip? <a href="index.php?action=login">Customer login</a></p>
      </section>
    </div>
  </main>
<?php view('partials/footer'); ?>
