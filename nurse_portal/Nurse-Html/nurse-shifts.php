<?php
require_once __DIR__ . "/../Controller/ShiftController.php";
$token = nurseHtml(nurseFormToken());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shift Scheduling | Nurse Portal</title>
    <link rel="stylesheet" href="../Nurse-CSS/style.css">
    <link rel="stylesheet" href="../Nurse-CSS/shifts.css">
    <script src="../js/shifts.js?v=2" defer></script>
</head>
<body class="dashboard-page shift-page">
    <header class="header">
        <h1>Nurse Portal</h1>
        <h3>Shift Scheduling</h3>
    </header>
    <nav class="topnav" aria-label="Nurse portal">
        <a href="nurse-patients.php">Patient Management</a>
        <a href="nurse-medicines.php">Medicine Management</a>
        <a href="nurse-shifts.php" aria-current="page">Shift Scheduling</a>
    </nav>

    <main>
        <noscript>Enable JavaScript to manage shifts.</noscript>
        <div class="shift-layout">
            <section class="shift-panel" aria-labelledby="formTitle">
                <h2 id="formTitle">Schedule a shift</h2>
                <form id="shiftForm" method="post" action="nurse-shifts.php">
                    <input type="hidden" name="form_token" value="<?= $token ?>">
                    <fieldset id="shiftFields" disabled>
                        <legend class="sr-only">Shift details</legend>
                        <label for="ShiftDate">Date</label>
                        <input type="date" id="ShiftDate" name="ShiftDate" required
                               min="1000-01-01" max="9999-12-31">

                        <fieldset class="shift-choices">
                            <legend>Shift</legend>
                            <?php foreach ($shiftTypes as $type): ?>
                                <label>
                                    <input type="radio" name="ShiftType" required value="<?= nurseHtml($type) ?>">
                                    <?= nurseHtml($type) ?>
                                </label>
                            <?php endforeach; ?>
                        </fieldset>

                        <label for="ShiftWard">Ward</label>
                        <select id="ShiftWard" name="ShiftWard" required>
                            <option value="">Select a ward</option>
                            <?php foreach ($shiftWards as $ward): ?>
                                <option value="<?= nurseHtml($ward) ?>"><?= nurseHtml($ward) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label for="ShiftNotes">Notes <span>(optional)</span></label>
                        <textarea id="ShiftNotes" name="ShiftNotes" maxlength="500" rows="3"
                                  placeholder="Add a reminder for this shift"></textarea>
                        <div class="form-actions">
                            <button type="submit" id="saveShift">Schedule Shift</button>
                            <button type="button" class="secondary" id="clearShift">Reset</button>
                        </div>
                    </fieldset>
                </form>
            </section>

            <section class="shift-panel" aria-labelledby="listTitle">
                <div class="shift-heading">
                    <h2 id="listTitle">My shifts <span id="shiftCount"></span></h2>
                    <button type="button" class="secondary" id="reloadShifts">Refresh</button>
                </div>
                <p id="shiftStatus" role="status" aria-live="polite"></p>
                <p id="emptyShifts" hidden>No shifts yet. Schedule your first shift using the form.</p>
                <ul id="shiftList" aria-label="Your scheduled shifts"></ul>
            </section>
        </div>
    </main>
    <div class="logout-wrap">
        <form method="post" action="nurse-logout.php">
            <input type="hidden" name="form_token" value="<?= $token ?>">
            <button class="logout-button" type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
