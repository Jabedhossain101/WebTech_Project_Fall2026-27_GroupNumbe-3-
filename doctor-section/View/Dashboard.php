<?php require_once __DIR__ ."/../Controller/DashboardController.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <h1>Doctor Dashboard</h1>
<div class="layout">
    <aside class="sidebar">
        <h2>Doctor Panel</h2>
        <a class="active" href="Dashboard.php">Dashboard</a>
        <a href="Appointments.php">Appointments</a>
        <a href="Patients.php">Patients</a>
        <a href="../Controller/Logout.php">Logout</a>
    </aside>
    <main class="main-content">
        <h1>Dashboard</h1>
        <p class="subtitle">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
        <br>
        <div class="stats-grid">
            <div class="stat-card"><p>Total Appointments</p><h2><?php echo $TotalAppointments; ?></h2></div>
            <div class="stat-card"><p>Total Patients</p><h2><?php echo $TotalPatients; ?></h2></div>
            <div class="stat-card"><p>Pending Appointments</p><h2><?php echo $TotalPending; ?></h2></div>
        </div>
        <section class="content-card">
            <h2>Recent Appointments</h2>
            <div class="table-wrap">
                <table>
                    <tr><th>Patient ID</th><th>Name</th><th>Date</th><th>Time</th><th>Status</th></tr>
                    <?php foreach($Recent as $r) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r["patient_id"]); ?></td>
                            <td><?php echo htmlspecialchars($r["name"]); ?></td>
                            <td><?php echo htmlspecialchars($r["appointment_date"]); ?></td>
                            <td><?php echo htmlspecialchars($r["appointment_time"]); ?></td>
                            <td><?php echo htmlspecialchars($r["status"]); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
