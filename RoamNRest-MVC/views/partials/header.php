<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?> | Roam-N-Rest</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="img/favicon.ico" >
</head>
<body data-page="<?= h($page) ?>">
<header class="site-header">
  <nav class="nav">
    <a class="logo" href="index.php?action=home"><img src="img/logo.svg" alt="Roam-N-Rest logo" class="logo-img">Roam-N-Rest</a>
    <?php
      // Who is logged in decides which menu links are shown
      $isCustomer = !empty($_SESSION['user_id']);
      $isProvider = !$isCustomer && !empty($_SESSION['provider_id']);
    ?>
    <div class="nav-links">
      <a href="index.php?action=home">Home</a>
      <a href="index.php?action=transport">Transport</a>
      <a href="index.php?action=hotels">Hotels</a>
      <?php if ($isCustomer): ?>
        <a href="index.php?action=dashboard">Dashboard</a>
        <a href="index.php?action=profile">Profile</a>
        <a href="index.php?action=help">Help</a>
        <a href="index.php?action=logout" class="btn-nav">Log out</a>
      <?php elseif ($isProvider): ?>
        <a href="index.php?action=provider_dashboard">Dashboard</a>
        <a href="index.php?action=help">Help</a>
        <a href="index.php?action=provider_logout" class="btn-nav">Log out</a>
      <?php else: ?>
        <a href="index.php?action=dashboard">Dashboard</a>
        <a href="index.php?action=profile">Profile</a>
        <a href="index.php?action=help">Help</a>
        <a href="index.php?action=provider" id="nav-provider">Become a provider</a>
        <a href="index.php?action=provider_login">Provider login</a>
        <a href="index.php?action=login" id="nav-login">Log in</a>
        <a href="index.php?action=register" class="btn-nav">Create account</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
