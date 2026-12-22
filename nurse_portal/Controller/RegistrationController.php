<?php

require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../Model/db.php";

// Handle the AJAX request before normal registration.
if ($_SERVER["REQUEST_METHOD"] === "POST" && nursePost("checkNurseId") === "1") {
    header("Content-Type: application/json; charset=utf-8");
    header("Cache-Control: no-store");

    $nurseId = trim(nursePost("NurseId"));
    $available = false;

    if (!nurseFormIsValid()) {
        http_response_code(403);
        $message = "Form expired. Please refresh the page.";
    } elseif (!preg_match('/\A[a-zA-Z0-9_-]{4,30}\z/', $nurseId)) {
        http_response_code(422);
        $message = "Use 4 to 30 letters, numbers, hyphens or underscores.";
    } elseif (!method_exists("NurseDatabase", "nurseIdExists")) {
        http_response_code(500);
        $message = "Nurse ID check is missing in Model/db.php.";
    } else {
        try {
            $database = new NurseDatabase();
            $available = !$database->nurseIdExists($nurseId);
            $message = $available ? "Nurse ID is available." : "Nurse ID already exists.";
        } catch (mysqli_sql_exception $error) {
            http_response_code(500);
            error_log("Nurse ID check failed. MySQL error code " . $error->getCode());
            $message = "Database error. Please try again.";
        }
    }

    echo json_encode(["available" => $available, "message" => $message]);
    exit;
}

$name = "";
$nurseId = "";
$email = "";
$nameError = "";
$nurseIdError = "";
$emailError = "";
$passwordError = "";
$registrationError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim(nursePost("NurseName"));
    $nurseId = trim(nursePost("NurseId"));
    $email = strtolower(trim(nursePost("NurseEmail")));
    $password = nursePost("NursePass");

    if (!preg_match('/\A[^\p{C}]{3,100}\z/u', $name)) {
        $nameError = "Enter a name with 3 to 100 characters.";
    }

    if (!preg_match('/\A[a-zA-Z0-9_-]{4,30}\z/', $nurseId)) {
        $nurseIdError = "Use 4 to 30 letters, numbers, hyphens or underscores.";
    }

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
    }

    if (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $passwordError = "Enter a password between 8 and 72 bytes.";
    } elseif (!preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9\s])/s', $password)) {
        $passwordError = "Use an uppercase letter, a lowercase letter, a number and a symbol.";
    }

    if (!nurseFormIsValid()) {
        $registrationError = "This form expired. Please try again.";
    }

    if ($nameError === "" && $nurseIdError === "" && $emailError === ""
        && $passwordError === "" && $registrationError === "") {
        try {
            $database = new NurseDatabase();
            $database->registerNurse($name, $nurseId, $email, $password);
            $_SESSION["nurse_registered"] = true;

            header("Location: nurse-login.php", true, 303);
            exit;
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() === 1062) {
                $registrationError = "A nurse with this ID or email is already registered.";
            } else {
                error_log("Nurse registration database error: " . $error->getMessage());
                $registrationError = "Could not save the account. Check that MySQL is running and the nurses table is imported.";
            }
        }
    }
}
