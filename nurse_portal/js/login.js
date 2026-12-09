console.log("JS Connected");

function validateLoginEmail()
{
    let Email = document.getElementById("LoginEmail").value.trim();
    let RegularExpression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!RegularExpression.test(Email))
    {
        document.getElementById("EmailError").innerHTML = "* Please enter a valid email";
        return false;
    }
    else
    {
        document.getElementById("EmailError").innerHTML = "";
        return true;
    }
}

function validateLoginPassword()
{
    let Password = document.getElementById("LoginPass").value;
    if(Password==="")
    {
        document.getElementById("PassError").innerHTML = "* Please enter the password";
        return false;
    }
    else
    {
        document.getElementById("PassError").innerHTML = "";
        return true;
    }
}

function showResult(success, message)
{
    let Result = document.getElementById("LoginError");
    if(success)
    {
        Result.className = "success";
        Result.innerHTML = message;
    }
    else
    {
        Result.className = "error";
        Result.innerHTML = "Please correct the errors above.";
    }
}

function validateLoginForm()
{
    let validEmail = validateLoginEmail();
    let validPassword = validateLoginPassword();
    let isValid = validEmail && validPassword;

    if(isValid)
    {
        let Email = document.getElementById("LoginEmail").value.trim().toLowerCase();
        showResult(true, "Login details for " + Email + " are valid.");
        window.location.href = "nurse-patients.html";
    }
    else
    {
        showResult(false, "");
    }
    return false;
}
