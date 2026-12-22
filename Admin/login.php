<?php
require_once __DIR__.'/Model/session.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/auth.css" />
</head>

<body class="auth-body">
  <div class="auth-card">
    <h2>Admin Login</h2>
    <form id="loginForm" class="auth-form" method="post" action="Controller/LoginController.php">
      <input type="hidden" name="csrf" value="<?= e(token()) ?>">
      <input type="email" id="loginEmail" name="email" placeholder="Admin Email" required />
      <input type="password" id="loginPassword" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
    <?php showFlash(); ?>
    <p class="auth-link">No account? <a href="register.php">Register here</a></p>
  </div>
  
</body>

</html>
