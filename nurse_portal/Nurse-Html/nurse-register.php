<?php require_once __DIR__ . "/../Controller/RegistrationController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurse Registration</title>
    <link rel="stylesheet" href="../Nurse-CSS/style.css">
    <script src="../js/CheckNurseId.js" defer></script>
</head>
<body class="auth-page">
    <div class="header">
        <h1>Nurse Registration</h1>
        <h3>Hospital Management System</h3>
    </div>
    <form method="post" novalidate>
        <fieldset aria-label="Nurse Registration">
            <input type="hidden" name="form_token" value="<?= nurseHtml(nurseFormToken()) ?>">
            <table>
                <tr>
                    <td><label for="NurseName">Full Name</label></td>
                    <td>
                        <input type="text" id="NurseName" name="NurseName" autocomplete="name"
                            placeholder="Enter your full name" value="<?= nurseHtml($name) ?>">
                        <div class="error"><?= nurseHtml($nameError) ?></div>
                    </td>
                </tr>
                <tr>
                    <td><label for="NurseId">Nurse ID</label></td>
                    <td>
                        <input type="text" id="NurseId" name="NurseId" aria-describedby="nurseIdResponse"
                            placeholder="Example: NURSE001" value="<?= nurseHtml($nurseId) ?>">
                        <div id="nurseIdResponse" class="error" aria-live="polite"><?= nurseHtml($nurseIdError) ?></div>
                    </td>
                </tr>
                <tr>
                    <td><label for="NurseEmail">Email</label></td>
                    <td>
                        <input type="email" id="NurseEmail" name="NurseEmail" autocomplete="email"
                            placeholder="example@mail.com" value="<?= nurseHtml($email) ?>">
                        <div class="error"><?= nurseHtml($emailError) ?></div>
                    </td>
                </tr>
                <tr>
                    <td><label for="NursePass">Password</label></td>
                    <td>
                        <input type="password" id="NursePass" name="NursePass"
                            autocomplete="new-password" placeholder="At least 8 characters">
                        <div class="error"><?= nurseHtml($passwordError) ?></div>
                    </td>
                </tr>
            </table>
            <?php if ($registrationError !== ""): ?>
                <p class="error" role="alert"><?= nurseHtml($registrationError) ?></p>
            <?php endif; ?>
            <div class="form-actions"><input type="submit" value="Register"></div>
        </fieldset>
    </form>
    <p class="link">Already registered? <a href="nurse-login.php">Login here</a></p>
</body>
</html>
