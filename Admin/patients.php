<?php
require_once __DIR__.'/Model/session.php';
if (empty($_SESSION['admin_id'])) go('login.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Patients</title>
  <link rel="stylesheet" href="css/common.css" />
  <link rel="stylesheet" href="css/patients.css" />
</head>

<body>
  <div class="layout">
    <aside class="sidebar">
      <h2>HMS Admin</h2>
      <a href="dashboard.php">Dashboard</a>
      <a href="doctors.php">Doctors</a>
      <a href="patients.php" class="active">Patients</a>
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
        <h3>Register Patient</h3>
        <form id="patientForm" class="form-grid">
          <input type="text" id="patName" placeholder="Patient Name" required />
          <input type="number" id="patAge" placeholder="Age" required />
          <input type="text" id="patPhone" placeholder="Phone" required />
          <input type="text" id="patCondition" placeholder="Condition" required />
          <button type="submit">Save Patient</button>
        </form>
      </div>
      <div class="card">
        <h3>Patients List</h3>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Age</th>
              <th>Phone</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody id="patientTableBody"></tbody>
        </table>
        <div id="patientDetailBox" class="patient-detail"></div>
      </div>
    </main>
  </div>
  
  <script src="js/patients.js"></script>
</body>

</html>
