<?php view('admin/header', compact('title')); ?>
<p class="lead">Registered users: <?= count($users) ?></p>

<section class="card">
  <div class="table-scroll">
    <table class="admin-table">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Date of birth</th><th>NID</th><th>Registered</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if (!$users): ?><tr><td colspan="9">No registered users yet.</td></tr><?php endif; ?>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= h($u['user_id']) ?></td>
          <td><?= h($u['full_name']) ?></td>
          <td><?= h($u['email']) ?></td>
          <td><?= h($u['phone']) ?></td>
          <td><?= h($u['gender']) ?></td>
          <td><?= h($u['dob']) ?></td>
          <td><?= h($u['nid']) ?></td>
          <td><?= h($u['created_at']) ?></td>
          <td>
            <form method="post" action="index.php?action=admin_user_delete" onsubmit="return confirm('Delete this user and all of their bookings?')">
              <input type="hidden" name="csrf_token" value="<?= h(csrfToken('admin_csrf')) ?>">
              <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">
              <button class="reject-btn" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php view('admin/footer'); ?>
