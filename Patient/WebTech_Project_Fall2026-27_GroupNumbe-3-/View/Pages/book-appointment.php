
<?php
require_once __DIR__ . "/../../Controller/BookAppointmentController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../CSS/book-appointment.css">
    <script src="../../js/book-appointment.js?v=2" defer></script>

    <title>Book Appointment</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <img src="../../Assets/logo.png" id="logo" alt="Logo">
            <h1>Book Your Appointment</h1>
            <h3>Your Health, Our Priority</h3>
        </div>

        <div class="page-layout">

            <div class="sidebar">
                <h3>Patient Menu</h3>

                <a href="dashboard.php">Dashboard</a>
                <a href="doctors.php">Find Doctors</a>
                <a href="book-appointment.php" class="active">Book Appointment</a>
                <a href="my-appointments.php">My Appointments</a>
                <a href="prescriptions.php">Prescriptions</a>
                <a href="profile.php">My Profile</a>
                <a href="logout.php">Logout</a>
            </div>

            <div class="main-content">

                <h2>Book Your Appointment</h2>
                <p>Fill in the form below to book an appointment.</p>

                <form method="post" action=""
                    onreset="clearMessage()"
                    novalidate>

                    <fieldset>
                        <legend>Patient Information</legend>

                        <table>

                            <tr>
                                <td>
                                    <label for="PatientName">Patient Name:</label>
                                </td>

                                <td>
                                    <input type="text"
                                        id="PatientName"
                                        value="<?php echo htmlspecialchars($PatientName); ?>"
                                        readonly>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="PatientAge">Age:</label>
                                </td>

                                <td>
                                    <input type="number"
                                        id="PatientAge"
                                        value="<?php echo htmlspecialchars((string)$PatientAge); ?>"
                                        readonly>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="BloodGroup">Blood Group:</label>
                                </td>

                                <td>
                                    <select id="BloodGroup" name="BloodGroup">
                                        <option value="">-- Select Blood Group --</option>
                                        <option value="A+" <?php echo ($BloodGroup == "A+") ? "selected" : ""; ?>>A+</option>
                                        <option value="A-" <?php echo ($BloodGroup == "A-") ? "selected" : ""; ?>>A-</option>
                                        <option value="B+" <?php echo ($BloodGroup == "B+") ? "selected" : ""; ?>>B+</option>
                                        <option value="B-" <?php echo ($BloodGroup == "B-") ? "selected" : ""; ?>>B-</option>
                                        <option value="O+" <?php echo ($BloodGroup == "O+") ? "selected" : ""; ?>>O+</option>
                                        <option value="O-" <?php echo ($BloodGroup == "O-") ? "selected" : ""; ?>>O-</option>
                                        <option value="AB+" <?php echo ($BloodGroup == "AB+") ? "selected" : ""; ?>>AB+</option>
                                        <option value="AB-" <?php echo ($BloodGroup == "AB-") ? "selected" : ""; ?>>AB-</option>
                                    </select>

                                    <p id="BloodError" class="error"></p>
                                </td>
                            </tr>

                        </table>
                    </fieldset>

                    <br>

                    <fieldset>
                        <legend>Doctor Information</legend>

                        <table>

                            <tr>
                                <td>
                                    <label for="Doctor">Select Doctor:</label>
                                </td>

                                <td>
                                    <select id="Doctor" name="Doctor">
                                        <option value="">Select Doctor</option>
                                        <option value="Dr. Rahman" <?php echo ($Doctor == "Dr. Rahman") ? "selected" : ""; ?>>Dr. Rahman</option>
                                        <option value="Dr. Ahmed" <?php echo ($Doctor == "Dr. Ahmed") ? "selected" : ""; ?>>Dr. Ahmed</option>
                                        <option value="Dr. Karim" <?php echo ($Doctor == "Dr. Karim") ? "selected" : ""; ?>>Dr. Karim</option>
                                    </select>

                                    <p id="DoctorError" class="error"></p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="Department">Department:</label>
                                </td>

                                <td>
                                    <select id="Department" name="Department">
                                        <option value="">Select Department</option>
                                        <option value="Medicine" <?php echo ($Department == "Medicine") ? "selected" : ""; ?>>Medicine</option>
                                        <option value="Cardiology" <?php echo ($Department == "Cardiology") ? "selected" : ""; ?>>Cardiology</option>
                                        <option value="Neurology" <?php echo ($Department == "Neurology") ? "selected" : ""; ?>>Neurology</option>
                                        <option value="Dental" <?php echo ($Department == "Dental") ? "selected" : ""; ?>>Dental</option>
                                    </select>

                                    <p id="DepartmentError" class="error"></p>
                                </td>
                            </tr>

                        </table>
                    </fieldset>

                    <br>

                    <fieldset>
                        <legend>Appointment Information</legend>

                        <table>

                            <tr>
                                <td>
                                    <label for="AppointmentDate">Appointment Date:</label>
                                </td>

                                <td>
                                    <input type="date"
                                        id="AppointmentDate"
                                        name="AppointmentDate">

                                    <p id="DateError" class="error"></p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="AppointmentTime">Appointment Time:</label>
                                </td>

                                <td>
                                    <select id="AppointmentTime" name="AppointmentTime">
                                        <option value="">Select Time</option>
                                        <option value="10:00:00" <?php echo ($AppointmentTime == "10:00:00") ? "selected" : ""; ?>>10:00 AM</option>
                                        <option value="11:00:00" <?php echo ($AppointmentTime == "11:00:00") ? "selected" : ""; ?>>11:00 AM</option>
                                        <option value="12:00:00" <?php echo ($AppointmentTime == "12:00:00") ? "selected" : ""; ?>>12:00 PM</option>
                                        <option value="14:00:00" <?php echo ($AppointmentTime == "14:00:00") ? "selected" : ""; ?>>02:00 PM</option>
                                        <option value="15:00:00" <?php echo ($AppointmentTime == "15:00:00") ? "selected" : ""; ?>>03:00 PM</option>
                                        <option value="16:00:00" <?php echo ($AppointmentTime == "16:00:00") ? "selected" : ""; ?>>04:00 PM</option>
                                    </select>

                                    <p id="TimeError" class="error"></p>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="Reason">Reason for Appointment:</label>
                                </td>

                                <td>
                                    <textarea id="Reason"
                                        name="Reason"
                                        placeholder="Write your reason here"
                                        style="resize: none;"><?php echo htmlspecialchars($Reason); ?></textarea>

                                    <p id="ReasonError" class="error"></p>
                                </td>
                            </tr>

                        </table>
                    </fieldset>

                    <br>

                    <p id="Message">
                        <?php echo htmlspecialchars($Message); ?>
                    </p>

                    <input type="submit" id="submit" value="Book Appointment">

                    <input type="reset" id="reset" value="Reset">

                    <p class="back">
                        <a href="dashboard.php">Back to Dashboard</a>
                    </p>

                </form>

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
