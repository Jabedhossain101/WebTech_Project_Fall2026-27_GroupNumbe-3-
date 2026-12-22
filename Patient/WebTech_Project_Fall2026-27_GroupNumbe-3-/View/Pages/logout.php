
<?php
require_once __DIR__ . "/../../Controller/PatientLogoutController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="../../CSS/logout.css">

        <title>Logout</title>
    </head>

    <body>
        <div class="container">

            <div class="header">
                <img src="../../Assets/logo.png" id="logo">
                <h1>Medical Service Management System</h1>
                <p>Your Health, Our Priority</p>
            </div>

            <div class="page-layout">

                <div class="sidebar">
                    <h3>Patient Menu</h3>

                    <a href="dashboard.php">Dashboard</a>
                    <a href="doctors.php">Find Doctors</a>
                    <a href="book-appointment.php">Book Appointment</a>
                    <a href="my-appointments.php">My Appointments</a>
                    <a href="prescriptions.php">Prescriptions</a>
                    <a href="profile.php">My Profile</a>
                    <a href="logout.php" class="active">Logout</a>
                </div>

                <div class="main-content">

                    <div class="logout-box">

                        <h2>Logout Confirmation</h2>

                        <p>Are you sure you want to logout?</p>

                        <p>
                            Thank you for using our Medical Service Management System.
                        </p>

                        <div class="buttons">

                            <form method="post" action="">
                                <button type="submit"
                                    name="logout"
                                    id="LogoutButton">
                                    Yes, Logout
                                </button>
                            </form>

                            <a href="dashboard.php" id="CancelButton">
                                Cancel
                            </a>

                        </div>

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
