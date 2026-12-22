<?php

require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../Model/db.php";

// JavaScript adds this flag only when the login form is submitted.
$ajaxLogin = $_SERVER["REQUEST_METHOD"] === "POST" && nursePost("ajaxLogin") === "1";

function nurseLoginJson(int $status, array $data): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    header("Cache-Control: no-store");
    echo json_encode($data);
    exit;
}

function nurseLoginSuccess(bool $ajaxLogin): void
{
    if ($ajaxLogin) {
        nurseLoginJson(200, ["success" => true]);
    }

    // A normal form submission still works without JavaScript.
    header("Location: nurse-patients.php", true, 303);
    exit;
}

if (isset($_SESSION["nurse_id"])) {
    nurseLoginSuccess($ajaxLogin);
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
    $status = 422;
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
        $status = 403;
        $loginError = "This form expired. Refresh the page and try again.";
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

                nurseLoginSuccess($ajaxLogin);
            }

            $status = 401;
            $loginError = "Email or password is incorrect.";
        } catch (mysqli_sql_exception $error) {
            $status = 500;
            error_log("Nurse login database error code " . $error->getCode());
            $loginError = "Login is temporarily unavailable. Please try again.";
        }
    }

    // On success we already exited. Only validation or login failures reach here.
    if ($ajaxLogin) {
        nurseLoginJson($status, [
            "success" => false,
            "emailError" => $emailError,
            "passwordError" => $passwordError,
            "message" => $loginError
        ]);
    }
}
