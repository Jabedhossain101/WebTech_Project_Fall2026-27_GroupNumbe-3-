<?php

require_once __DIR__ . "/../Model/db.php";

// Validate Patient Name
function validatePatientName($name)
{
    if(empty($name))
    {
        return "Name is required";
    }
    else if(!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        return "Name can contain only letters and spaces";
    }

    return "";
}

// Validate Patient Age
function validatePatientAge($age)
{
    if(empty($age))
    {
        return "Age is required";
    }
    else if(!is_numeric($age) || $age < 1 || $age > 120)
    {
        return "Enter a valid age";
    }

    return "";
}

// Validate Patient Email
function validatePatientEmail($email)
{
    if(empty($email))
    {
        return "Email is required";
    }
    else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address";
    }

    return "";
}

// Validate Patient Phone
function validatePatientPhone($phone)
{
    if(empty($phone))
    {
        return "Phone Number is required";
    }
    else if(!preg_match("/^01[3-9][0-9]{8}$/", $phone))
    {
        return "Enter a valid Bangladeshi phone number";
    }

    return "";
}

// Validate Patient Gender
function validatePatientGender($gender)
{
    if(empty($gender))
    {
        return "Please select your gender";
    }

    return "";
}

// Validate Patient Password
function validatePatientPassword($password)
{
    if(empty($password))
    {
        return "Password is required";
    }
    else if(strlen($password) < 8)
    {
        return "Password must be at least 8 characters";
    }

    return "";
}

// Validate Confirm Password
function validateConfirmPassword($password, $confirmPassword)
{
    if(empty($confirmPassword))
    {
        return "Please confirm your password";
    }
    else if($password != $confirmPassword)
    {
        return "Passwords do not match";
    }

    return "";
}


// ==================================
// AJAX EMAIL AVAILABILITY CHECK
// ==================================

if(isset($_POST["checkEmail"]))
{
    $PatientEmail = trim($_POST["PatientEmail"] ?? "");

    $EmailError = validatePatientEmail($PatientEmail);

    if($EmailError != "")
    {
        echo $EmailError;
    }
    else
    {
        $db = new Database();

        if($db->emailExist($PatientEmail))
        {
            echo "Email Already Registered";
        }
        else
        {
            echo "Email Available";
        }
    }

    exit();
}


// ==================================
// AJAX PHONE AVAILABILITY CHECK
// ==================================

if(isset($_POST["checkPhone"]))
{
    $PatientPhone = trim($_POST["PatientPhone"] ?? "");

    $PhoneError = validatePatientPhone($PatientPhone);

    if($PhoneError != "")
    {
        echo $PhoneError;
    }
    else
    {
        $db = new Database();

        if($db->phoneExist($PatientPhone))
        {
            echo "Phone Number Already Registered";
        }
        else
        {
            echo "Phone Number Available";
        }
    }

    exit();
}


// ==================================
// VARIABLES
// ==================================

$PatientName = "";
$PatientAge = "";
$PatientEmail = "";
$PatientPhone = "";
$Gender = "";

$PatientNameError = "";
$PatientAgeError = "";
$PatientEmailError = "";
$PatientPhoneError = "";
$GenderError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$Message = "";


// ==================================
// REGISTRATION FORM SUBMISSION
// ==================================

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $PatientName = trim($_POST["PatientName"] ?? "");
    $PatientAge = trim($_POST["PatientAge"] ?? "");
    $PatientEmail = trim($_POST["PatientEmail"] ?? "");
    $PatientPhone = trim($_POST["PatientPhone"] ?? "");
    $Gender = trim($_POST["Gender"] ?? "");

    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";


    // Validation
    $PatientNameError = validatePatientName($PatientName);

    $PatientAgeError = validatePatientAge($PatientAge);

    $PatientEmailError = validatePatientEmail($PatientEmail);

    $PatientPhoneError = validatePatientPhone($PatientPhone);

    $GenderError = validatePatientGender($Gender);

    $PasswordError = validatePatientPassword($Password);

    $ConfirmPasswordError = validateConfirmPassword(
        $Password,
        $ConfirmPassword
    );


    // Check whether validation errors exist
    if(
        $PatientNameError == "" &&
        $PatientAgeError == "" &&
        $PatientEmailError == "" &&
        $PatientPhoneError == "" &&
        $GenderError == "" &&
        $PasswordError == "" &&
        $ConfirmPasswordError == ""
    )
    {
        $db = new Database();

        // Check Duplicate Email or Phone
        if($db->patientExist($PatientEmail, $PatientPhone))
        {
            if($db->emailExist($PatientEmail))
            {
                $PatientEmailError = "Email Already Registered";
            }

            if($db->phoneExist($PatientPhone))
            {
                $PatientPhoneError = "Phone Number Already Registered";
            }
        }
        else
        {
            // Create New Patient
            if($db->createPatient(
                $PatientName,
                (int)$PatientAge,
                $PatientEmail,
                $PatientPhone,
                $Gender,
                $Password
            ))
            {
                $Message = "Registration Successful!";

                // Clear Form Fields
                $PatientName = "";
                $PatientAge = "";
                $PatientEmail = "";
                $PatientPhone = "";
                $Gender = "";
            }
            else
            {
                $Message = "Registration Failed. Please Try Again.";
            }
        }
    }
}

?>