<?php
require_once __DIR__ . "/../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../CSS/Style.css">
    <title>Patient Registration</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <img src="../../Assets/logo.png" id="logo">
            <h1>Patient Registration</h1>
        </div>

        <div class="topnav">
            <a href="">Home</a>
            <a href="">About</a>
            <a href="">Contact</a>
        </div>

        <form method="post" action="">

            <fieldset>
                <legend>Patient Information</legend>

                <table>

                    <!-- Patient Name -->
                    <tr>
                        <td>
                            <label for="PatientName">Full Name:</label>
                        </td>

                        <td>
                            <input type="text"
                                id="PatientName"
                                name="PatientName"
                                placeholder="Enter Your Full Name"
                                value="<?php echo htmlspecialchars($PatientName); ?>">

                            <p class="error">
                                <?php echo $PatientNameError; ?>
                            </p>
                        </td>
                    </tr>


                    <!-- Patient Age -->
                    <tr>
                        <td>
                            <label for="PatientAge">Age:</label>
                        </td>

                        <td>
                            <input type="number"
                                id="PatientAge"
                                name="PatientAge"
                                placeholder="Enter Your Age"
                                value="<?php echo htmlspecialchars($PatientAge); ?>">

                            <p class="error">
                                <?php echo $PatientAgeError; ?>
                            </p>
                        </td>
                    </tr>


                    <!-- Patient Email -->
                    <tr>
                        <td>
                            <label for="PatientEmail">Email:</label>
                        </td>

                        <td>
                            <input type="text"
                                id="PatientEmail"
                                name="PatientEmail"
                                placeholder="Enter Your Email"
                                value="<?php echo htmlspecialchars($PatientEmail); ?>"
                                oninput="CheckEmail()">

                            <!-- AJAX Email Response -->
                            <p id="EmailResponse"></p>

                            <p class="error">
                                <?php echo $PatientEmailError; ?>
                            </p>
                        </td>
                    </tr>


                    <!-- Patient Phone -->
                    <tr>
                        <td>
                            <label for="PatientPhone">Phone Number:</label>
                        </td>

                        <td>
                            <input type="text"
                                id="PatientPhone"
                                name="PatientPhone"
                                placeholder="Enter Your Phone Number"
                                value="<?php echo htmlspecialchars($PatientPhone); ?>"
                                oninput="CheckPhone()">

                            <!-- AJAX Phone Response -->
                            <p id="PhoneResponse"></p>

                            <p class="error">
                                <?php echo $PatientPhoneError; ?>
                            </p>
                        </td>
                    </tr>


                    <!-- Gender -->
                    <tr>
                        <td>
                            <label for="Gender">Gender:</label>
                        </td>

                        <td>
                            <input type="radio"
                                id="Male"
                                name="Gender"
                                value="Male"
                                <?php if($Gender == "Male") echo "checked"; ?>> Male

                            <input type="radio"
                                id="Female"
                                name="Gender"
                                value="Female"
                                <?php if($Gender == "Female") echo "checked"; ?>> Female

                            <input type="radio"
                                id="Other"
                                name="Gender"
                                value="Other"
                                <?php if($Gender == "Other") echo "checked"; ?>> Other

                            <p class="error">
                                <?php echo $GenderError; ?>
                            </p>
                        </td>
                    </tr>


                    <!-- Password -->
                    <tr>
                        <td>
                            <label for="Password">Password:</label>
                        </td>

                        <td>
                            <input type="password"
                                id="Password"
                                name="Password"
                                placeholder="Create Your Password">

                            <p class="error">
                                <?php echo $PasswordError; ?>
                            </p>
                        </td>
                    </tr>


                    <!-- Confirm Password -->
                    <tr>
                        <td>
                            <label for="ConfirmPassword">Confirm Password:</label>
                        </td>

                        <td>
                            <input type="password"
                                id="ConfirmPassword"
                                name="ConfirmPassword"
                                placeholder="Confirm Your Password">

                            <p class="error">
                                <?php echo $ConfirmPasswordError; ?>
                            </p>
                        </td>
                    </tr>

                </table>

            </fieldset>


            <input type="submit" id="submit" value="Register">

            <p><?php echo $Message; ?></p>

            <p>Already have an account? <a href="login.php">Login</a></p>

            <p><a href="login.php">Back to Home</a></p>

        </form>


        <div class="footer">
            <h5>Medical Service Management System</h5>
            <p>Your Health, Our Priority</p>
            <p>Care for Every Patient, Every Day.</p>
        </div>

    </div>


    <!-- AJAX JavaScript Files -->
    <script src="../../js/CheckEmail.js"></script>
    <script src="../../js/CheckPhone.js"></script>

</body>
</html>