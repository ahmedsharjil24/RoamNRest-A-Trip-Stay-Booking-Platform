<?php
// MODEL: customer accounts (users table) and the rules for that data.
// No HTML and no $_POST here.

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Returns an error message, or null if the data is valid
    public function validate($data, $password, $confirm)
    {
        $dobOk = false;
        $d = DateTime::createFromFormat('Y-m-d', $data['dob']);
        if ($d && $d->format('Y-m-d') === $data['dob']) {
            $dobOk = $d->diff(new DateTime('today'))->y >= 18 && $d <= new DateTime('today');
        }

        if ($data['fullName'] === '') {
            return 'Name is required.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Please provide a valid email address.';
        }
        if (!preg_match('/^01[0-9]{9}$/', $data['phone'])) {
            return 'Phone must be 11 digits and start with 01.';
        }
        if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
            return 'Please select a gender.';
        }
        if (!$dobOk) {
            return 'Date of birth is invalid or age is under 18.';
        }
        if (!preg_match('/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/', $data['nid'])) {
            return 'NID must be 10, 13 or 17 digits.';
        }
        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            return 'Passwords do not match.';
        }
        return null;
    }

    // Save a new user. Returns an error message, or null if saved.
    public function create($data, $password)
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO users (full_name, email, phone, gender, dob, nid, password_hash)
                 VALUES (:n, :e, :p, :g, :d, :nid, :h)'
            );
            $stmt->execute([
                ':n'   => $data['fullName'],
                ':e'   => $data['email'],
                ':p'   => $data['phone'],
                ':g'   => $data['gender'],
                ':d'   => $data['dob'],
                ':nid' => $data['nid'],
                ':h'   => password_hash($password, PASSWORD_DEFAULT),
            ]);
            return null;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return 'An account with this email, phone or NID already exists.';
            }
            error_log('User registration failed: ' . $e->getMessage());
            return 'Could not create your account right now. Please try again later.';
        }
    }

    // Check email/phone + password. Returns the user row, or null if wrong.
    public function checkLogin($identifier, $password)
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, full_name, password_hash FROM users WHERE email = :e OR phone = :p LIMIT 1'
        );
        $stmt->execute([':e' => strtolower($identifier), ':p' => $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return null;
    }

    // Save the logged in customer in the SESSION
    public function saveSession($user)
    {
        session_regenerate_id(true);
        $_SESSION['user_id']   = (int)$user['user_id'];
        $_SESSION['user_name'] = $user['full_name'];
    }

    public function logout()
    {
        unset($_SESSION['user_id'], $_SESSION['user_name']);
    }

    public function isLoggedIn()
    {
        return !empty($_SESSION['user_id']);
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT full_name, email, phone, gender, dob, nid FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // All users (used by the admin panel)
    public function all()
    {
        return $this->db
            ->query('SELECT user_id, full_name, email, phone, gender, dob, nid, created_at FROM users ORDER BY created_at DESC')
            ->fetchAll();
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    // Admin deletes a user. The user's bookings are deleted too.
    public function delete($id)
    {
        $this->db->beginTransaction();
        $stmt = $this->db->prepare('DELETE FROM bookings WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        $stmt = $this->db->prepare('DELETE FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        $deleted = $stmt->rowCount() > 0;
        $this->db->commit();
        return $deleted;
    }

    // ---------- PROFILE EDIT (customer edits his own data) ----------
    // NID is not editable: it is used to verify the passenger.

    // Returns an error message, or null if the data is valid
    public function validateProfile($data)
    {
        $dobOk = false;
        $d = DateTime::createFromFormat('Y-m-d', $data['dob']);
        if ($d && $d->format('Y-m-d') === $data['dob']) {
            $dobOk = $d->diff(new DateTime('today'))->y >= 18 && $d <= new DateTime('today');
        }

        if ($data['fullName'] === '') {
            return 'Name is required.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Please provide a valid email address.';
        }
        if (!preg_match('/^01[0-9]{9}$/', $data['phone'])) {
            return 'Phone must be 11 digits and start with 01.';
        }
        if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
            return 'Please select a gender.';
        }
        if (!$dobOk) {
            return 'Date of birth is invalid or age is under 18.';
        }
        return null;
    }

    // Save the new details. Returns an error message, or null if saved.
    public function updateProfile($id, $data)
    {
        try {
            $stmt = $this->db->prepare(
                'UPDATE users SET full_name = :n, email = :e, phone = :p, gender = :g, dob = :d WHERE user_id = :id'
            );
            $stmt->execute([
                ':n' => $data['fullName'], ':e' => $data['email'], ':p' => $data['phone'],
                ':g' => $data['gender'], ':d' => $data['dob'], ':id' => $id,
            ]);
            $_SESSION['user_name'] = $data['fullName'];
            return null;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return 'This email or phone number is already used by another account.';
            }
            error_log('Profile update failed: ' . $e->getMessage());
            return 'Could not update your profile right now. Please try again later.';
        }
    }

    // Change the password. Returns an error message, or null if changed.
    public function changePassword($id, $current, $new, $confirm)
    {
        $stmt = $this->db->prepare('SELECT password_hash FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password_hash'])) {
            return 'Current password is wrong.';
        }
        if (strlen($new) < 8) {
            return 'New password must be at least 8 characters.';
        }
        if ($new !== $confirm) {
            return 'New passwords do not match.';
        }

        $stmt = $this->db->prepare('UPDATE users SET password_hash = :h WHERE user_id = :id');
        $stmt->execute([':h' => password_hash($new, PASSWORD_DEFAULT), ':id' => $id]);
        return null;
    }
}
