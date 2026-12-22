<?php
require_once __DIR__.'/Model/session.php';
require_once __DIR__.'/Model/db.php';

if (empty($_SESSION['admin_id'])) {
    go('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();

    if (isset($_POST['add_doctor'])) {
        $name = trim($_POST['name'] ?? '');
        $department = trim($_POST['department'] ?? '');

        if ($name === '' || $department === '') {
            flash('All fields are required.');
        } elseif (mb_strlen($name) > 100 || mb_strlen($department) > 100) {
            flash('Maximum 100 characters allowed.');
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO doctors (name, department) VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $name, $department);
            $stmt->execute();

            flash('Doctor added successfully.', 'success');
        }
    }

    if (isset($_POST['approve_doctor'])) {
        $id = (int) $_POST['doctor_id'];

        if ($id > 0) {
            $stmt = $conn->prepare(
                "UPDATE doctors SET status = 'Approved' WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            flash('Doctor approved successfully.', 'success');
        }
    }

    go('doctors.php');
}

$result = $conn->query("SELECT * FROM doctors ORDER BY id DESC");

require __DIR__.'/View/doctors.php';
