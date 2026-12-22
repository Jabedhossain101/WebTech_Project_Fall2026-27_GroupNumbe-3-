// AJAX 1: username likhar sathe sathe check
function checkUser() {
    let username = document.getElementById("username").value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/RegistrationController.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (xhr.status == 200) {
            document.getElementById("userMessage").innerHTML = xhr.responseText;
        }
    };

    xhr.send("checkUser=1&username=" + encodeURIComponent(username));
}
