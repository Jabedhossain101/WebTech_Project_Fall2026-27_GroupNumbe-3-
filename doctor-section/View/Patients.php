<?php require_once __DIR__ ."/../Controller/PatientController.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients</title>
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/patients.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <h2>Doctor Panel</h2>
        <a href="Dashboard.php">Dashboard</a>
        <a href="Appointments.php">Appointments</a>
        <a class="active" href="Patients.php">Patients</a>
        <a href="../Controller/Logout.php">Logout</a>
    </aside>
    <main class="main-content">
        <h1>Patients</h1>
        <section class="content-card">
            <label for="search">Search by patient name or ID</label>
            <input type="text" id="search" onkeyup="searchPatient()">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Patient ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th></tr></thead>
                    <tbody id="patientRows"><?php showRows($Patients); ?></tbody>
                </table>
            </div>
        </section>
    </main>
</div>
<script src="../js/patients.js"></script>
</body>
</html>
