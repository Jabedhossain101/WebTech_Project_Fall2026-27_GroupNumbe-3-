
<?php
require_once __DIR__ . "/../../Controller/PatientDashboardController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../../CSS/patient.css">

        <title>Patient Dashboard</title>
    </head>

    <body>

        <div class="container">

            <div class="header">
                <img src="../../Assets/logo.png" id="logo">
                <h1>Medical Service Management System</h1>
                <p>Your Health, Our Priority</p>
            </div>

            <div class="dashboard">

                <div class="sidebar">
                    <h2>Patient Menu</h2>

                    <a href="dashboard.php" class="active">Dashboard</a>
                    <a href="doctors.php">Find Doctors</a>
                    <a href="book-appointment.php">Book Appointment</a>
                    <a href="my-appointments.php">My Appointments</a>
                    <a href="prescriptions.php">Prescriptions</a>
                    <a href="profile.php">My Profile</a>
                    <a href="logout.php">Logout</a>
                </div>

                <div class="main-content">

                    <div class="welcome">
                        <h2>Welcome to Your Dashboard!</h2>
                        <p>Manage your healthcare easily from one place.</p>
                    </div>

                    <h2 class="section-title">Overview</h2>

                    <div class="overview">

                        <div class="overview-box">
                            <h3>Appointments</h3>
                            <p class="number">
                                <?php echo $AppointmentCount; ?>
                            </p>
                            <a href="my-appointments.php">View Appointments</a>
                        </div>

                        <div class="overview-box">
                            <h3>Available Doctors</h3>
                            <p class="number">12</p>
                            <a href="doctors.php">View Doctors</a>
                        </div>

                        <div class="overview-box">
                            <h3>Prescriptions</h3>
                            <p class="number">01</p>
                            <a href="prescriptions.php">View Prescriptions</a>
                        </div>

                    </div>

                    <div class="appointment">

                        <h2>Upcoming Appointment</h2>

                        <?php if($UpcomingAppointment != null) { ?>

                            <p>
                                <strong>Doctor:</strong>
                                <?php echo htmlspecialchars($UpcomingAppointment["doctor"]); ?>
                            </p>

                            <p>
                                <strong>Department:</strong>
                                <?php echo htmlspecialchars($UpcomingAppointment["department"]); ?>
                            </p>

                            <p>
                                <strong>Date:</strong>
                                <?php echo date("d F Y", strtotime($UpcomingAppointment["appointment_date"])); ?>
                            </p>

                            <p>
                                <strong>Time:</strong>
                                <?php echo date("h:i A", strtotime($UpcomingAppointment["appointment_time"])); ?>
                            </p>

                            <p>
                                <strong>Status:</strong>
                                <?php echo htmlspecialchars($UpcomingAppointment["status"]); ?>
                            </p>

                        <?php } else { ?>

                            <p>You have no upcoming appointments.</p>

                        <?php } ?>

                        <a href="my-appointments.php">View Details</a>

                    </div>

                    <div class="quick-actions">
                        <h2>Quick Actions</h2>

                        <a href="book-appointment.php">+ Book Appointment</a>
                        <a href="doctors.php">Find a Doctor</a>
                        <a href="prescriptions.php">View Prescriptions</a>
                    </div>

                </div>
            </div>

            <div class="footer">
                <h5>Medical Service Management System</h5>
                <p>Your Health, Our Priority</p>
                <p>Care for Every Patient, Every Day.</p>
            </div>

        </div>

    </body>
</html>
