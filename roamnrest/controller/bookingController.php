<?php
// Rakib: handles the "Cancel" form posted from dashboards/booking lists (PRG: always redirects after POST).
require_once __DIR__ . '/../model/bookingModel.php';
function handle_cancel_post($user) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'cancel') return;
    check_csrf();
    $reason = trim($_POST['reason'] ?? '');
    if (mb_strlen($reason) < 3 || mb_strlen($reason) > 500) {
        flash('Please give a reason (3 to 500 characters).', 'error');
    } else {
        [$ok, $msg] = cancel_booking($_POST['kind'] ?? '', (int)($_POST['id'] ?? 0), $user, $reason);
        flash($msg, $ok ? 'ok' : 'error');
    }
    redirect(basename($_SERVER['SCRIPT_NAME']) . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''));
}
