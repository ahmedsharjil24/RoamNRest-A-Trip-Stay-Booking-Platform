<?php
// Rakib's support rules + a minimal page to prove them. Raiyan's support.php (new ticket form, FAQ) builds on supportModel.php.
require_once __DIR__ . '/controller/common.php';
require_once __DIR__ . '/model/supportModel.php';
$user = require_role(['traveller', 'provider', 'admin']);
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $tid = (int)($_POST['ticket_id'] ?? 0);
    [$ok, $msg] = (($_POST['action'] ?? '') === 'resolve') ? ticket_resolve($tid, $user) : ticket_reply($tid, $user, $_POST['message'] ?? '');
    flash($msg, $ok ? 'ok' : 'error');
    redirect('support_ticket.php?id=' . $tid);
}
$ticket = $id ? ticket_get($id, $user) : null;
$pageTitle = 'Support tickets';
require __DIR__ . '/view/header.php';
if ($id && !$ticket): ?><div class="notice error">Ticket not found.</div><p><a href="support_ticket.php">Back to my tickets</a></p>
<?php elseif ($ticket): $replies = ticket_replies($id); ?>
<p class="eyebrow">Ticket #<?= (int)$ticket['ticket_id'] ?> · <?= e($ticket['category']) ?></p><h1><?= e($ticket['subject']) ?></h1>
<section class="card page-sm" style="min-height:0">
  <p><?= $ticket['status'] === 'open' ? badge('Open', 'warn') : badge('Resolved', 'ok') ?> <span class="muted">from <?= e($ticket['traveller']) ?></span></p>
  <p style="margin:14px 0"><?= nl2br(e($ticket['message'])) ?></p>
  <?php foreach ($replies as $r): ?><div class="reply"><strong><?= e($r['name']) ?></strong> <span class="muted">(<?= e($r['role']) ?>, <?= e($r['created_at']) ?>)</span><br><?= nl2br(e($r['message'])) ?></div><?php endforeach; ?>
  <form method="post" style="margin-top:18px"><?= csrf_field() ?><input type="hidden" name="ticket_id" value="<?= (int)$id ?>">
    <div class="field"><label for="message">Your reply</label><input id="message" name="message" required minlength="5" maxlength="2000"></div>
    <button class="btn" name="action" value="reply" type="submit">Send reply</button>
    <?php if ($user['role'] !== 'traveller' && $ticket['status'] === 'open'): ?> <button class="btn" name="action" value="resolve" type="submit">Mark resolved</button><?php endif; ?>
  </form>
</section>
<?php else: $list = ticket_list($user); ?>
<p class="eyebrow">Support</p><h1>Tickets</h1>
<section class="card table-card" style="min-height:0"><?php if (!$list): ?><p class="muted">No tickets.</p><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>#</th><th>Subject</th><th>From</th><th>Type</th><th>Status</th></tr></thead><tbody>
<?php foreach ($list as $t): ?><tr><td><?= (int)$t['ticket_id'] ?></td><td><a href="?id=<?= (int)$t['ticket_id'] ?>"><?= e($t['subject']) ?></a></td><td><?= e($t['traveller']) ?></td><td><?= e($t['category']) ?></td><td><?= $t['status'] === 'open' ? badge('Open', 'warn') : badge('Resolved', 'ok') ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php endif; require __DIR__ . '/view/footer.php';
