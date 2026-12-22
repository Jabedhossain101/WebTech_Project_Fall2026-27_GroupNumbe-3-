```php
<?php
require_once __DIR__ . "/../../Controller/PatientProfileController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../CSS/profile.css">

    <title>My Profile</title>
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
                <a href="my-appointments.php">My Appointments</a>
                <a href="prescriptions.php">Prescriptions</a>
                <a href="profile.php" class="active">My Profile</a>
                <a href="logout.php">Logout</a>

            </div>

            <!-- Main Content -->
            <div class="main-content">

                <div class="welcome">

                    <h2>My Profile</h2>

                    <p>
                        Manage your personal information and contact details.
                    </p>

                </div>

                <!-- Profile Card -->
                <div class="profile-card">

                    <div class="profile-top">

                        <!-- <img src="../../Assets/MY image.png"
                             id="logo"
                             alt="Patient Image"> -->

                        <div class="profile-info">

                            <h2 id="DisplayName">
                                <?php echo htmlspecialchars($Patient["patient_name"]); ?>
                            </h2>

                            <p>
                                Patient ID: PAT-<?php echo htmlspecialchars($Patient["id"]); ?>
                            </p>

                            <p class="patient-type">
                                Registered Patient
                            </p>

                        </div>

                        <button type="button" id="EditButton">
                            Edit Profile
                        </button>

                    </div>

                    <form id="ProfileForm">

                        <div class="section-title">

                            <h3>Personal Information</h3>

                        </div>

                        <div class="details">

                            <!-- Patient Name -->
                            <div class="detail-box">

                                <label for="PatientName">Full Name</label>

                                <input
                                    type="text"
                                    id="PatientName"
                                    value="<?php echo htmlspecialchars($Patient["patient_name"]); ?>"
                                    disabled>

                            </div>

                            <!-- Age -->
                            <div class="detail-box">

                                <label for="PatientAge">Age</label>

                                <input
                                    type="number"
                                    id="PatientAge"
                                    value="<?php echo htmlspecialchars($Patient["age"]); ?>"
                                    disabled>

                            </div>

                            <!-- Email -->
                            <div class="detail-box">

                                <label for="PatientEmail">Email Address</label>

                                <input
                                    type="email"
                                    id="PatientEmail"
                                    value="<?php echo htmlspecialchars($Patient["email"]); ?>"
                                    disabled>

                            </div>

                            <!-- Gender -->
                            <div class="detail-box">

                                <label>Gender</label>

                                <div class="gender-options">

                                    <input
                                        type="radio"
                                        id="Male"
                                        name="Gender"
                                        value="Male"
                                        <?php echo ($Patient["gender"] == "Male") ? "checked" : ""; ?>
                                        disabled>

                                    <label for="Male">Male</label>

                                    <input
                                        type="radio"
                                        id="Female"
                                        name="Gender"
                                        value="Female"
                                        <?php echo ($Patient["gender"] == "Female") ? "checked" : ""; ?>
                                        disabled>

                                    <label for="Female">Female</label>

                                </div>

                                <p id="GenderError"></p>

                            </div>

                            <!-- Phone -->
                            <div class="detail-box">

                                <label for="Phone">Phone Number</label>

                                <input
                                    type="tel"
                                    id="Phone"
                                    value="<?php echo htmlspecialchars($Patient["phone"]); ?>"
                                    disabled>

                            </div>
                           
                        </div>

                        <div class="button-area">

                            <button type="button" id="SaveButton" disabled>
                                Save Changes
                            </button>

                        </div>

                        <p id="SuccessMessage"></p>

                    </form>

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
```