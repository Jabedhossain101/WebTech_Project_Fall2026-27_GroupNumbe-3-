<?php
require_once __DIR__.'/Model/session.php';
if (empty($_SESSION['admin_id'])) go('login.php');

require __DIR__.'/View/appointments.php';
