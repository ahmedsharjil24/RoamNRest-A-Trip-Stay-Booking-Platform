<?php
// Rakib: support/complaint rules. Visible to: the ticket's traveller, the linked provider, any admin.
require_once __DIR__ . '/dbModel.php';
require_once __DIR__ . '/logModel.php';

function ticket_visible($t, $user) {
    return $user['role'] === 'admin'
        || ($user['role'] === 'traveller' && (int)$t['user_id'] === (int)$user['user_id'])
        || ($user['role'] === 'provider' && $t['provider_id'] !== null && (int)$t['provider_id'] === (int)$user['user_id']);
}
// Returns the ticket, or null if missing OR not allowed (same answer for both).
function ticket_get($id, $user) {
    $t = db_one('SELECT t.*, u.name AS traveller FROM support_tickets t JOIN users u ON u.user_id = t.user_id WHERE t.ticket_id = ?', 'i', [$id]);
    return ($t && ticket_visible($t, $user)) ? $t : null;
}
function ticket_list($user) {
    $base = 'SELECT t.*, u.name AS traveller FROM support_tickets t JOIN users u ON u.user_id = t.user_id';
    if ($user['role'] === 'admin')    return db_rows("$base ORDER BY t.status = 'open' DESC, t.updated_at DESC");
    if ($user['role'] === 'provider') return db_rows("$base WHERE t.provider_id = ? ORDER BY t.status = 'open' DESC, t.updated_at DESC", 'i', [$user['user_id']]);
    return db_rows("$base WHERE t.user_id = ? ORDER BY t.status = 'open' DESC, t.updated_at DESC", 'i', [$user['user_id']]);
}
function ticket_replies($id) {
    return db_rows('SELECT r.*, u.name, u.role FROM support_replies r JOIN users u ON u.user_id = r.user_id WHERE r.ticket_id = ? ORDER BY r.reply_id', 'i', [$id]);
}
function ticket_reply($id, $user, $message) {
    $message = trim($message); $len = mb_strlen($message);
    if ($len < 5 || $len > 2000) return [false, 'Message must be 5 to 2000 characters.'];
    $t = ticket_get($id, $user);
    if (!$t) return [false, 'Ticket not found.'];
    db_exec('INSERT INTO support_replies (ticket_id, user_id, message) VALUES (?,?,?)', 'iis', [$id, $user['user_id'], $message]);
    if ($user['role'] === 'traveller' && $t['status'] === 'resolved') {   // follow-up from the traveller re-opens the ticket
        db_exec("UPDATE support_tickets SET status = 'open' WHERE ticket_id = ?", 'i', [$id]);
    } else {
        db_exec('UPDATE support_tickets SET updated_at = NOW() WHERE ticket_id = ?', 'i', [$id]);
    }
    $who = [];
    if ($user['role'] === 'traveller') {
        if ($t['provider_id']) $who[] = (int)$t['provider_id'];
        foreach (db_rows("SELECT user_id FROM users WHERE role = 'admin' AND status = 'active'") as $a) $who[] = (int)$a['user_id'];
    } else $who[] = (int)$t['user_id'];
    foreach (array_unique($who) as $w) if ($w !== (int)$user['user_id']) notify($w, 'support', 'New reply on a ticket', 'Ticket #' . $id . ': ' . $t['subject'], 'support_ticket.php?id=' . $id);
    return [true, 'Reply sent.'];
}
function ticket_resolve($id, $user) {
    if (!in_array($user['role'], ['provider', 'admin'], true)) return [false, 'Ticket not found.'];
    $t = ticket_get($id, $user);
    if (!$t) return [false, 'Ticket not found.'];
    if ($t['status'] !== 'open') return [false, 'This ticket is already resolved.'];
    db_exec("UPDATE support_tickets SET status = 'resolved' WHERE ticket_id = ? AND status = 'open'", 'i', [$id]);
    notify($t['user_id'], 'support', 'Ticket resolved', 'Ticket #' . $id . ' was marked as resolved.', 'support_ticket.php?id=' . $id);
    if ($user['role'] === 'admin') audit_log($user['user_id'], 'ticket.resolve', 'ticket', $id);
    return [true, 'Ticket marked as resolved.'];
}
