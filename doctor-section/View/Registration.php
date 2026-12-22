<?php require_once __DIR__ ."/../Controller/RegistrationController.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration</title>
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/login-reg.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h1>Doctor Registration</h1>
    <form method="post" action="" novalidate>
        <label for="Name">Full Name</label>
        <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
        <span class="message"><?php echo $NameError; ?></span>
        <label for="Phone">Phone</label>
        <input type="text" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
        <span class="message"><?php echo $PhoneError; ?></span>
        <label for="Email">Email</label>
        <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
        <span class="message"><?php echo $EmailError; ?></span>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" onkeyup="checkUser()">
        <span class="message" id="userMessage"><?php echo $UserNameError; ?></span>
        <label for="department">Department</label>
        <select id="department" name="department">
            <option value="">Select your department</option>
            <?php foreach($Departments as $d) { ?>
                <option <?php if($Department == $d) echo "selected"; ?>><?php echo $d; ?></option>
            <?php } ?>
        </select>
        <span class="message"><?php echo $DepartmentError; ?></span>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <span class="message"><?php echo $PasswordError; ?></span>
        <input type="submit" class="btn" value="Register">
    </form>
    <p class="auth-link">Already have an account? <a href="Login.php">Login</a></p>
</div>
<script src="../js/register.js"></script>
</body>
</html>
