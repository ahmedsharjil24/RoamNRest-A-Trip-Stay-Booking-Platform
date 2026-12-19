<?php
// MODEL: provider applications (providers table) and the rules for that data.

class Provider
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Returns an error message, or null if the data is valid
    public function validate($businessName, $email, $phone, $password, $serviceType)
    {
        if (mb_strlen($businessName) < 3) {
            return 'Business or contact name must be at least 3 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please provide a valid email address.';
        }
        if (!preg_match('/^01[0-9]{9}$/', $phone)) {
            return 'Phone must be 11 digits and start with 01.';
        }
        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters.';
        }
        if (!in_array($serviceType, ['Transport', 'Hotel'], true)) {
            return 'Please select a valid service type.';
        }
        return null;
    }

    // Save a new application (status = Pending). Returns an error message, or null if saved.
    public function create($businessName, $email, $phone, $password, $serviceType)
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO providers (business_name, email, phone, password_hash, service_type, status)
                 VALUES (:b, :e, :p, :h, :s, :st)'
            );
            $stmt->execute([
                ':b'  => $businessName,
                ':e'  => $email,
                ':p'  => $phone,
                ':h'  => password_hash($password, PASSWORD_DEFAULT),
                ':s'  => $serviceType,
                ':st' => 'Pending',
            ]);
            return null;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return 'An application with this email address already exists.';
            }
            error_log('Provider registration failed: ' . $e->getMessage());
            return 'Could not submit your application right now. Please try again later.';
        }
    }

    // List applications. $status = All, Pending, Approved or Rejected
    public function all($status = 'All')
    {
        $sql = 'SELECT provider_id, business_name, email, phone, service_type, status, created_at FROM providers';

        if ($status === 'All') {
            return $this->db->query($sql . ' ORDER BY created_at DESC')->fetchAll();
        }

        $stmt = $this->db->prepare($sql . ' WHERE status = :s ORDER BY created_at DESC');
        $stmt->execute([':s' => $status]);
        return $stmt->fetchAll();
    }

    public function countPending()
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM providers WHERE status = 'Pending'")->fetchColumn();
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM providers')->fetchColumn();
    }

    // Approve or reject. Returns true if a row was changed.
    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare('UPDATE providers SET status = :s, reviewed_at = NOW() WHERE provider_id = :id');
        $stmt->execute([':s' => $status, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Delete a provider together with his hotels and trips (customer bookings keep their
    // saved details). Returns true if the provider was deleted.
    public function delete($id)
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM hotels WHERE provider_id = :id')->execute([':id' => $id]);
            $this->db->prepare('DELETE FROM trips WHERE provider_id = :id')->execute([':id' => $id]);
            $stmt = $this->db->prepare('DELETE FROM providers WHERE provider_id = :id');
            $stmt->execute([':id' => $id]);
            $this->db->commit();
            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    // ---------- PROVIDER LOGIN ----------

    // Email + password check. Returns the provider row, or false if wrong.
    // (Pending / Rejected providers can log in too; the dashboard shows their status.)
    public function checkLogin($email, $password)
    {
        $stmt = $this->db->prepare('SELECT * FROM providers WHERE email = :e LIMIT 1');
        $stmt->execute([':e' => strtolower(trim($email))]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password_hash'])) {
            return $row;
        }
        return false;
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare(
            'SELECT provider_id, business_name, email, phone, service_type, status, created_at, reviewed_at
             FROM providers WHERE provider_id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function saveSession($row)
    {
        session_regenerate_id(true);
        $_SESSION['provider_id'] = (int)$row['provider_id'];
    }

    public function isLoggedIn()
    {
        return !empty($_SESSION['provider_id']);
    }

    // Only removes the provider login, so a customer/admin login in the same browser stays.
    public function logout()
    {
        unset($_SESSION['provider_id']);
    }
}
