<?php
// Admin layout (top part): page head, title bar and the left menu.
// $title = page title, $adminName = logged in admin
$menu = [
    'admin_dashboard' => 'Dashboard',
    'admin_users'     => 'Users',
    'admin_hotels'    => 'Hotels',
    'admin_transport' => 'Transport',
    'admin_bookings'  => 'Bookings',
    'admin_providers' => 'Providers',
    'admin_payments'  => 'Payments',
];
$current = $_GET['action'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> | Roam-N-Rest</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body><main class="page">
<div class="admin-top">
  <div>
    <p class="eyebrow">Roam-N-Rest Control Center</p>
    <h1><?= h($title) ?></h1>
  </div>
  <a href="index.php?action=admin_logout">Logout</a>
</div>
<div class="admin-layout">
  <aside class="admin-side">
    <h2>Admin Panel</h2>
    <?php foreach ($menu as $action => $label): ?>
      <a href="index.php?action=<?= $action ?>" class="<?= $current === $action ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
    <a href="index.php?action=home">Customer Website</a>
  </aside>
  <section class="admin-main">
  <?php if ($flashMessage = getFlash('message')): ?><div class="admin-alert" role="status"><?= h($flashMessage) ?></div><?php endif; ?>
  <?php if ($flashError = getFlash('error')): ?><div class="admin-alert error" role="alert"><?= h($flashError) ?></div><?php endif; ?>
