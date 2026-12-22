<?php

require_once __DIR__ . "/../Controller/session.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !nurseFormIsValid()) {
    header("Location: nurse-login.php");
    exit;
}

$_SESSION = [];
$nurseCookieOptions["expires"] = time() - 3600;
setcookie(session_name(), "", $nurseCookieOptions);
session_destroy();

header("Location: nurse-login.php", true, 303);
exit;
