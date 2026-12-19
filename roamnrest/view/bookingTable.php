<?php
// Rakib: shared booking table. Every value goes through e().
function render_booking_table($rows, $showTraveller = false, $canCancel = true) {
    if (!$rows) { echo '<p class="muted">No bookings found.</p>'; return; }
    echo '<div class="table-wrap"><table><thead><tr><th>Code</th>' . ($showTraveller ? '<th>Traveller</th>' : '') .
         '<th>Type</th><th>Details</th><th>Date</th><th>Amount</th><th>Payment</th><th>Status</th>' . ($canCancel ? '<th></th>' : '') . '</tr></thead><tbody>';
    foreach ($rows as $r) {
        echo '<tr><td>' . e($r['booking_code']) . '</td>';
        if ($showTraveller) echo '<td>' . e($r['traveller']) . '</td>';
        echo '<td>' . e(ucfirst($r['kind'])) . '</td><td>' . e($r['details']) . '</td><td>' . e(substr($r['start_at'], 0, $r['kind'] === 'hotel' ? 10 : 16)) . '</td>';
        echo '<td>' . e(money($r['total_amount'])) . '</td><td>' . pay_badge($r['pay_status']) . '</td><td>';
        if ($r['status'] === 'cancelled') echo badge('Cancelled', 'bad') . '<span class="reason">' . e($r['cancellation_reason']) . '</span>';
        elseif (strtotime($r['start_at']) <= time()) echo badge('Completed', 'gray');
        else echo badge('Confirmed', 'ok');
        echo '</td>';
        if ($canCancel) {
            echo '<td>';
            if (booking_can_cancel($r)) {
                echo '<form method="post" class="inline-form" onsubmit="return confirm(\'Cancel this booking?\')">' . csrf_field() .
                     '<input type="hidden" name="action" value="cancel"><input type="hidden" name="kind" value="' . e($r['kind']) . '">' .
                     '<input type="hidden" name="id" value="' . (int)$r['booking_id'] . '">' .
                     '<input name="reason" required minlength="3" maxlength="500" placeholder="Reason" aria-label="Cancellation reason">' .
                     '<button class="btn-sm danger" type="submit">Cancel</button></form>';
            }
            echo '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
