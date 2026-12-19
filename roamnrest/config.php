<?php
// STUB (Sharjil's file) - the team's real config.php replaces this. Keep the $conn variable name.
date_default_timezone_set('Asia/Dhaka');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect('localhost', 'root', '', 'roamnrest_db');
mysqli_set_charset($conn, 'utf8mb4');
mysqli_query($conn, "SET time_zone = '+06:00'");
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
