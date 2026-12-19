<?php
// Rakib: numbers for the three dashboards. Everything is counted from real rows (no stored counters).
require_once __DIR__ . '/bookingModel.php';

function traveller_stats($uid) {
    $refund = db_one("SELECT COALESCE(SUM(p.amount), 0) AS t FROM payment_records p
        LEFT JOIN transport_bookings tb ON tb.booking_id = p.transport_booking_id LEFT JOIN hotel_bookings hb ON hb.booking_id = p.hotel_booking_id
        WHERE p.status = 'refund_due' AND COALESCE(tb.user_id, hb.user_id) = ?", 'i', [$uid]);
    return [
        'upcoming_trips' => booking_count(['user_id' => $uid, 'when' => 'upcoming', 'kind' => 'transport']),
        'hotel_stays'    => booking_count(['user_id' => $uid, 'when' => 'upcoming', 'kind' => 'hotel']),
        'total'          => booking_count(['user_id' => $uid]),
        'refund_due'     => (float)$refund['t'],
    ];
}
function provider_stats($pid) {
    $earn = db_one("SELECT COALESCE(SUM(p.amount), 0) AS t FROM payment_records p
        LEFT JOIN transport_bookings tb ON tb.booking_id = p.transport_booking_id LEFT JOIN transport_schedules s ON s.schedule_id = tb.schedule_id
        LEFT JOIN hotel_bookings hb ON hb.booking_id = p.hotel_booking_id LEFT JOIN hotels h ON h.hotel_id = hb.hotel_id
        WHERE p.status = 'paid' AND COALESCE(s.provider_id, h.provider_id) = ?", 'i', [$pid]);
    return [
        'schedules'  => (int)db_one("SELECT COUNT(*) AS c FROM transport_schedules WHERE provider_id = ? AND status = 'active' AND departure_time > NOW()", 'i', [$pid])['c'],
        'hotels'     => (int)db_one("SELECT COUNT(*) AS c FROM hotels WHERE provider_id = ? AND status = 'active'", 'i', [$pid])['c'],
        'upcoming'   => booking_count(['provider_id' => $pid, 'when' => 'upcoming']),
        'earnings'   => (float)$earn['t'],
        'complaints' => (int)db_one("SELECT COUNT(*) AS c FROM support_tickets WHERE provider_id = ? AND status = 'open'", 'i', [$pid])['c'],
    ];
}
function admin_stats() {
    $pay = db_one("SELECT COALESCE(SUM(CASE WHEN status='refund_due' THEN 1 END),0) AS rc, COALESCE(SUM(CASE WHEN status='refund_due' THEN amount END),0) AS rt,
                          COALESCE(SUM(CASE WHEN status='paid' THEN amount END),0) AS paid FROM payment_records");
    return [
        'users'      => (int)db_one('SELECT COUNT(*) AS c FROM users')['c'],
        'providers'  => (int)db_one("SELECT COUNT(*) AS c FROM users WHERE role = 'provider' AND status = 'active'")['c'],
        'pending'    => (int)db_one("SELECT COUNT(*) AS c FROM users WHERE role = 'provider' AND status = 'pending'")['c'],
        'today'      => booking_count(['booked_today' => 1]),
        'refund_cnt' => (int)$pay['rc'], 'refund_amt' => (float)$pay['rt'], 'paid_total' => (float)$pay['paid'],
        'complaints' => (int)db_one("SELECT COUNT(*) AS c FROM support_tickets WHERE status = 'open'")['c'],
    ];
}
function recent_activity($limit = 8) {
    return db_rows('SELECT a.action, a.details, a.created_at, u.name FROM audit_logs a JOIN users u ON u.user_id = a.actor_id ORDER BY a.log_id DESC LIMIT ?', 'i', [(int)$limit]);
}
