<?php
// STUB (Sharjil's file): demo login picker, NO password check. The real login.php replaces this.
require_once __DIR__ . '/controller/common.php';
$accounts = ['admin' => 'admin@roamnrest.test', 'provider' => 'provider@roamnrest.test', 'traveller' => 'traveller@roamnrest.test', 'traveller2' => 'traveller2@roamnrest.test', 'pending' => 'pending@roamnrest.test'];
$home = ['traveller' => 'traveller_dashboard.php', 'provider' => 'provider_dashboard.php', 'admin' => 'admin_dashboard.php'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = db_one('SELECT * FROM users WHERE email = ?', 's', [$accounts[$_POST['as'] ?? ''] ?? '']);
    if ($u && $u['status'] === 'active') {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['user_id']; $_SESSION['role'] = $u['role'];
        redirect($home[$u['role']]);
    }
    flash('That account is not active (pending approval or blocked).', 'error');
    redirect('login.php');
}
$pageTitle = 'Demo login';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow" style="text-align:center">Demo only</p><h1>Pick a demo account</h1>
<p class="lead">Temporary login picker so the dashboards can be tested. The real login replaces this page.</p>
<section class="card page-sm" style="min-height:0"><form method="post"><?= csrf_field() ?>
  <div class="inline-form" style="flex-direction:column;align-items:stretch;gap:12px">
  <?php foreach ($accounts as $key => $email): ?>
    <button class="btn" name="as" value="<?= e($key) ?>" type="submit">Login as <?= e($key) ?> (<?= e($email) ?>)</button>
  <?php endforeach; ?></div>
</form></section>
<?php require __DIR__ . '/view/footer.php';
