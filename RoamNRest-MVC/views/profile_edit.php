<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Account</p>
    <h1>Edit profile</h1>
    <p class="lead">Update your details or change your password.</p>

    <section class="card" style="max-width:640px;margin-top:30px">
      <h2 class="form-title">Your details</h2>
      <?php if ($error): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($error) ?></div><?php endif; ?>
      <form method="post" action="index.php?action=profile_update">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <div class="field">
          <label for="fullName">Full name</label>
          <input type="text" id="fullName" name="fullName" autocomplete="name" value="<?= h($form['fullName']) ?>" required>
        </div>
        <div class="field">
          <label for="email">Email address</label>
          <input type="email" id="email" name="email" autocomplete="email" value="<?= h($form['email']) ?>" required>
        </div>
        <div class="field">
          <label for="phone">Phone number</label>
          <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="01XXXXXXXXX" value="<?= h($form['phone']) ?>" required>
        </div>
        <div class="row">
          <div class="field">
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
              <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
              <option<?= $form['gender'] === $g ? ' selected' : '' ?>><?= $g ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="dob">Date of birth</label>
            <input type="date" id="dob" name="dob" autocomplete="bday" value="<?= h($form['dob']) ?>" required>
          </div>
        </div>
        <div class="field">
          <label>NID number</label>
          <input type="text" value="<?= h($nid) ?>" disabled>
          <div class="hint">NID is used to verify your identity and cannot be changed here.</div>
        </div>
        <button type="submit" class="btn">Save changes</button>
        <a href="index.php?action=profile" style="margin-left:14px">Cancel</a>
      </form>
    </section>

    <section class="card" style="max-width:640px;margin-top:24px">
      <h2 class="form-title">Change password</h2>
      <?php if ($pwError): ?><div class="notice" style="background:#fdecea;border-color:#f4c7c3;color:#b42318" role="alert"><?= h($pwError) ?></div><?php endif; ?>
      <form method="post" action="index.php?action=password_update">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <div class="field">
          <label for="current_password">Current password</label>
          <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </div>
        <div class="field">
          <label for="new_password">New password</label>
          <input type="password" id="new_password" name="new_password" autocomplete="new-password" required>
          <div class="hint">At least 8 characters.</div>
        </div>
        <div class="field">
          <label for="confirm_password">Confirm new password</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn">Change password</button>
      </form>
    </section>
  </main>
<?php view('partials/footer'); ?>
