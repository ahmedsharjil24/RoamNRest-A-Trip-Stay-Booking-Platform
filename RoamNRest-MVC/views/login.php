<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Travel, simplified</p>
    <h1>Welcome back</h1>
    <p class="lead">One place for your transport tickets and hotel stays.</p>

    <div class="auth-grid">
      <div class="hero-card">
        <span class="tag">Bus / Train / Air</span>
        <h2>Less planning.<br>More travelling.</h2>
        <span class="tag">Bangladesh, connected.</span>
      </div>

      <section class="card">
        <h2 class="form-title">Log in to your account</h2>
        <?php if ($success): ?><div class="notice" role="status"><?= h($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>
        <div class="notice error form-msg" id="form-msg" role="alert"></div>
        <form id="login-form" method="post" action="index.php?action=login_submit" novalidate>
          <div class="field">
            <label for="identifier">Email or phone</label>
            <input type="text" id="identifier" name="identifier" autocomplete="username" value="<?= h($identifier) ?>">
            <div class="err"></div>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password">
            <div class="err"></div>
          </div>
          <button type="submit" class="btn block">Log in &rarr;</button>
        </form>
        <p class="switch">New here? <a href="index.php?action=register">Create an account</a></p>
        <p class="switch">Hotel or transport owner? <a href="index.php?action=provider_login">Provider login</a></p>
        <div style="margin-top:22px;padding-top:18px;border-top:1px solid #e5e7eb;text-align:center">
          <p style="margin:0 0 10px;color:#64748b;font-size:14px">Are you a site administrator?</p>
          <a href="index.php?action=admin_login" class="btn block" style="display:block;text-decoration:none;background:#172554;color:#fff">Admin Login &rarr;</a>
        </div>
      </section>
    </div>
  </main>
<?php view('partials/footer'); ?>
