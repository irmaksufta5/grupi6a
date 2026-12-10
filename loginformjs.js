function validateForm() {
    var username = document.getElementById("Username").value;
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("password2").value;

    var usernameError = document.getElementById("usernameError");
    var passwordError = document.getElementById("passwordError");
    var password2Error = document.getElementById("password2Error");

    
    usernameError.innerText = "";
    passwordError.innerText = "";
    password2Error.innerText = "";

    if (username.trim() === "") {
        usernameError.innerText = "Username is required.";
        return false;
    }

   
    if (password.trim() === "") {
        passwordError.innerText = "Password is required.";
        return false;
    }

   
    if (confirmPassword.trim() === "") {
        password2Error.innerText = "Confirm Password is required.";
        return false;
    }

  
    if (password !== confirmPassword) {
        password2Error.innerText = "Passwords do not match.";
        return false;
    }

   
    if (password.length < 6) {
        passwordError.innerText = "Password must be at least 6 characters.";
        return false;
    }
    return true;
}

function showSuccessMessage() {

    document.getElementById("form").style.display = "none";
    
    var successMessage = document.getElementById("successMessage");
    successMessage.style.display = "block";
    

    document.getElementById("animatedImage").classList.add("animate");
}

var activeForm = 'register'; 

function toggleForm() {
    if (activeForm === 'register') {
        document.getElementById('registerForm').style.display = 'none';
        document.getElementById('loginForm').style.display = 'block';
        activeForm = 'login';
    } else {
        document.getElementById('registerForm').style.display = 'block';
        document.getElementById('loginForm').style.display = 'none';
        activeForm = 'register';
    }
}

function validateForm(formType) {
    var username, password, confirmPassword, usernameError, passwordError, password2Error;

    if (formType === 'register') {
        username = document.getElementById("Username").value;
        password = document.getElementById("password").value;
        confirmPassword = document.getElementById("password2").value;

        usernameError = document.getElementById("usernameError");
        passwordError = document.getElementById("passwordError");
        password2Error = document.getElementById("password2Error");
    } 
