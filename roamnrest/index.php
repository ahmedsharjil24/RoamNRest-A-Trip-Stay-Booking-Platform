<?php
// STUB home: sends people to their dashboard (Raiyan's real home page replaces this).
require_once __DIR__ . '/controller/common.php';
$u = current_user();
$home = ['traveller' => 'traveller_dashboard.php', 'provider' => 'provider_dashboard.php', 'admin' => 'admin_dashboard.php'];
redirect($u ? $home[$u['role']] : 'login.php');
