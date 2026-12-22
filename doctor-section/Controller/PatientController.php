<?php
require_once __DIR__ ."/CheckLogin.php";
require_once __DIR__ ."/../Model/db.php";

function validateSearch(string $Search): string
{
    if(!preg_match("/^[a-zA-Z0-9 .]{0,50}$/", $Search))
        {
            return "Only letters, numbers, spaces or dots allowed";
        }
    return "";
}

// patient der table er row banay
function showRows(array $Patients)
{
    if(count($Patients) == 0)
        {
            echo "<tr><td colspan='5'>No patients found</td></tr>";
        }
    foreach($Patients as $p)
        {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($p["patient_id"]) . "</td>";
            echo "<td>" . htmlspecialchars($p["name"]) . "</td>";
            echo "<td>" . htmlspecialchars($p["age"]) . "</td>";
            echo "<td>" . htmlspecialchars($p["gender"]) . "</td>";
            echo "<td>" . htmlspecialchars($p["phone"]) . "</td>";
            echo "</tr>";
        }
}

$db = new Database();

// AJAX: search box e likhle
if(isset($_POST["ajax"]))
    {
        $Search = trim($_POST["search"] ?? "");
        $SearchError = validateSearch($Search);

        if($SearchError != "")
            {
                echo "<tr><td colspan='5'>" . $SearchError . "</td></tr>";
            }
        else
            {
                showRows($db->searchPatients($Search));
            }
        exit();
    }

$Patients = $db->searchPatients("");
