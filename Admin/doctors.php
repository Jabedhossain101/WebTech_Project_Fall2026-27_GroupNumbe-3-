<?php
require_once __DIR__.'/Model/session.php';
if (empty($_SESSION['admin_id'])) go('login.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Doctors</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/doctors.css" />
</head>

<body>
  <div class="layout">
    <aside class="sidebar">
      <h2>HMS Admin</h2>
      <a href="dashboard.php">Dashboard</a>
      <a href="doctors.php" class="active">Doctors</a>
      <a href="patients.php">Patients</a>
      <a href="appointments.php">Appointments</a>
      <a href="billing.php">Billing</a>
      <a href="settings.php">Settings</a>
    </aside>
    <main class="main">
      <div class="topbar">
        <span id="adminWelcome">Logged in as <?= e($_SESSION['name']) ?> (<?= e($_SESSION['email']) ?>)</span>
        <form method="post" action="Controller/Logout.php"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><button class="danger">Logout</button></form>
      </div>
      <div class="card">
        <h3>Add Doctor</h3>
        <form id="doctorForm" class="form-grid">
          <input type="text" id="docName" placeholder="Doctor Name" required />
          <input type="text" id="docDept" placeholder="Department" required />
          <button type="submit">Add Doctor</button>
        </form>
      </div>
      <div class="card">
        <h3>Doctors List</h3>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Department</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="doctorTableBody"></tbody>
        </table>
      </div>
    </main>
  </div>
  
  <script src="js/doctors.js"></script>
</body>

</html>
