
<?php
require_once __DIR__ . "/../../Controller/PrescriptionsController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../CSS/prescriptions.css">

    <title>My Prescriptions</title>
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
                <a href="prescriptions.php" class="active">Prescriptions</a>
                <a href="profile.php">My Profile</a>
                <a href="logout.php">Logout</a>

            </div>

            <!-- Main Content -->
            <div class="main-content">

                <div class="welcome">

                    <h2>My Prescriptions</h2>

                    <p>
                        View your prescription details and print your prescriptions.
                    </p>

                </div>

                <!-- Prescription Table -->
                <div class="table-container">

                    <table>

                        <tr>
                            <th>#</th>
                            <th>Prescription ID</th>
                            <th>Doctor Name</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Medicine</th>
                            <th>Action</th>
                        </tr>

                        <?php if(count($Prescriptions) > 0): ?>

                            <?php $Count = 1; ?>

                            <?php foreach($Prescriptions as $Prescription): ?>

                                <tr>

                                    <td>
                                        <?php echo $Count++; ?>
                                    </td>

                                    <td>
                                        <?php echo "PR-" . htmlspecialchars($Prescription["id"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($Prescription["doctor_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($Prescription["department"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($Prescription["prescription_date"]); ?>
                                    </td>

                                    <td>
                                        <?php echo nl2br(htmlspecialchars($Prescription["medicines"])); ?>
                                    </td>

                                    <td>

                                        <button
                                            class="view"
                                            type="button"
                                            onclick="viewPrescription(
                                                <?php echo htmlspecialchars(json_encode([
                                                    "id" => "PR-" . $Prescription["id"],
                                                    "doctor" => $Prescription["doctor_name"],
                                                    "department" => $Prescription["department"],
                                                    "date" => $Prescription["prescription_date"],
                                                    "medicine" => $Prescription["medicines"],
                                                    "instructions" => $Prescription["instructions"] ?? ""
                                                ]), ENT_QUOTES, 'UTF-8'); ?>
                                            )">

                                            View

                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">No Prescription Found</td>
                            </tr>

                        <?php endif; ?>

                    </table>

                </div>

                <!-- Prescription Details -->
                <div class="prescription-details" id="PrescriptionDetails">

                    <h2>Prescription Details</h2>

                    <p>Select a prescription from the table to view its details.</p>

                    <button id="print" type="button" onclick="printPrescription()">
                        Print Prescription
                    </button>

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

    <!-- JavaScript for Prescription -->
    <script>

        function viewPrescription(Prescription)
        {
            let Details = document.getElementById("PrescriptionDetails");

            Details.innerHTML =

                "<h2>Prescription Details</h2>" +

                "<p><strong>Prescription ID:</strong> " +
                escapeHTML(Prescription.id) + "</p>" +

                "<p><strong>Doctor Name:</strong> " +
                escapeHTML(Prescription.doctor) + "</p>" +

                "<p><strong>Department:</strong> " +
                escapeHTML(Prescription.department) + "</p>" +

                "<p><strong>Date:</strong> " +
                escapeHTML(Prescription.date) + "</p>" +

                "<p><strong>Medicine:</strong><br>" +
                escapeHTML(Prescription.medicine).replace(/\n/g, "<br>") + "</p>" +

                "<p><strong>Instructions:</strong><br>" +
                escapeHTML(Prescription.instructions).replace(/\n/g, "<br>") + "</p>" +

                "<button id='print' type='button' onclick='printPrescription()'>" +
                "Print Prescription</button>";
        }

        function escapeHTML(Value)
        {
            return String(Value).replace(/[&<>"']/g, function(Character)
            {
                return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;"
                }[Character];
            });
        }

        function printPrescription()
        {
            window.print();
        }

    </script>

</body>
</html>
