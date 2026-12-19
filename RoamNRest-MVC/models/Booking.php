<?php
// MODEL: bookings (bookings table) = bus/train/air tickets and hotel reservations.

class Booking
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // ---------- CREATE ----------

    // Book a ticket. Returns an error message (string), or the new booking id (int).
    public function bookTrip($userId, $trip, $date, $seats)
    {
        $today = date('Y-m-d');
        if (!isValidDate($date) || $date < $today) {
            return 'Please choose a travel date that is today or later.';
        }
        if ($seats < 1 || $seats > 6) {
            return 'You can book 1 to 6 seats at a time.';
        }

        // Check the free seats and book inside one transaction. The trip row is
        // locked, so two customers cannot take the last seat at the same time.
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare('SELECT total_seats FROM trips WHERE trip_id = :id FOR UPDATE');
            $lock->execute([':id' => $trip['trip_id']]);
            $total = $lock->fetchColumn();
            if ($total === false) {
                $this->db->rollBack();
                return 'That trip was not found.';
            }

            $available = max(0, (int)$total - (new Trip())->bookedSeats($trip['trip_id'], $date));
            if ($available < 1) {
                $this->db->rollBack();
                return 'Sorry, no seats are available on this date. Please choose another date.';
            }
            if ($seats > $available) {
                $this->db->rollBack();
                return 'Only ' . $available . ' seat(s) are available on this date.';
            }

            $newId = $this->insert(
                $userId, ucfirst($trip['mode']), $trip['trip_id'],
                $trip['name'] . ' · ' . $trip['from_city'] . ' → ' . $trip['to_city'] . ' · ' . substr($trip['depart_time'], 0, 5),
                $date, null, $seats, $trip['price'] * $seats
            );
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
        return $newId;
    }

    // Reserve a hotel. Returns an error message (string), or the new booking id (int).
    public function reserveHotel($userId, $hotel, $checkIn, $checkOut, $rooms)
    {
        $today = date('Y-m-d');
        if (!isValidDate($checkIn) || $checkIn < $today) {
            return 'Check-in date must be today or later.';
        }
        if (!isValidDate($checkOut) || $checkOut <= $checkIn) {
            return 'Check-out date must be after the check-in date.';
        }
        if ($rooms < 1 || $rooms > 5) {
            return 'You can reserve 1 to 5 rooms at a time.';
        }

        $nights = (new DateTime($checkIn))->diff(new DateTime($checkOut))->days;
        $where  = $hotel['area'] !== '' ? $hotel['area'] . ', ' . $hotel['city'] : $hotel['city'];

        return $this->insert(
            $userId, 'Hotel', $hotel['hotel_id'],
            $hotel['name'] . ' · ' . $where . ' · ' . $nights . ' night(s)',
            $checkIn, $checkOut, $rooms, $hotel['price_per_night'] * $nights * $rooms
        );
    }

    private function insert($userId, $type, $itemId, $details, $date, $checkOut, $quantity, $total)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO bookings (user_id, type, item_id, details, booking_date, check_out, quantity, total, status)
             VALUES (:u, :t, :i, :d, :bd, :co, :q, :tot, :s)'
        );
        $stmt->execute([
            ':u' => $userId, ':t' => $type, ':i' => $itemId, ':d' => $details,
            ':bd' => $date, ':co' => $checkOut, ':q' => $quantity, ':tot' => $total, ':s' => 'Confirmed',
        ]);
        return (int)$this->db->lastInsertId();
    }

    // ---------- CUSTOMER ----------

    public function forUser($userId)
    {
        $stmt = $this->db->prepare('SELECT * FROM bookings WHERE user_id = :u ORDER BY booking_id DESC');
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }

    // Bookings made on a provider's own hotels / trips (needs the payments table to exist)
    public function forProvider($providerId)
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.full_name, pay.status AS payment_status
             FROM bookings b
             JOIN users u ON u.user_id = b.user_id
             LEFT JOIN payments pay ON pay.booking_id = b.booking_id
             WHERE (b.type = 'Hotel' AND b.item_id IN (SELECT hotel_id FROM hotels WHERE provider_id = :p1))
                OR (b.type <> 'Hotel' AND b.item_id IN (SELECT trip_id FROM trips WHERE provider_id = :p2))
             ORDER BY b.booking_id DESC"
        );
        $stmt->execute([':p1' => $providerId, ':p2' => $providerId]);
        return $stmt->fetchAll();
    }

    // Numbers for the dashboard cards
    public function statsForUser($userId)
    {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare(
            "SELECT
                COUNT(*) AS total,
                COALESCE(SUM(CASE WHEN type <> 'Hotel' AND status = 'Confirmed' AND booking_date >= :d1 THEN 1 ELSE 0 END), 0) AS upcoming,
                COALESCE(SUM(CASE WHEN type = 'Hotel' AND status = 'Confirmed' THEN 1 ELSE 0 END), 0) AS hotels
             FROM bookings WHERE user_id = :u"
        );
        $stmt->execute([':d1' => $today, ':u' => $userId]);
        return array_map('intval', $stmt->fetch());
    }

    // A customer cancels his own confirmed booking. Returns true if cancelled.
    public function cancel($bookingId, $userId)
    {
        $stmt = $this->db->prepare(
            "UPDATE bookings SET status = 'Cancelled' WHERE booking_id = :id AND user_id = :u AND status = 'Confirmed'"
        );
        $stmt->execute([':id' => $bookingId, ':u' => $userId]);
        return $stmt->rowCount() > 0;
    }

    // ---------- ADMIN ----------

    public function all()
    {
        return $this->db->query(
            'SELECT b.*, u.full_name FROM bookings b JOIN users u ON u.user_id = b.user_id ORDER BY b.booking_id DESC'
        )->fetchAll();
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare('UPDATE bookings SET status = :s WHERE booking_id = :id');
        $stmt->execute([':s' => $status, ':id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM bookings WHERE booking_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
    }
}
