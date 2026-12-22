<?php require_once __DIR__ . "/../Controller/LoginController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurse Login</title>
    <link rel="stylesheet" href="../Nurse-CSS/style.css">
    <script src="../js/NurseLogin.js" defer></script>
</head>
<body class="auth-page">
    <div class="header">
        <h1>Nurse Login</h1>
        <h3>Hospital Management System</h3>
    </div>
    <form id="nurseLoginForm" method="post" novalidate>
        <fieldset aria-label="Nurse Login">
            <input type="hidden" name="form_token" value="<?= nurseHtml(nurseFormToken()) ?>">
            <?php if ($registered): ?>
                <p id="registrationNotice" class="success" role="status">Registration complete. You can now log in.</p>
            <?php endif; ?>
            <table>
                <tr>
                    <td><label for="LoginEmail">Email</label></td>
                    <td>
                        <input type="email" id="LoginEmail" name="LoginEmail" autocomplete="username" aria-describedby="loginEmailError"
                            placeholder="example@mail.com" value="<?= nurseHtml($email) ?>">
                        <div id="loginEmailError" class="error" aria-live="polite"><?= nurseHtml($emailError) ?></div>
                    </td>
                </tr>
                <tr>
                    <td><label for="LoginPass">Password</label></td>
                    <td>
                        <input type="password" id="LoginPass" name="LoginPass"
                            autocomplete="current-password" aria-describedby="loginPasswordError" placeholder="Enter your password">
                        <div id="loginPasswordError" class="error" aria-live="polite"><?= nurseHtml($passwordError) ?></div>
                    </td>
                </tr>
            </table>
            <p>
                <label><input type="checkbox" name="remember" <?= $remember ? "checked" : "" ?>>
                    Remember my email</label>
            </p>
            <div id="loginMessage" class="error" role="alert"><?= nurseHtml($loginError) ?></div>
            <div class="form-actions"><input type="submit" value="Login"></div>
        </fieldset>
    </form>
    <p class="link">New nurse? <a href="nurse-register.php">Register here</a></p>
</body>
</html>
