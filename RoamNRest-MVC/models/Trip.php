<?php
// MODEL: bus / train / air trips (trips table). Customers book them, the admin manages them.

class Trip
{
    // A trip is shown to customers when the admin added it (no provider)
    // or when its provider is Approved. Needs: trips t LEFT JOIN providers p
    const VISIBLE = "(t.provider_id IS NULL OR p.status = 'Approved')";

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Default number of seats: bus 40, air (flight) 72, train 120
    public static function defaultSeats($mode)
    {
        $seats = ['bus' => 40, 'air' => 72, 'train' => 120];
        return $seats[$mode] ?? 40;
    }

    // Seats already taken on one travel date (cancelled bookings free their seats)
    public function bookedSeats($tripId, $date)
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(quantity), 0) FROM bookings
             WHERE item_id = :id AND type <> 'Hotel' AND booking_date = :d AND status <> 'Cancelled'"
        );
        $stmt->execute([':id' => $tripId, ':d' => $date]);
        return (int)$stmt->fetchColumn();
    }

    // Returns an error message, or null if the data is valid
    public function validate($data)
    {
        if (!in_array($data['mode'], ['bus', 'train', 'air'], true)) {
            return 'Please select bus, train or air.';
        }
        if (mb_strlen($data['name']) < 2) {
            return 'Trip name must be at least 2 characters.';
        }
        if ($data['from_city'] === '' || $data['to_city'] === '') {
            return 'From and To cities are required.';
        }
        if (mb_strtolower($data['from_city']) === mb_strtolower($data['to_city'])) {
            return 'From and To cities must be different.';
        }
        if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $data['depart_time'])
            || !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $data['arrive_time'])) {
            return 'Departure and arrival time must look like 07:30.';
        }
        if (!is_numeric($data['price']) || $data['price'] <= 0) {
            return 'Price must be a number greater than 0.';
        }
        if (!ctype_digit((string)$data['total_seats']) || $data['total_seats'] < 1 || $data['total_seats'] > 1000) {
            return 'Total seats must be a whole number from 1 to 1000.';
        }
        return null;
    }

    // $from / $to are optional search words (part of a city name).
    // With a valid $date every trip also gets booked / available / has_date,
    // so the page can show "Available seats" for that day.
    public function search($from = '', $to = '', $date = '')
    {
        $hasDate = isValidDate($date);
        $stmt = $this->db->prepare(
            "SELECT t.*,
                    COALESCE((SELECT SUM(b.quantity) FROM bookings b
                              WHERE b.item_id = t.trip_id AND b.type <> 'Hotel'
                                AND b.booking_date = :d AND b.status <> 'Cancelled'), 0) AS booked
             FROM trips t LEFT JOIN providers p ON p.provider_id = t.provider_id
             WHERE t.from_city LIKE :f AND t.to_city LIKE :t AND " . self::VISIBLE . "
             ORDER BY t.mode, t.depart_time"
        );
        $stmt->execute([':d' => $hasDate ? $date : null, ':f' => '%' . $from . '%', ':t' => '%' . $to . '%']);

        $trips = $stmt->fetchAll();
        foreach ($trips as &$t) {
            $t['has_date']  = $hasDate;
            $t['available'] = max(0, (int)$t['total_seats'] - (int)$t['booked']);
        }
        unset($t);
        return $trips;
    }

    // $search (optional) matches name, from or to city. $mode (optional) = bus, train or air.
    // This list is for the admin, so it shows every trip and who added it.
    public function all($search = '', $mode = '')
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, p.business_name AS provider_name
             FROM trips t LEFT JOIN providers p ON p.provider_id = t.provider_id
             WHERE (t.name LIKE :q1 OR t.from_city LIKE :q2 OR t.to_city LIKE :q3)
               AND (:m1 = '' OR t.mode = :m2)
             ORDER BY t.mode, t.from_city, t.depart_time"
        );
        $like = '%' . $search . '%';
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':m1' => $mode, ':m2' => $mode]);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM trips WHERE trip_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Same as find(), but only if customers are allowed to see this trip
    public function findPublic($id)
    {
        $stmt = $this->db->prepare(
            'SELECT t.* FROM trips t LEFT JOIN providers p ON p.provider_id = t.provider_id
             WHERE t.trip_id = :id AND ' . self::VISIBLE
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // $providerId = null when the admin adds the trip
    public function create($data, $providerId = null)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO trips (mode, name, from_city, to_city, depart_time, arrive_time, price, total_seats, provider_id)
             VALUES (:m, :n, :f, :t, :d, :a, :p, :s, :pr)'
        );
        $stmt->execute([':m' => $data['mode'], ':n' => $data['name'], ':f' => $data['from_city'], ':t' => $data['to_city'],
                        ':d' => $data['depart_time'], ':a' => $data['arrive_time'], ':p' => $data['price'], ':s' => $data['total_seats'], ':pr' => $providerId]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE trips SET mode = :m, name = :n, from_city = :f, to_city = :t, depart_time = :d, arrive_time = :a, price = :p, total_seats = :s
             WHERE trip_id = :id'
        );
        $stmt->execute([':m' => $data['mode'], ':n' => $data['name'], ':f' => $data['from_city'], ':t' => $data['to_city'],
                        ':d' => $data['depart_time'], ':a' => $data['arrive_time'], ':p' => $data['price'], ':s' => $data['total_seats'], ':id' => $id]);
    }

    // ---------- PROVIDER (a provider only touches his own trips) ----------

    public function forProvider($providerId)
    {
        $stmt = $this->db->prepare('SELECT * FROM trips WHERE provider_id = :p ORDER BY mode, from_city, depart_time');
        $stmt->execute([':p' => $providerId]);
        return $stmt->fetchAll();
    }

    public function findForProvider($id, $providerId)
    {
        $stmt = $this->db->prepare('SELECT * FROM trips WHERE trip_id = :id AND provider_id = :p');
        $stmt->execute([':id' => $id, ':p' => $providerId]);
        return $stmt->fetch() ?: null;
    }

    public function updateForProvider($id, $providerId, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE trips SET mode = :m, name = :n, from_city = :f, to_city = :t, depart_time = :d, arrive_time = :a, price = :p, total_seats = :s
             WHERE trip_id = :id AND provider_id = :pr'
        );
        $stmt->execute([':m' => $data['mode'], ':n' => $data['name'], ':f' => $data['from_city'], ':t' => $data['to_city'],
                        ':d' => $data['depart_time'], ':a' => $data['arrive_time'], ':p' => $data['price'], ':s' => $data['total_seats'], ':id' => $id, ':pr' => $providerId]);
    }

    public function deleteForProvider($id, $providerId)
    {
        $stmt = $this->db->prepare('DELETE FROM trips WHERE trip_id = :id AND provider_id = :p');
        $stmt->execute([':id' => $id, ':p' => $providerId]);
        return $stmt->rowCount() > 0;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM trips WHERE trip_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM trips')->fetchColumn();
    }
}
