<?php
// Rakib: manual payment / refund ledger. No real money moves; admin records what happened outside the system.
require_once __DIR__ . '/dbModel.php';
require_once __DIR__ . '/logModel.php';

function payment_from_sql() {
    return "FROM payment_records p
            LEFT JOIN transport_bookings tb ON tb.booking_id = p.transport_booking_id
            LEFT JOIN hotel_bookings hb ON hb.booking_id = p.hotel_booking_id
            JOIN users u ON u.user_id = COALESCE(tb.user_id, hb.user_id)
            LEFT JOIN users rec ON rec.user_id = COALESCE(p.refunded_by, p.paid_by)";
}
function payment_where($status, $q) {
    $w = ['1=1']; $t = ''; $v = [];
    if (in_array($status, ['unpaid', 'paid', 'refund_due', 'refunded'], true)) { $w[] = 'p.status = ?'; $t .= 's'; $v[] = $status; }
    if ($q !== '') { $w[] = 'COALESCE(tb.booking_code, hb.booking_code) LIKE ?'; $t .= 's'; $v[] = '%' . addcslashes($q, '%_\\') . '%'; }
    return [implode(' AND ', $w), $t, $v];
}
function payment_list($status, $q, $limit, $offset) {
    [$w, $t, $v] = payment_where($status, $q);
    return db_rows("SELECT p.*, COALESCE(tb.booking_code, hb.booking_code) AS booking_code, COALESCE(tb.status, hb.status) AS booking_status,
                    u.name AS traveller, rec.name AS recorded_by " . payment_from_sql() . " WHERE $w ORDER BY p.payment_id DESC LIMIT ? OFFSET ?",
                   $t . 'ii', array_merge($v, [(int)$limit, (int)$offset]));
}
function payment_count($status, $q) {
    [$w, $t, $v] = payment_where($status, $q);
    return (int)db_one('SELECT COUNT(*) AS c ' . payment_from_sql() . " WHERE $w", $t, $v)['c'];
}
// ['unpaid' => ['count'=>..,'total'=>..], ...] for the four summary cards.
function payment_summary() {
    $out = [];
    foreach (['unpaid', 'paid', 'refund_due', 'refunded'] as $s) $out[$s] = ['count' => 0, 'total' => 0];
    foreach (db_rows('SELECT status, COUNT(*) AS c, COALESCE(SUM(amount), 0) AS t FROM payment_records GROUP BY status') as $r) {
        $out[$r['status']] = ['count' => (int)$r['c'], 'total' => (float)$r['t']];
    }
    return $out;
}

// Locks the payment row and its booking; returns [payment+booking info] or throws.
function payment_lock($id) {
    $p = db_one("SELECT p.*, COALESCE(tb.user_id, hb.user_id) AS traveller_id, COALESCE(tb.status, hb.status) AS booking_status,
                        COALESCE(tb.booking_code, hb.booking_code) AS booking_code
                 FROM payment_records p LEFT JOIN transport_bookings tb ON tb.booking_id = p.transport_booking_id
                 LEFT JOIN hotel_bookings hb ON hb.booking_id = p.hotel_booking_id WHERE p.payment_id = ? FOR UPDATE", 'i', [$id]);
    if (!$p) throw new RuntimeException('Payment record not found.');
    return $p;
}
function payment_check_input($reference, $note) {
    $reference = trim($reference); $note = trim($note);
    if ($reference === '' || mb_strlen($reference) > 100) throw new RuntimeException('Reference is required (up to 100 characters).');
    if (mb_strlen($note) > 500) throw new RuntimeException('Note is too long (500 characters max).');
    return [$reference, $note];
}

// unpaid -> paid (only on a confirmed booking). A second attempt is rejected because the row is locked and re-checked.
function record_payment($paymentId, $method, $reference, $note, $admin) {
    global $conn;
    try {
        mysqli_begin_transaction($conn);
        [$reference, $note] = payment_check_input($reference, $note);
        if (!in_array($method, ['cash', 'bkash', 'bank', 'card', 'other'], true)) throw new RuntimeException('Please choose a valid payment method.');
        $p = payment_lock((int)$paymentId);
        if ($p['status'] !== 'unpaid') throw new RuntimeException('Only an unpaid record can be marked as paid.');
        if ($p['booking_status'] !== 'confirmed') throw new RuntimeException('Payment can only be recorded for a confirmed booking.');
        db_exec("UPDATE payment_records SET status = 'paid', method = ?, reference = ?, note = ?, paid_by = ?, paid_at = NOW() WHERE payment_id = ?", 'sssii', [$method, $reference, $note, $admin['user_id'], $p['payment_id']]);
        notify($p['traveller_id'], 'payment', 'Payment recorded', "Payment of " . money($p['amount']) . " for {$p['booking_code']} was recorded.", 'traveller_dashboard.php');
        audit_log($admin['user_id'], 'payment.record', 'payment', $p['payment_id'], "$method $reference");
        mysqli_commit($conn);
        return [true, "Payment recorded for {$p['booking_code']}."];
    } catch (RuntimeException $ex) { mysqli_rollback($conn); return [false, $ex->getMessage()];
    } catch (Throwable $ex) { mysqli_rollback($conn); return [false, 'Something went wrong. Please try again.']; }
}

// refund_due -> refunded (full amount only). A refunded record is final.
function record_refund($paymentId, $reference, $note, $admin) {
    global $conn;
    try {
        mysqli_begin_transaction($conn);
        [$reference, $note] = payment_check_input($reference, $note);
        $p = payment_lock((int)$paymentId);
        if ($p['status'] !== 'refund_due') throw new RuntimeException('Only a "refund due" record can be refunded (a refunded record cannot be refunded again).');
        db_exec("UPDATE payment_records SET status = 'refunded', reference = ?, note = ?, refunded_by = ?, refunded_at = NOW() WHERE payment_id = ?", 'ssii', [$reference, $note, $admin['user_id'], $p['payment_id']]);
        notify($p['traveller_id'], 'payment', 'Refund recorded', "Refund of " . money($p['amount']) . " for {$p['booking_code']} was recorded.", 'traveller_dashboard.php');
        audit_log($admin['user_id'], 'payment.refund', 'payment', $p['payment_id'], $reference);
        mysqli_commit($conn);
        return [true, "Refund recorded for {$p['booking_code']}."];
    } catch (RuntimeException $ex) { mysqli_rollback($conn); return [false, $ex->getMessage()];
    } catch (Throwable $ex) { mysqli_rollback($conn); return [false, 'Something went wrong. Please try again.']; }
}
