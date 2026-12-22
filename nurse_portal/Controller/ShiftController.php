<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../Model/ShiftModel.php";

// These lists supply the form options and the server-side validation.
$shiftTypes = ["Morning", "Evening", "Night"];
$shiftWards = ["General", "Emergency", "Pediatrics", "Cardiology", "Maternity"];

function shiftReply(int $status, string $message, array $rows = []): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    header("Cache-Control: no-store");
    echo json_encode([
        "success" => $status === 200,
        "message" => $message,
        "shifts" => $rows
    ], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

// GET displays the page. POST is the JSON endpoint on that same page.
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once __DIR__ . "/require-login.php";
    return;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: GET, POST");
    shiftReply(405, "Unsupported request.");
}

// LoginController stores nurses.id in the session. Never take it from the form.
$nurseId = (int) ($_SESSION["nurse_id"] ?? 0);
if ($nurseId < 1) {
    shiftReply(401, "Please log in again.");
}
if (!nurseFormIsValid()) {
    shiftReply(403, "Form expired. Refresh the page and try again.");
}

$action = nursePost("action");
if (!in_array($action, ["list", "create", "update", "delete"], true)) {
    shiftReply(400, "Unknown shift action.");
}

if ($action === "update" || $action === "delete") {
    $shiftId = filter_var(nursePost("shift_id"), FILTER_VALIDATE_INT);
    if ($shiftId === false || $shiftId < 1) {
        shiftReply(422, "Select a valid shift.");
    }
}

if ($action === "create" || $action === "update") {
    $date = trim(nursePost("ShiftDate"));
    $type = nursePost("ShiftType");
    $ward = nursePost("ShiftWard");
    $notes = trim(nursePost("ShiftNotes"));

    if (!preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $date, $parts)
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
        shiftReply(422, "Choose a valid date.");
    }
    if (!in_array($type, $shiftTypes, true) || !in_array($ward, $shiftWards, true)) {
        shiftReply(422, "Choose a valid shift and ward.");
    }
    if (!preg_match('/^.{0,500}$/usD', $notes)) {
        shiftReply(422, "Use up to 500 characters for notes.");
    }
}

try {
    $model = new ShiftModel();
    $message = "";
    if ($action === "create") {
        $model->createShift($nurseId, $date, $type, $ward, $notes);
        $message = "Shift scheduled.";
    } elseif ($action === "update") {
        if (!$model->updateShift($nurseId, $shiftId, $date, $type, $ward, $notes)) {
            shiftReply(404, "Shift unavailable. Refresh your list.");
        }
        $message = "Shift updated.";
    } elseif ($action === "delete") {
        if (!$model->cancelShift($nurseId, $shiftId)) {
            shiftReply(404, "Shift unavailable. Refresh your list.");
        }
        $message = "Shift cancelled.";
    }

    // The browser receives only this nurse's rows, including the latest changes.
    shiftReply(200, $message, $model->myShifts($nurseId));
} catch (mysqli_sql_exception $error) {
    $code = (int) $error->getCode();
    if ($code === 1062) {
        shiftReply(409, "You already have this shift on that date. Edit the existing shift.");
    }
    if ($code === 1146 || $code === 1054) {
        shiftReply(500, "Shift table setup is incomplete. Import Model/shifts.sql.");
    }
    error_log("Nurse shift database error code " . $code);
    shiftReply(500, "Could not access shifts. Check MySQL and refresh the list.");
}
