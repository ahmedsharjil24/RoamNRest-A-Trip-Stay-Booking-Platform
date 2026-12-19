<?php
// STUB shared header (Sharjil's real view/header.php replaces this). Needs: $pageTitle, optional $user.
$u = $user ?? current_user();
$role = $u['role'] ?? '';
$navs = [
  'traveller' => [['traveller_dashboard.php', 'Dashboard'], ['support_ticket.php', 'Support']],
  'provider'  => [['provider_dashboard.php', 'Dashboard'], ['operations.php', 'Live overview'], ['support_ticket.php', 'Complaints']],
  'admin'     => [['admin_dashboard.php', 'Dashboard'], ['admin_bookings.php', 'Bookings'], ['admin_payments.php', 'Payments'], ['admin_providers.php', 'Providers'], ['operations.php', 'Live overview'], ['support_ticket.php', 'Complaints']],
];
$here = basename($_SERVER['SCRIPT_NAME']);
$flash = take_flash();
?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Roam-N-Rest') ?> | Roam-N-Rest</title>
<link rel="icon" href="assets/images/favicon.ico"><link rel="stylesheet" href="assets/css/style.css"></head>
<body data-page="dashboard">
<header class="site-header"><nav class="nav">
  <a class="logo" href="index.php"><img src="assets/images/logo.svg" alt="" class="logo-img">Roam-N-Rest</a>
  <div class="nav-links">
    <?php foreach ($navs[$role] ?? [] as $n): ?>
      <a href="<?= e($n[0]) ?>"<?= $n[0] === $here ? ' class="current"' : '' ?>><?= e($n[1]) ?></a>
    <?php endforeach; ?>
    <?php if ($u): ?>
      <form method="post" action="logout.php" style="display:inline"><?= csrf_field() ?><button class="btn-sm ghost" type="submit">Logout (<?= e($u['name']) ?>)</button></form>
    <?php else: ?><a href="login.php">Login</a><?php endif; ?>
  </div>
</nav></header>
<main class="page">
<?php if ($flash): ?><div class="notice <?= $flash['t'] === 'error' ? 'error' : '' ?>"><?= e($flash['m']) ?></div><?php endif; ?>
