<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | Roam-N-Rest</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body><main class="page admin-auth">
<p class="eyebrow">Roam-N-Rest Management</p>
<h1>Admin Login</h1>
<p class="lead">Sign in with your administrator credentials.</p>
<section class="card">
  <?php if ($error): ?><div class="admin-error" role="alert"><?= h($error) ?></div><?php endif; ?>
  <form method="post" action="index.php?action=admin_login_submit" autocomplete="on">
    <label for="username">Admin ID</label>
    <input id="username" name="username" type="text" required autocomplete="username">
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <button type="submit" class="btn block">Access Admin Panel &rarr;</button>
  </form>
  <a class="back-link" href="index.php?action=login">&larr; Back to customer login</a>
</section>
</main></body>
</html>
