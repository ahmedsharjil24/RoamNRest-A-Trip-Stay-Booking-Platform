<?php view('partials/header', compact('title', 'page')); ?>
  <main class="pager">
    <p class="eyebrow">Travel, simplified</p>
    <h1 class ="cya">Create  account</h1>
    <p class="lead">Join and plan your next journey.</p>

    <div class="auth-grid">
      <div class="hero-card">
        <span class="tag">Bus / Train / Air</span>
        <h2>Less planning.<br>More travelling.</h2>
        <span class="tag">Bangladesh, connected.</span>
      </div>

      <section class="card">
        <h2 class="form-title">Create your account</h2>
        <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>
        <div class="notice error form-msg" id="form-msg" role="alert"></div>
        <form id="register-form" method="post" action="index.php?action=register_submit" novalidate>
          <div class="field">
            <label for="fullName">Full name</label>
            <input type="text" id="fullName" name="fullName" autocomplete="name" value="<?= h($old['fullName']) ?>">
            <div class="err"></div>
          </div>
          <div class="field">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" autocomplete="email" value="<?= h($old['email']) ?>">
            <div class="err"></div>
          </div>
          <div class="field">
            <label for="phone">Phone number</label>
            <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="01XXXXXXXXX" value="<?= h($old['phone']) ?>">
            <div class="err"></div>
          </div>
          <div class="row">
            <div class="field">
              <label for="gender">Gender</label>
              <select id="gender" name="gender">
                <option value="">Select</option>
                <option<?= $old['gender'] === 'Male' ? ' selected' : '' ?>>Male</option>
                <option<?= $old['gender'] === 'Female' ? ' selected' : '' ?>>Female</option>
                <option<?= $old['gender'] === 'Other' ? ' selected' : '' ?>>Other</option>
              </select>
              <div class="err"></div>
            </div>
            <div class="field">
              <label for="dob">Date of birth</label>
              <input type="date" id="dob" name="dob" autocomplete="bday" value="<?= h($old['dob']) ?>">
              <div class="err"></div>
            </div>
          </div>
          <div class="field">
            <label for="nid">NID number</label>
            <input type="text" id="nid" name="nid" inputmode="numeric" maxlength="17" value="<?= h($old['nid']) ?>">
            <div class="hint">10, 13 or 17 digits.</div>
            <div class="err"></div>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password">
            <div class="err"></div>
          </div>
          <div class="field">
            <label for="confirm">Confirm password</label>
            <input type="password" id="confirm" name="confirm" autocomplete="new-password">
            <div class="err"></div>
          </div>
          <button type="submit" class="btn block">Create account &rarr;</button>
        </form>
        <p class="switch">Already registered? <a href="index.php?action=login">Log in</a></p>
      </section>
    </div>
  </main>
<?php view('partials/footer'); ?>
