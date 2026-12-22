
<?php

session_start();

if(empty($_SESSION["patient_logged_in"]))
{
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../Model/db.php";

$db = new Database();

$PatientID = (int)$_SESSION["patient_id"];

$Message = "";

// Cancel Appointment
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["CancelAppointment"]))
{
    $AppointmentID = trim($_POST["AppointmentID"] ?? "");

    if(ctype_digit($AppointmentID) && (int)$AppointmentID > 0)
    {
        $success = $db->cancelAppointment(
            (int)$AppointmentID,
            $PatientID
        );

        if($success)
        {
            $_SESSION["appointment_message"] = "Appointment Successfully Cancelled!";
        }
        else
        {
            $_SESSION["appointment_message"] = "Appointment Could Not Be Cancelled!";
        }
    }
    else
    {
        $_SESSION["appointment_message"] = "Invalid Appointment ID!";
    }

    header("Location: my-appointments.php");
    exit();
}

// Show Message
if(isset($_SESSION["appointment_message"]))
{
    $Message = $_SESSION["appointment_message"];
    unset($_SESSION["appointment_message"]);
}

// Get Patient Appointments
$Appointments = $db->getPatientAppointments($PatientID);

?>
