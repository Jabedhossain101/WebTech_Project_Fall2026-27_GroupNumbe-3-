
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

$Prescriptions = $db->getPatientPrescriptions($PatientID);

?>
