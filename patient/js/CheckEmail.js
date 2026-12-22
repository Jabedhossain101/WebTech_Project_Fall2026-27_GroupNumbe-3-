function CheckPhone()
{
    let PatientPhone = document.getElementById("PatientPhone").value;

    let response = document.getElementById("PhoneResponse");

    // Empty Phone Check
    if(PatientPhone == "")
    {
        response.innerHTML = "";
        return;
    }

    // Create AJAX Request
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;

            if(this.responseText == "Phone Number Available")
            {
                response.style.color = "green";
            }
            else
            {
                response.style.color = "red";
            }
        }
    };

    // Send Request to Controller
    xhttp.open(
        "POST",
        "../../Controller/RegistrationController.php",
        true
    );

    xhttp.setRequestHeader(
        "Content-Type",
        "application/x-www-form-urlencoded"
    );

    xhttp.send(
        "checkPhone=1&PatientPhone=" + encodeURIComponent(PatientPhone)
    );
}