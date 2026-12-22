
<?php

session_start();

if(empty($_SESSION["patient_logged_in"]))
{
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../Model/db.php";

$db = new Database();

// Get Patient ID from Session
$PatientID = (int)$_SESSION["patient_id"];

// Get Patient Information from Database
$Patient = $db->getPatientProfile($PatientID);

if(!$Patient)
{
    die("Patient Information Not Found");
}

$PatientName = $Patient["patient_name"];
$PatientAge = $Patient["age"];

$BloodGroup = "";
$Doctor = "";
$Department = "";
$AppointmentDate = "";
$AppointmentTime = "";
$Reason = "";

$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $BloodGroup = trim($_POST["BloodGroup"] ?? "");
    $Doctor = trim($_POST["Doctor"] ?? "");
    $Department = trim($_POST["Department"] ?? "");
    $AppointmentDate = trim($_POST["AppointmentDate"] ?? "");
    $AppointmentTime = trim($_POST["AppointmentTime"] ?? "");
    $Reason = trim($_POST["Reason"] ?? "");

    if($BloodGroup == "" || $Doctor == "" ||
       $Department == "" || $AppointmentDate == "" ||
       $AppointmentTime == "" || $Reason == "")
    {
        $Message = "All Fields Are Required";
    }
    else
    {
        $success = $db->createAppointment(
            $PatientID,
            $PatientName,
            (int)$PatientAge,
            $BloodGroup,
            $Doctor,
            $Department,
            $AppointmentDate,
            $AppointmentTime,
            $Reason
        );

        if($success)
        {
            $Message = "Appointment Successfully Booked!";

            $BloodGroup = "";
            $Doctor = "";
            $Department = "";
            $AppointmentDate = "";
            $AppointmentTime = "";
            $Reason = "";
        }
        else
        {
            $Message = "Appointment Booking Failed";
        }
    }
}

?>
