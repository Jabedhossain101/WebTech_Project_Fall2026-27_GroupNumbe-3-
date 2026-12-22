<?php
// login na kora thakle kono page dekhte parbe na
session_start();

if(empty($_SESSION["loged_in"]))
    {
        // AJAX request hole shudhu error code pathai
        if(isset($_POST["ajax"]))
            {
                http_response_code(401);
                exit();
            }
        header("Location: Login.php");
        exit();
    }
