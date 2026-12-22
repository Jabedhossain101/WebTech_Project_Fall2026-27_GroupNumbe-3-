<?php
require_once __DIR__.'/Model/session.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Registration</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/auth.css" />
</head>

<body class="auth-body">
  <div class="auth-card">
    <h2>Admin Registration</h2>
    <form id="registerForm" class="auth-form" method="post" action="Controller/RegistrationController.php">
      <input type="hidden" name="csrf" value="<?= e(token()) ?>">
      <input type="text" id="regName" name="name" placeholder="Full Name" required />
      <input type="email" id="regEmail" name="email" placeholder="Email Address" required />
      <input type="password" id="regPassword" name="password" placeholder="Password" required />
      <button type="submit">Register</button>
    </form>
    <?php showFlash(); ?>
    <p class="auth-link">Already registered? <a href="login.php">Login here</a></p>
  </div>
  
</body>

</html>
