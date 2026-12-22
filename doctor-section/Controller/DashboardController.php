<?php
require_once __DIR__ ."/CheckLogin.php";
require_once __DIR__ ."/../Model/db.php";

$db = new Database();
$TotalAppointments = $db->countAppointments();
$TotalPatients = $db->countPatients();
$TotalPending = $db->countPending();
$Recent = $db->recentAppointments();
