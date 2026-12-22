<?php require_once __DIR__ ."/../Controller/LoginController.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login</title>
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/login-reg.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h1>Doctor Login</h1>
    <?php if(isset($_GET["registered"])) { ?>
        <p class="success">Registration successful. Please login.</p>
    <?php } ?>
    <form method="post" action="" novalidate>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
        <span class="message"><?php echo $UserNameError; ?></span>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <span class="message"><?php echo $PasswordError; ?></span>
        <p class="remember">
            <input type="checkbox" id="remember" name="remember" <?php if($Remember) echo "checked"; ?>>
            <label for="remember">Remember Me</label>
        </p>
        <p class="message"><?php echo $Message; ?></p>
        <input type="submit" class="btn" value="Login">
    </form>
    <p class="auth-link">Don't have an account? <a href="Registration.php">Register</a></p>
</div>
</body>
</html>
