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

$Appointments = $db->getPatientAppointments($PatientID);

$AppointmentCount = count($Appointments);

$UpcomingAppointment = null;

foreach($Appointments as $Appointment)
{
    if($Appointment["appointment_date"] >= date("Y-m-d"))
    {
        $UpcomingAppointment = $Appointment;
        break;
    }
}

?>