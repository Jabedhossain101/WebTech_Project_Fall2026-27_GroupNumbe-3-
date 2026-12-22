// AJAX 2: page reload chara patient search
function searchPatient() {
    let search = document.getElementById("search").value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/PatientController.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (xhr.status == 200) {
            document.getElementById("patientRows").innerHTML = xhr.responseText;
        } else {
            alert("Please login again");
        }
    };

    xhr.send("ajax=1&search=" + encodeURIComponent(search));
}
