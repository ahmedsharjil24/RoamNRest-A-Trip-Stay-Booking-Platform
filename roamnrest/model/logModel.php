<?php
// Notification + audit log helpers (used by booking/payment/support models).
require_once __DIR__ . '/dbModel.php';
function notify($userId, $type, $title, $message, $link = null) {
    if (!$userId) return;
    db_exec('INSERT INTO notifications (user_id, type, title, message, link) VALUES (?,?,?,?,?)', 'issss', [$userId, $type, $title, $message, $link]);
}
function audit_log($actorId, $action, $targetType, $targetId, $details = null) {
    db_exec('INSERT INTO audit_logs (actor_id, action, target_type, target_id, details) VALUES (?,?,?,?,?)', 'issis', [$actorId, $action, $targetType, $targetId, $details]);
}
