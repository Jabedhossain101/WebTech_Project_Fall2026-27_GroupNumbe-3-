// AJAX 3: page reload chara Confirm / Cancel
function changeStatus(id, status) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/AppointmentController.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (xhr.status != 200) {
            alert("Please login again");
        } else if (xhr.responseText == "Failed") {
            document.getElementById("message").innerHTML = "Could not update status";
        } else {
            document.getElementById("status" + id).innerHTML = xhr.responseText;
            document.getElementById("action" + id).innerHTML = "No action";
        }
    };

    xhr.send("ajax=1&id=" + id + "&status=" + status);
}
