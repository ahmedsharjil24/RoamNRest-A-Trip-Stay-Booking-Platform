<?php
// MODEL: the administrator account (kept in the SESSION).

class Admin
{
    // Demo admin account. Change these credentials before deployment.
    private $username     = 'admin';
    private $passwordHash = '$2y$12$Rni6jPTw6X7vL.k03TRo/.07pKW3XPOusDz4MqkaMf.zxLxUkimlG'; // Admin@123

    // Are the typed ID and password correct?
    public function checkLogin($username, $password)
    {
        return hash_equals($this->username, $username)
            && password_verify($password, $this->passwordHash);
    }

    public function saveSession()
    {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $this->username;
    }

    public function isLoggedIn()
    {
        return !empty($_SESSION['admin_logged_in']);
    }

    public function name()
    {
        return $_SESSION['admin_username'] ?? '';
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }
}
