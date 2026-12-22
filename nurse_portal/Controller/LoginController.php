<?php

require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../Model/db.php";

if (isset($_SESSION["nurse_id"])) {
    header("Location: nurse-patients.php");
    exit;
}

$registered = !empty($_SESSION["nurse_registered"]);
unset($_SESSION["nurse_registered"]);

$email = $_COOKIE["remember_nurse_email"] ?? "";
if (!is_string($email) || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = "";
}
$remember = $email !== "";
$emailError = "";
$passwordError = "";
$loginError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim(nursePost("LoginEmail")));
    $password = nursePost("LoginPass");
    $remember = isset($_POST["remember"]);

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
    }

    if ($password === "" || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $passwordError = "Enter your password.";
    }

    if (!nurseFormIsValid()) {
        $loginError = "This form expired. Please try again.";
    }

    if ($emailError === "" && $passwordError === "" && $loginError === "") {
        try {
            $database = new NurseDatabase();
            $nurse = $database->loginNurse($email, $password);

            if ($nurse) {
                session_regenerate_id(true);
                $_SESSION["nurse_id"] = $nurse["id"];
                $_SESSION["nurse_name"] = $nurse["name"];
                unset($_SESSION["nurse_form_token"]);

                // Remember only the email for one hour, as a convenience on the login page.
                $nurseCookieOptions["expires"] = $remember ? time() + 3600 : time() - 3600;
                setcookie("remember_nurse_email", $remember ? $email : "", $nurseCookieOptions);

                header("Location: nurse-patients.php", true, 303);
                exit;
            }

            $loginError = "Email or password is incorrect.";
        } catch (mysqli_sql_exception $error) {
            error_log("Nurse login database error: " . $error->getMessage());
            $loginError = "Could not open the account database. Check that MySQL is running and the nurses table is imported.";
        }
    }
}
