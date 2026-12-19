<?php
// MODEL: booking payments (payments table).
// Demo money flow only: records that a booking was paid/refunded.
// No real money moves; there is no payment gateway in this project.

class Payment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS payments (
                payment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                booking_id INT UNSIGNED NOT NULL,
                user_id INT UNSIGNED NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                method ENUM('bKash', 'Card', 'Cash') NOT NULL,
                status ENUM('Paid', 'Refunded') NOT NULL DEFAULT 'Paid',
                transaction_ref VARCHAR(40) NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                refunded_at DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (payment_id),
                UNIQUE KEY uq_payments_booking (booking_id),
                UNIQUE KEY uq_payments_ref (transaction_ref),
                KEY idx_payments_user (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function forBooking($bookingId)
    {
        $stmt = $this->db->prepare('SELECT * FROM payments WHERE booking_id = :b');
        $stmt->execute([':b' => $bookingId]);
        return $stmt->fetch() ?: null;
    }

    // Record a demo payment. Amount always comes from the booking total,
    // never from the form, so a user cannot pay a different amount.
    public function pay($booking, $method)
    {
        if (!in_array($method, ['bKash', 'Card', 'Cash'], true)) {
            return 'Please choose a payment method.';
        }
        if ($booking['status'] !== 'Confirmed') {
            return 'Only a confirmed booking can be paid.';
        }
        if ($this->forBooking($booking['booking_id'])) {
            return 'This booking has already been paid.';
        }
        $ref = 'TXN' . date('YmdHis') . random_int(100, 999);
        $stmt = $this->db->prepare(
            'INSERT INTO payments (booking_id, user_id, amount, method, status, transaction_ref)
             VALUES (:b, :u, :a, :m, :s, :r)'
        );
        $stmt->execute([
            ':b' => $booking['booking_id'], ':u' => $booking['user_id'],
            ':a' => $booking['total'], ':m' => $method, ':s' => 'Paid', ':r' => $ref,
        ]);
        return null;
    }

    public function all()
    {
        return $this->db->query(
            'SELECT p.*, u.full_name, b.type, b.details, b.status AS booking_status
             FROM payments p
             JOIN users u ON u.user_id = p.user_id
             JOIN bookings b ON b.booking_id = p.booking_id
             ORDER BY p.payment_id DESC'
        )->fetchAll();
    }

    public function refund($paymentId)
    {
        $stmt = $this->db->prepare(
            "UPDATE payments SET status = 'Refunded', refunded_at = NOW()
             WHERE payment_id = :id AND status = 'Paid'"
        );
        $stmt->execute([':id' => $paymentId]);
        return $stmt->rowCount() > 0;
    }

    public function totals()
    {
        $row = $this->db->query(
            "SELECT COALESCE(SUM(CASE WHEN status='Paid' THEN amount ELSE 0 END),0) AS collected,
                    COALESCE(SUM(CASE WHEN status='Refunded' THEN amount ELSE 0 END),0) AS refunded,
                    COUNT(*) AS records FROM payments"
        )->fetch();
        return $row;
    }
}
