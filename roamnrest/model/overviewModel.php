<?php
// Rakib: data for the live overview. Provider sees own data only; admin sees everything.
require_once __DIR__ . '/bookingModel.php';
function overview_summary($u) {
    $pf = $u['role'] === 'provider';
    $scope = $pf ? ['provider_id' => $u['user_id']] : [];
    $t = $pf ? 'i' : ''; $v = $pf ? [$u['user_id']] : [];
    $dep = (int)db_one("SELECT COUNT(*) AS c FROM transport_schedules WHERE status = 'active' AND departure_time BETWEEN NOW() AND NOW() + INTERVAL 24 HOUR" . ($pf ? ' AND provider_id = ?' : ''), $t, $v)['c'];
    $chk = (int)db_one("SELECT COUNT(*) AS c FROM hotel_bookings hb JOIN hotels h ON h.hotel_id = hb.hotel_id WHERE hb.status = 'confirmed' AND hb.check_in BETWEEN CURDATE() AND CURDATE() + INTERVAL 1 DAY" . ($pf ? ' AND h.provider_id = ?' : ''), $t, $v)['c'];
    $cmp = (int)db_one("SELECT COUNT(*) AS c FROM support_tickets WHERE status = 'open'" . ($pf ? ' AND provider_id = ?' : ''), $t, $v)['c'];
    $recent = [];
    foreach (booking_list($scope, 5, 0) as $r) {
        $recent[] = ['code' => $r['booking_code'], 'traveller' => $r['traveller'], 'details' => $r['details'], 'amount' => (float)$r['total_amount'], 'status' => $r['status'], 'payment' => $r['pay_status']];
    }
    $refund = null;
    if (!$pf) {
        $r = db_one("SELECT COUNT(*) AS c, COALESCE(SUM(amount), 0) AS t FROM payment_records WHERE status = 'refund_due'");
        $refund = ['count' => (int)$r['c'], 'amount' => (float)$r['t']];
    }
    return ['role' => $u['role'], 'today_bookings' => booking_count($scope + ['booked_today' => 1]), 'departures_24h' => $dep, 'checkins_24h' => $chk,
            'open_complaints' => $cmp, 'refund_due' => $refund, 'recent' => $recent, 'generated_at' => date('c')];
}
