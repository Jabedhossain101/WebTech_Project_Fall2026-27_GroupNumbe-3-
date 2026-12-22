"use strict";

// Load this file with defer so the registration form already exists.
const nurseIdField = document.getElementById("NurseId");
const nurseIdMessage = document.getElementById("nurseIdResponse") ||
    nurseIdField.nextElementSibling;
const formToken = nurseIdField.form.querySelector('input[name="form_token"]');
let checkTimer;
let pendingCheck = null;

function showNurseIdMessage(message, style) {
    nurseIdMessage.textContent = message;
    nurseIdMessage.className = style;
}

function checkNurseId() {
    // Only the latest value should be allowed to update the message.
    clearTimeout(checkTimer);
    if (pendingCheck !== null) {
        pendingCheck.abort();
        pendingCheck = null;
    }

    const id = nurseIdField.value.trim();
    if (id === "") {
        showNurseIdMessage("", "error");
        return;
    }

    if (!/^[a-zA-Z0-9_-]{4,30}$/.test(id)) {
        showNurseIdMessage("Use 4 to 30 letters, numbers, hyphens or underscores.", "error");
        return;
    }

    if (!formToken || !formToken.value) {
        showNurseIdMessage("Missing form token. Refresh the page.", "error");
        return;
    }

    showNurseIdMessage("Checking Nurse ID...", "");
    checkTimer = setTimeout(function () {
        const xhttp = new XMLHttpRequest();
        pendingCheck = xhttp;

        // The registration page includes RegistrationController.php.
        // POST to this page to keep the same PHP session and form token.
        xhttp.open("POST", "nurse-register.php", true);
        xhttp.responseType = "json";
        xhttp.timeout = 8000;

        xhttp.onload = function () {
            if (pendingCheck !== xhttp || nurseIdField.value.trim() !== id) return;
            pendingCheck = null;
            const reply = xhttp.response;

            if (!reply || typeof reply.message !== "string") {
                showNurseIdMessage("Expected JSON. Check RegistrationController.php (HTTP " + xhttp.status + ").", "error");
                return;
            }

            const available = xhttp.status === 200 && reply.available === true;
            showNurseIdMessage(reply.message, available ? "success" : "error");
        };

        xhttp.onerror = xhttp.ontimeout = function () {
            if (pendingCheck !== xhttp) return;
            pendingCheck = null;
            showNurseIdMessage("Could not check the ID. Check the local server and try again.", "error");
        };

        // Send only the three values needed for this check.
        const data = new FormData();
        data.append("checkNurseId", "1");
        data.append("NurseId", id);
        data.append("form_token", formToken.value);
        xhttp.send(data);
    }, 300);
}

nurseIdField.addEventListener("input", checkNurseId);
