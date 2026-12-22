<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/doctors.css">
</head>

<body>

    <div class="layout">

        <aside class="sidebar">
            <h2>HMS Admin</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="doctors.php" class="active">Doctors</a>
            <a href="patients.php">Patients</a>
            <a href="appointments.php">Appointments</a>
            <a href="billing.php">Billing</a>
            <a href="settings.php">Settings</a>
        </aside>

        <main class="main">

            <div class="topbar">

                <span id="adminWelcome">
                    Logged in as <?= e($_SESSION['name']) ?>
                    (<?= e($_SESSION['email']) ?>)
                </span>

                <form method="post" action="Controller/Logout.php">
                    <input type="hidden" name="csrf" value="<?= e(token()) ?>">
                    <button class="danger">Logout</button>
                </form>

            </div>

            <div class="card">

                <h3>Add Doctor</h3>

                <form method="post" class="form-grid">

                    <input type="hidden" name="csrf" value="<?= e(token()) ?>">

                    <input
                        type="text"
                        name="name"
                        placeholder="Doctor Name"
                        maxlength="100"
                        required
                    >

                    <input
                        type="text"
                        name="department"
                        placeholder="Department"
                        maxlength="100"
                        required
                    >

                    <button type="submit" name="add_doctor">
                        Add Doctor
                    </button>

                </form>

                <?php showFlash(); ?>

            </div>

            <div class="card">

                <h3>Doctors List</h3>

                <table>

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($result->num_rows > 0): ?>

                            <?php while ($doctor = $result->fetch_assoc()): ?>

                                <tr>

                                    <td><?= e($doctor['name']) ?></td>

                                    <td><?= e($doctor['department']) ?></td>

                                    <td>
                                        <span class="badge">
                                            <?= e($doctor['status']) ?>
                                        </span>
                                    </td>

                                    <td>

                                        <?php if ($doctor['status'] === 'Pending'): ?>

                                            <form method="post">

                                                <input type="hidden" name="csrf"
                                                    value="<?= e(token()) ?>">

                                                <input type="hidden" name="doctor_id"
                                                    value="<?= (int) $doctor['id'] ?>">

                                                <button type="submit" name="approve_doctor">
                                                    Approve
                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <span style="color: green; font-weight: 600;">
                                                Approved
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" style="text-align: center;">
                                    No doctors found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </main>

    </div>

</body>

</html>