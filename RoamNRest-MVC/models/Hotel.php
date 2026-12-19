<?php
// MODEL: hotels (hotels table). Customers reserve them, the admin and providers manage them.

class Hotel
{
    // A hotel is shown to customers when the admin added it (no provider)
    // or when its provider is Approved. Needs: hotels h LEFT JOIN providers p
    const VISIBLE = "(h.provider_id IS NULL OR p.status = 'Approved')";

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Returns an error message, or null if the data is valid
    public function validate($data)
    {
        if (mb_strlen($data['name']) < 2) {
            return 'Hotel name must be at least 2 characters.';
        }
        if ($data['city'] === '') {
            return 'City is required.';
        }
        if (!is_numeric($data['price']) || $data['price'] <= 0) {
            return 'Price per night must be a number greater than 0.';
        }
        return null;
    }

    // $search is optional: matches name, city, area or amenities.
    // $publicOnly = true -> only the hotels customers may see.
    public function all($search = '', $publicOnly = false)
    {
        $sql = 'SELECT h.*, p.business_name AS provider_name
                FROM hotels h LEFT JOIN providers p ON p.provider_id = h.provider_id
                WHERE (h.name LIKE :q1 OR h.city LIKE :q2 OR h.area LIKE :q3 OR h.amenities LIKE :q4)';
        if ($publicOnly) {
            $sql .= ' AND ' . self::VISIBLE;
        }
        $stmt = $this->db->prepare($sql . ' ORDER BY h.city, h.name');
        $like = '%' . $search . '%';
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM hotels WHERE hotel_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // Same as find(), but only if customers are allowed to see this hotel
    public function findPublic($id)
    {
        $stmt = $this->db->prepare(
            'SELECT h.* FROM hotels h LEFT JOIN providers p ON p.provider_id = h.provider_id
             WHERE h.hotel_id = :id AND ' . self::VISIBLE
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // $providerId = null when the admin adds the hotel
    public function create($data, $providerId = null)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO hotels (name, city, area, amenities, price_per_night, provider_id) VALUES (:n, :c, :a, :am, :p, :pr)'
        );
        $stmt->execute([':n' => $data['name'], ':c' => $data['city'], ':a' => $data['area'], ':am' => $data['amenities'], ':p' => $data['price'], ':pr' => $providerId]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE hotels SET name = :n, city = :c, area = :a, amenities = :am, price_per_night = :p WHERE hotel_id = :id'
        );
        $stmt->execute([':n' => $data['name'], ':c' => $data['city'], ':a' => $data['area'], ':am' => $data['amenities'], ':p' => $data['price'], ':id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM hotels WHERE hotel_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM hotels')->fetchColumn();
    }

    // ---------- PROVIDER (a provider only touches his own hotels) ----------

    public function forProvider($providerId)
    {
        $stmt = $this->db->prepare('SELECT * FROM hotels WHERE provider_id = :p ORDER BY city, name');
        $stmt->execute([':p' => $providerId]);
        return $stmt->fetchAll();
    }

    public function findForProvider($id, $providerId)
    {
        $stmt = $this->db->prepare('SELECT * FROM hotels WHERE hotel_id = :id AND provider_id = :p');
        $stmt->execute([':id' => $id, ':p' => $providerId]);
        return $stmt->fetch() ?: null;
    }

    public function updateForProvider($id, $providerId, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE hotels SET name = :n, city = :c, area = :a, amenities = :am, price_per_night = :p
             WHERE hotel_id = :id AND provider_id = :pr'
        );
        $stmt->execute([':n' => $data['name'], ':c' => $data['city'], ':a' => $data['area'], ':am' => $data['amenities'], ':p' => $data['price'], ':id' => $id, ':pr' => $providerId]);
    }

    public function deleteForProvider($id, $providerId)
    {
        $stmt = $this->db->prepare('DELETE FROM hotels WHERE hotel_id = :id AND provider_id = :p');
        $stmt->execute([':id' => $id, ':p' => $providerId]);
        return $stmt->rowCount() > 0;
    }
}
