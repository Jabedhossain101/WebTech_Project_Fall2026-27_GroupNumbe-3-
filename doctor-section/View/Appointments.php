<?php require_once __DIR__ ."/../Controller/AppointmentController.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/appointments.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <h2>Doctor Panel</h2>
        <a href="Dashboard.php">Dashboard</a>
        <a class="active" href="Appointments.php">Appointments</a>
        <a href="Patients.php">Patients</a>
        <a href="../Controller/Logout.php">Logout</a>
    </aside>
    <main class="main-content">
        <h1>Appointments</h1>
        <p id="message" class="message"></p>
        <section class="content-card">
            <div class="table-wrap">
                <table>
                    <tr><th>Patient ID</th><th>Name</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Action</th></tr>
                    <?php foreach($Appointments as $a) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a["patient_id"]); ?></td>
                            <td><?php echo htmlspecialchars($a["name"]); ?></td>
                            <td><?php echo htmlspecialchars($a["appointment_date"]); ?></td>
                            <td><?php echo htmlspecialchars($a["appointment_time"]); ?></td>
                            <td><?php echo htmlspecialchars($a["reason"]); ?></td>
                            <td id="status<?php echo $a["id"]; ?>"><?php echo htmlspecialchars($a["status"]); ?></td>
                            <td id="action<?php echo $a["id"]; ?>">
                                <?php if($a["status"] == "Pending") { ?>
                                    <button class="action-btn confirm-btn" onclick="changeStatus(<?php echo $a["id"]; ?>, 'Confirmed')">Confirm</button>
                                    <button class="action-btn cancel-btn" onclick="changeStatus(<?php echo $a["id"]; ?>, 'Cancelled')">Cancel</button>
                                <?php } else { ?>
                                    No action
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </section>
    </main>
</div>
<script src="../js/appointments.js"></script>
</body>
</html>
