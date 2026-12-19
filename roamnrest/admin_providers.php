<?php
// STUB (Sharjil's file): minimal approve/reject so the demo flow works.
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/model/logModel.php';
$user = require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0); $approve = ($_POST['action'] ?? '') === 'approve';
    $n = db_exec("UPDATE users SET status = ? WHERE user_id = ? AND role = 'provider' AND status = 'pending'", 'si', [$approve ? 'active' : 'blocked', $id]);
    if ($n) {
        if ($approve) db_exec('UPDATE provider_profiles SET approved_by = ?, approved_at = NOW() WHERE provider_id = ?', 'ii', [$user['user_id'], $id]);
        notify($id, 'account', $approve ? 'Account approved' : 'Account rejected', $approve ? 'You can now log in.' : 'Your provider request was rejected.');
        audit_log($user['user_id'], $approve ? 'provider.approve' : 'provider.reject', 'user', $id);
        flash($approve ? 'Provider approved.' : 'Provider rejected.');
    } else flash('Nothing to change.', 'error');
    redirect('admin_providers.php');
}
$rows = db_rows("SELECT u.user_id, u.name, u.email, u.created_at, p.business_name, p.service_type FROM users u JOIN provider_profiles p ON p.provider_id = u.user_id WHERE u.status = 'pending' ORDER BY u.created_at");
$pageTitle = 'Pending providers';
require __DIR__ . '/view/header.php';
?>
<p class="eyebrow">Admin</p><h1>Pending providers</h1>
<section class="card table-card" style="min-height:0"><?php if (!$rows): ?><p class="muted">No pending providers.</p><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Business</th><th>Type</th><th>Email</th><th>Applied</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['business_name']) ?></td><td><?= e($r['service_type']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['created_at']) ?></td>
<td><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['user_id'] ?>">
<button class="btn-sm" name="action" value="approve">Approve</button><button class="btn-sm ghost" name="action" value="reject">Reject</button></form></td></tr>
<?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php require __DIR__ . '/view/footer.php';
