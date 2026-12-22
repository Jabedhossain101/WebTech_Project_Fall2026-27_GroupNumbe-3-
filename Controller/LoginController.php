
<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

// Already logged in
if(!empty($_SESSION["patient_logged_in"]))
{
   
    header("Location: dashboard.php");
    exit();
}

// Email Validation
function validatePatientLoginEmail(string $PatientEmail): string
{
    if($PatientEmail == "")
    {
        return "Email Is Required";
    }

    if(!filter_var($PatientEmail, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address";
    }

    return "";
}

// Password Validation
function validatePatientLoginPassword(string $Password): string
{
    if($Password == "")
    {
        return "Password Is Required";
    }

    return "";
}


// Variables
$PatientEmail = "";
$Password = "";

$PatientEmailError = "";
$PasswordError = "";

$Message = "";
$Remember = false;


// Form Submission
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $PatientEmail = trim($_POST["PatientEmail"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $Remember = isset($_POST["Remember"]);

    // Validation
    $PatientEmailError = validatePatientLoginEmail($PatientEmail);
    $PasswordError = validatePatientLoginPassword($Password);

    if($PatientEmailError == "" && $PasswordError == "")
    {
        $db = new Database();

        $patient = $db->loginPatient($PatientEmail, $Password);

        if($patient)
        {
            session_regenerate_id(true);

            $_SESSION["patient_logged_in"] = true;
            $_SESSION["patient_id"] = $patient["id"];
            $_SESSION["patient_name"] = $patient["patient_name"];
            $_SESSION["patient_email"] = $patient["email"];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $Message = "Invalid Email or Password";
        }
    }
}
?>
