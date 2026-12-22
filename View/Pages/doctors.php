
<?php
require_once __DIR__ . "/../../Controller/PatientDashboardController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="../../CSS/doctors.css">

        <title>Find Doctors</title>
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
                    <a href="doctors.php" class="active">Find Doctors</a>
                    <a href="book-appointment.php">Book Appointment</a>
                    <a href="my-appointments.php">My Appointments</a>
                    <a href="prescriptions.php">Prescriptions</a>
                    <a href="profile.php">My Profile</a>
                    <a href="logout.php">Logout</a>

                </div>

                <div class="main-content">

                    <div class="doctors">

                        <div class="welcome">
                            <h2>Find Your Doctor</h2>
                            <p>
                                Choose a doctor according to your health needs.
                            </p>
                        </div>

                        <!-- Search Doctor -->
                        <div class="search">

                            <input type="text" id="SearchDoctor"
                                   placeholder="Search doctor or department..">

                            <button type="button" onclick="searchDoctor()">
                                Search
                            </button>

                        </div>

                        <div class="doctor-list">

                            <!-- Doctor 1 -->
                            <div class="doctor-card">

                                <img src="../../Assets/Dr. Sarah Ahmed.png">
                                <h3>Dr. Sarah Ahmed</h3>

                                <p class="department">Cardiology</p>

                                <p>
                                    Heart and cardiovascular specialist.
                                </p>

                                <p>
                                    <strong>Qualification:</strong> MBBS, MD
                                </p>

                                <a href="book-appointment.php">Book Appointment</a>

                            </div>

                            <!-- Doctor 2 -->
                            <div class="doctor-card">

                                <img src="../../Assets/Dr. Rahim Hasan.png">

                                <h3>Dr. Rahim Hasan</h3>

                                <p class="department">Medicine</p>

                                <p>
                                    General medicine and health specialist.
                                </p>

                                <p>
                                    <strong>Qualification:</strong> MBBS, FCPS
                                </p>

                                <a href="book-appointment.php">Book Appointment</a>

                            </div>

                            <!-- Doctor 3 -->
                            <div class="doctor-card">

                                <img src="../../Assets/Dr. Nusrat Jahan.png">

                                <h3>Dr. Nusrat Jahan</h3>

                                <p class="department">Dermatology</p>

                                <p>
                                    Skin and hair care specialist.
                                </p>

                                <p>
                                    <strong>Qualification:</strong> MBBS, DDV
                                </p>

                                <a href="book-appointment.php">Book Appointment</a>

                            </div>

                            <!-- Doctor 4 -->
                            <div class="doctor-card">

                                <img src="../../Assets/Dr. Tanvir Hossain.png">

                                <h3>Dr. Tanvir Hossain</h3>

                                <p class="department">Orthopedics</p>

                                <p>
                                    Bone, joint and muscle specialist.
                                </p>

                                <p>
                                    <strong>Qualification:</strong> MBBS, MS
                                </p>

                                <a href="book-appointment.php">Book Appointment</a>

                            </div>

                        </div>

                        <p id="NoDoctor"></p>

                        <!-- Back to Dashboard -->
                        <p class="back">
                            <a href="dashboard.php">
                                Back to Dashboard
                            </a>
                        </p>

                    </div>

                </div>

            </div>

            <div class="footer">

                <h5>Medical Service Management System</h5>
                <p>Your Health, Our Priority</p>
                <p>Care for Every Patient, Every Day.</p>

            </div>

        </div>

        <!-- JavaScript for Doctor Search -->
        <script>

            function searchDoctor()
            {
                let Search = document.getElementById("SearchDoctor").value.toLowerCase().trim();

                let Doctors = document.getElementsByClassName("doctor-card");

                let Found = false;

                for(let i = 0; i < Doctors.length; i++)
                {
                    let DoctorInfo = Doctors[i].innerText.toLowerCase();

                    if(DoctorInfo.includes(Search))
                    {
                        Doctors[i].style.display = "";
                        Found = true;
                    }
                    else
                    {
                        Doctors[i].style.display = "none";
                    }
                }

                if(Found)
                {
                    document.getElementById("NoDoctor").innerHTML = "";
                }
                else
                {
                    document.getElementById("NoDoctor").innerHTML = "No Doctor Found";
                }
            }

            // Search while pressing Enter
            document.getElementById("SearchDoctor").addEventListener("keyup", function(event)
            {
                if(event.key === "Enter")
                {
                    searchDoctor();
                }
            });

        </script>

    </body>
</html>
