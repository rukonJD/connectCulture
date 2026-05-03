function setError(id, message) {
    document.getElementById(id).innerText = message;
}

function clearErrors() {
    let errors = document.querySelectorAll(".error");
    errors.forEach(error => error.innerText = "");
}

function validateForm() {
    clearErrors();

    let isValid = true;

    let name = document.getElementById("full_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;
    let phone = document.getElementById("phone").value.trim();
    let area = document.getElementById("area").value;
    let postal = document.getElementById("postal_code").value.trim();

    // Name
    if (name === "") {
        setError("nameError", "Full name is required");
        isValid = false;
    }

    // Email
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        setError("emailError", "Email is required");
        isValid = false;
    } else if (!emailPattern.test(email)) {
        setError("emailError", "Invalid email format");
        isValid = false;
    }

    // Password
    if (password === "") {
        setError("passwordError", "Password is required");
        isValid = false;
    } else if (password.length <= 6) {
        setError("passwordError", "Minimum 6 characters required");
        isValid = false;
    }

    // Confirm Password
    if (confirmPassword === "") {
        setError("confirmError", "Please confirm password");
        isValid = false;
    } else if (password !== confirmPassword) {
        setError("confirmError", "Passwords do not match");
        isValid = false;
    }

    // Phone
    let phonePattern = /^[0-9+\-\s]{7,20}$/;
    if (phone !== "" && !phonePattern.test(phone)) {
        setError("phoneError", "Invalid phone number");
        isValid = false;
    }

    // Area
    if (area === "") {
        setError("areaError", "Please select an area");
        isValid = false;
    }

    // Postal Code
    let postalPattern = /^[A-Za-z0-9 ]+$/;
    if (postal !== "" && !postalPattern.test(postal)) {
        setError("postalError", "Invalid postal code");
        isValid = false;
    }

    return isValid;
}