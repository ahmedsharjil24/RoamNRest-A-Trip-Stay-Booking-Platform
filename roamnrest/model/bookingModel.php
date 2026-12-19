<?php
// Rakib: booking list (transport + hotel together) and cancel.
require_once __DIR__ . '/dbModel.php';
require_once __DIR__ . '/logModel.php';

function booking_union_sql() {
    return "SELECT 'transport' AS kind, b.booking_id, b.booking_code, b.user_id, u.name AS traveller, s.provider_id,
              CONCAT(c1.name, ' → ', c2.name, ' (', s.operator_name, ')') AS details,
              s.departure_time AS start_at, b.total_amount, b.status, b.cancellation_reason, b.booked_at,
              COALESCE(p.status, 'unpaid') AS pay_status
            FROM transport_bookings b
            JOIN transport_schedules s ON s.schedule_id = b.schedule_id
            JOIN cities c1 ON c1.city_id = s.source_city_id
            JOIN cities c2 ON c2.city_id = s.destination_city_id
            JOIN users u ON u.user_id = b.user_id
            LEFT JOIN payment_records p ON p.transport_booking_id = b.booking_id
            UNION ALL
            SELECT 'hotel', hb.booking_id, hb.booking_code, hb.user_id, u.name, h.provider_id,
              CONCAT(h.hotel_name, ' – ', rt.room_name, ' (', hb.check_in, ' to ', hb.check_out, ')'),
              TIMESTAMP(hb.check_in, '00:00:00'), hb.total_amount, hb.status, hb.cancellation_reason, hb.booked_at,
              COALESCE(p.status, 'unpaid')
            FROM hotel_bookings hb
            JOIN hotels h ON h.hotel_id = hb.hotel_id
            JOIN room_types rt ON rt.room_type_id = hb.room_type_id
            JOIN users u ON u.user_id = hb.user_id
            LEFT JOIN payment_records p ON p.hotel_booking_id = hb.booking_id";
}

// Filters: user_id, provider_id, when (upcoming|past|cancelled), kind, pay, q, booked_today. Only allowed values reach the SQL.
function booking_where($f) {
    $w = ['1=1']; $t = ''; $v = [];
    if (!empty($f['user_id']))     { $w[] = 'user_id = ?';     $t .= 'i'; $v[] = (int)$f['user_id']; }
    if (!empty($f['provider_id'])) { $w[] = 'provider_id = ?'; $t .= 'i'; $v[] = (int)$f['provider_id']; }
    $when = $f['when'] ?? '';
    if ($when === 'upcoming')       $w[] = "status = 'confirmed' AND start_at > NOW()";
    elseif ($when === 'past')       $w[] = "status = 'confirmed' AND start_at <= NOW()";
    elseif ($when === 'cancelled')  $w[] = "status = 'cancelled'";
    if (in_array($f['kind'] ?? '', ['transport', 'hotel'], true)) { $w[] = 'kind = ?'; $t .= 's'; $v[] = $f['kind']; }
    if (in_array($f['pay'] ?? '', ['unpaid', 'paid', 'refund_due', 'refunded'], true)) { $w[] = 'pay_status = ?'; $t .= 's'; $v[] = $f['pay']; }
    if (!empty($f['q'])) { $w[] = 'booking_code LIKE ?'; $t .= 's'; $v[] = '%' . addcslashes(trim($f['q']), '%_\\') . '%'; }
    if (!empty($f['booked_today'])) $w[] = 'DATE(booked_at) = CURDATE()';
    return [implode(' AND ', $w), $t, $v];
}
function booking_list($f, $limit = 10, $offset = 0) {
    [$w, $t, $v] = booking_where($f);
    return db_rows('SELECT * FROM (' . booking_union_sql() . ") x WHERE $w ORDER BY start_at DESC, booking_id DESC LIMIT ? OFFSET ?",
                   $t . 'ii', array_merge($v, [(int)$limit, (int)$offset]));
}
function booking_count($f) {
    [$w, $t, $v] = booking_where($f);
    return (int)db_one('SELECT COUNT(*) AS c FROM (' . booking_union_sql() . ") x WHERE $w", $t, $v)['c'];
}
function booking_can_cancel($row) {
    return $row['status'] === 'confirmed' && strtotime($row['start_at']) > time();
}

// Cancel one booking. Returns [ok(bool), message]. Traveller: own booking only; admin: any. One transaction + row lock.
function cancel_booking($kind, $id, $actor, $reason = '') {
    global $conn;
    $kind = ($kind === 'hotel') ? 'hotel' : 'transport';
    try {
        mysqli_begin_transaction($conn);
        if ($kind === 'transport') {
            $b = db_one('SELECT b.*, s.departure_time AS start_at, s.provider_id FROM transport_bookings b JOIN transport_schedules s ON s.schedule_id = b.schedule_id WHERE b.booking_id = ? FOR UPDATE', 'i', [$id]);
            $table = 'transport_bookings'; $fk = 'transport_booking_id';
        } else {
            $b = db_one("SELECT b.*, TIMESTAMP(b.check_in, '00:00:00') AS start_at, h.provider_id FROM hotel_bookings b JOIN hotels h ON h.hotel_id = b.hotel_id WHERE b.booking_id = ? FOR UPDATE", 'i', [$id]);
            $table = 'hotel_bookings'; $fk = 'hotel_booking_id';
        }
        $role = $actor['role'];
        // Same message for "missing" and "not yours": never reveal that someone else's booking exists.
        if (!$b || !in_array($role, ['traveller', 'admin'], true) || ($role === 'traveller' && (int)$b['user_id'] !== (int)$actor['user_id'])) {
            throw new RuntimeException('Booking not found.');
        }
        if ($b['status'] !== 'confirmed') throw new RuntimeException('This booking is already cancelled.');
        if (strtotime($b['start_at']) <= time()) throw new RuntimeException('It is too late to cancel: the journey or stay has already started.');

        $why = ($role === 'admin' ? 'Cancelled by admin' : 'Cancelled by traveller') . ($reason !== '' ? ': ' . $reason : '');
        db_exec("UPDATE $table SET status = 'cancelled', cancelled_at = NOW(), cancelled_by = ?, cancellation_reason = ? WHERE booking_id = ?", 'isi', [$actor['user_id'], mb_substr($why, 0, 500), $id]);
        // Seats / rooms come back automatically: availability is calculated from confirmed bookings only (no counters).
        $refund = db_exec("UPDATE payment_records SET status = 'refund_due' WHERE $fk = ? AND status = 'paid'", 'i', [$id]);

        $msg = "Booking {$b['booking_code']} was cancelled." . ($refund ? ' Your payment is now marked as refund due.' : '');
        notify($b['user_id'], 'booking', 'Booking cancelled', $msg, 'traveller_dashboard.php');
        notify($b['provider_id'], 'booking', 'Booking cancelled', "Booking {$b['booking_code']} was cancelled by the " . ($role === 'admin' ? 'admin' : 'traveller') . '.', 'provider_dashboard.php');
        if ($role === 'admin') audit_log($actor['user_id'], 'booking.cancel', $kind . '_booking', $id, $b['booking_code']);
        mysqli_commit($conn);
        return [true, $msg];
    } catch (RuntimeException $ex) {
        mysqli_rollback($conn);
        return [false, $ex->getMessage()];
    } catch (Throwable $ex) {
        mysqli_rollback($conn);
        return [false, 'Something went wrong. Please try again.'];
    }
}
