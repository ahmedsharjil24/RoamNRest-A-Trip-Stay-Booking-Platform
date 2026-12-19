<?php view('partials/header', compact('title', 'page')); ?>
  <main class="page">
    <p class="eyebrow">Account</p>
    <h1>Your profile</h1>
    <p class="lead">Your details from registration.</p>

    <?php if (!empty($success)): ?><div class="notice" role="status"><?= h($success) ?></div><?php endif; ?>

    <section class="card profile-card" id="profile-card">
      <?php if ($currentUser): ?>
      <dl class="details">
        <div><dt>Full name</dt><dd id="p-name"><?= h($currentUser['full_name']) ?></dd></div>
        <div><dt>Email</dt><dd id="p-email"><?= h($currentUser['email']) ?></dd></div>
        <div><dt>Phone</dt><dd id="p-phone"><?= h($currentUser['phone']) ?></dd></div>
        <div><dt>Gender</dt><dd id="p-gender"><?= h($currentUser['gender']) ?></dd></div>
        <div><dt>Date of birth</dt><dd id="p-dob"><?= h($currentUser['dob']) ?></dd></div>
        <div><dt>NID</dt><dd id="p-nid"><?= h($currentUser['nid']) ?></dd></div>
      </dl>
      <p style="margin-top:20px"><a class="btn" href="index.php?action=profile_edit" style="display:inline-flex;align-items:center;height:46px;font-size:16px">Edit profile</a>
        &nbsp; <a href="index.php?action=logout">Log out</a></p>
      <?php else: ?>
      <p class="notice error" id="profile-msg">You are not logged in. <a href="index.php?action=login">Log in</a> to see your profile.</p>
      <?php endif; ?>
    </section>
  </main>
<?php view('partials/footer'); ?>
