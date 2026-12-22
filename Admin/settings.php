<?php
require_once __DIR__.'/Model/session.php';
if (empty($_SESSION['admin_id'])) go('login.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Settings</title>
  <link rel="stylesheet" href="css/common.css" />
</head>

<body>
  <div class="layout">
    <aside class="sidebar">
      <h2>HMS Admin</h2>
      <a href="dashboard.php">Dashboard</a>
      <a href="doctors.php">Doctors</a>
      <a href="patients.php">Patients</a>
      <a href="appointments.php">Appointments</a>
      <a href="billing.php">Billing</a>
      <a href="settings.php" class="active">Settings</a>
    </aside>
    <main class="main">
      <div class="topbar">
        <span id="adminWelcome">Logged in as <?= e($_SESSION['name']) ?> (<?= e($_SESSION['email']) ?>)</span>
        <form method="post" action="Controller/Logout.php"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><button class="danger">Logout</button></form>
      </div>
      <div class="card">
        <h3>Hospital Settings</h3>
        <form id="settingsForm" class="form-grid">
          <input type="text" id="hospitalName" placeholder="Hospital Name" required />
          <input type="email" id="supportEmail" value="<?= e($_SESSION['email']) ?>" placeholder="Support Email" required />
          <button type="submit">Save Settings</button>
        </form>
        <p id="settingsMsg" style="margin-top: 10px; color: #166534;"></p>
      </div>
    </main>
  </div>
  
  <script src="js/settings.js"></script>
</body>

</html>
