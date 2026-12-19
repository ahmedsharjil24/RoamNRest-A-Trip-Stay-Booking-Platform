<?php
// STUB (Sharjil's file)
require_once __DIR__ . '/controller/common.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf(); $_SESSION = []; session_destroy(); }
redirect('login.php');
