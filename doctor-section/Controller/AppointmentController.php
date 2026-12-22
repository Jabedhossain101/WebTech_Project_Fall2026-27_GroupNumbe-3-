<?php
require_once __DIR__ ."/CheckLogin.php";
require_once __DIR__ ."/../Model/db.php";

function validateStatus(string $Status): string
{
    if($Status != "Confirmed" && $Status != "Cancelled")
        {
            return "Invalid Status";
        }
    return "";
}

$db = new Database();

// AJAX: Confirm / Cancel button
if(isset($_POST["ajax"]))
    {
        $Id = (int) ($_POST["id"] ?? 0);
        $Status = $_POST["status"] ?? "";

        if($Id > 0 && validateStatus($Status) == "" && $db->updateStatus($Id, $Status))
            {
                echo $Status;
            }
        else
            {
                echo "Failed";
            }
        exit();
    }

$Appointments = $db->getAppointments();
