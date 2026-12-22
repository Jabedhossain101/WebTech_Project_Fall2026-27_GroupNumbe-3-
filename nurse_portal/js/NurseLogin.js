"use strict";

// The script runs after the form is loaded because the script tag uses defer.
const loginForm = document.getElementById("nurseLoginForm");
const emailInput = document.getElementById("LoginEmail");
const passInput = document.getElementById("LoginPass");
const emailError = document.getElementById("loginEmailError");
const passError = document.getElementById("loginPasswordError");
const loginMessage = document.getElementById("loginMessage");
const notice = document.getElementById("registrationNotice");
const loginButton = loginForm.querySelector('input[type="submit"]');
const loginFields = loginForm.querySelector("fieldset");

// Typing never sends the email or password to the server.
emailInput.addEventListener("input", function () {
    emailError.textContent = emailInput.validity.typeMismatch ? "Enter a valid email address." : "";
    loginMessage.textContent = "";
});

passInput.addEventListener("input", function () {
    passError.textContent = "";
    loginMessage.textContent = "";
});

loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    if (loginFields.disabled) return;

    if (notice) notice.hidden = true;
    loginMessage.textContent = "";
    emailError.textContent = "";
    passError.textContent = "";

    if (!emailInput.value.trim() || emailInput.validity.typeMismatch) {
        emailError.textContent = "Enter a valid email address.";
    }
    if (passInput.value === "") {
        passError.textContent = "Enter your password.";
    }
    if (emailError.textContent || passError.textContent) return;

    // Collect the token, email, password and optional remember checkbox first.
    const data = new FormData(loginForm);
    data.append("ajaxLogin", "1");
    loginFields.disabled = true;
    loginButton.value = "Logging in...";

    const xhttp = new XMLHttpRequest();
    // Use the same page so PHP receives the nurse session cookie and form token.
    xhttp.open("POST", "nurse-login.php", true);
    xhttp.responseType = "json";
    xhttp.timeout = 12000;

    xhttp.onload = function () {
        const result = xhttp.response;
        if (!result || typeof result.success !== "boolean") {
            loginMessage.textContent = "Unexpected response. Check the PHP login controller.";
            return;
        }

        if (xhttp.status === 200 && result.success) {
            window.location.replace("nurse-patients.php");
            return;
        }

        emailError.textContent = result.emailError || "";
        passError.textContent = result.passwordError || "";
        loginMessage.textContent = result.message || "";
        if (!emailError.textContent && !passError.textContent && !loginMessage.textContent) {
            loginMessage.textContent = "Login failed. Please try again.";
        }
    };

    xhttp.onerror = xhttp.ontimeout = function () {
        loginMessage.textContent = "Could not reach the server. Please try again.";
    };

    xhttp.onloadend = function () {
        loginFields.disabled = false;
        loginButton.value = "Login";
        if (xhttp.status === 401) {
            passInput.value = "";
            passInput.focus();
        }
    };

    xhttp.send(data);
});
