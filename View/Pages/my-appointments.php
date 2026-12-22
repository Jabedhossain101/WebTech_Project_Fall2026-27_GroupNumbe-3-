
<?php
require_once __DIR__ . "/../../Controller/MyAppointmentsController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../CSS/my-appointment.css">

    <title>My Appointments</title>
</head>

<body>

    <div class="container">

        <!-- Header -->
        <div class="header">

            <img src="../../Assets/logo.png" id="logo" alt="Medical Logo">

            <h1>Medical Service Management System</h1>
            <h3>Your Health, Our Priority</h3>

        </div>

        <div class="page-layout">

            <!-- Sidebar -->
            <div class="sidebar">

                <h2>Patient Menu</h2>

                <a href="dashboard.php">Dashboard</a>
                <a href="doctors.php">Find Doctors</a>
                <a href="book-appointment.php">Book Appointment</a>
                <a href="my-appointments.php" class="active">My Appointments</a>
                <a href="prescriptions.php">Prescriptions</a>
                <a href="profile.php">My Profile</a>
                <a href="logout.php">Logout</a>

            </div>

            <!-- Main Content -->
            <div class="main-content">

                <div class="welcome">

                    <h2>My Appointments</h2>

                    <p>
                        Here you can view and manage your booked appointments.
                    </p>

                </div>

                <!-- Success or Error Message -->
                <p id="Message">
                    <?php echo htmlspecialchars($Message); ?>
                </p>

                <!-- Appointment Table -->
                <div class="table-container">

                    <table>

                        <tr>
                            <th>#</th>
                            <th>Doctor Name</th>
                            <th>Department</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                        <?php if(count($Appointments) > 0): ?>

                            <?php $Count = 1; ?>

                            <?php foreach($Appointments as $Appointment): ?>

                                <?php

                                $Status = strtolower($Appointment["status"]);

                                $StatusClass = "pending";

                                if($Status == "confirmed")
                                {
                                    $StatusClass = "confirmed";
                                }
                                elseif($Status == "completed")
                                {
                                    $StatusClass = "completed";
                                }
                                elseif($Status == "cancelled")
                                {
                                    $StatusClass = "cancelled";
                                }

                                ?>

                                <tr>

                                    <td>
                                        <?php echo $Count++; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($Appointment["doctor"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($Appointment["department"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($Appointment["appointment_date"]); ?>
                                    </td>

                                    <td>
                                        <?php echo date("h:i A", strtotime($Appointment["appointment_time"])); ?>
                                    </td>

                                    <td>

                                        <span class="<?php echo $StatusClass; ?>">
                                            <?php echo htmlspecialchars($Appointment["status"]); ?>
                                        </span>

                                    </td>

                                    <td>

                                        <?php if($Status == "pending" || $Status == "confirmed"): ?>

                                            <form method="post" action="">

                                                <input type="hidden"
                                                       name="AppointmentID"
                                                       value="<?php echo (int)$Appointment["id"]; ?>">

                                                <button class="cancel"
                                                        type="submit"
                                                        name="CancelAppointment"
                                                        onclick="return confirm('Are you sure you want to cancel this appointment?');">

                                                    Cancel

                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <button class="cancel" type="button" disabled>
                                                Cancel
                                            </button>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">
                                    No Appointments Found
                                </td>
                            </tr>

                        <?php endif; ?>

                    </table>

                </div>

                <!-- Information -->
                <div class="information">

                    <p>
                        <strong>Note:</strong>
                        You can cancel an appointment if its status is
                        Pending or Confirmed.
                    </p>

                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="footer">

            <h3>Medical Service Management System</h3>
            <p>Your Health, Our Priority</p>
            <p>Care for Every Patient, Every Day.</p>

        </div>

    </div>

</body>
</html>
