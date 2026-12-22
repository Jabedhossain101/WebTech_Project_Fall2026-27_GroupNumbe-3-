<?php

require_once __DIR__ . "/session.php";

if (!isset($_SESSION["nurse_id"])) {
    header("Location: nurse-login.php");
    exit;
}
