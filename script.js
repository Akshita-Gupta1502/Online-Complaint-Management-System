let usernameAvailable = true;

/* Password validation */
function validateForm() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirmPassword").value;

    if (password !== confirmPassword) {
        alert("Passwords do not match!");
        return false;
    }

    if (!usernameAvailable) {
        alert("Please choose a different username.");
        return false;
    }

    return true;
}

/* Username availability check */
function checkUsername() {
    let username = document.getElementById("username").value;
    if (username === "") return;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "check_username.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (this.responseText.trim() === "exists") {
            alert("Username already exists!");
            usernameAvailable = false;
            document.getElementById("username").value = "";
        } else {
            usernameAvailable = true;
        }
    };

    xhr.send("username=" + encodeURIComponent(username));
}

/* Submit signup form using AJAX */
function submitForm() {

    if (!validateForm()) return;

    let form = document.getElementById("signupForm");
    let formData = new FormData(form);

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "signup.php", true);

    xhr.onload = function () {
        let response = this.responseText.trim();

        if (response === "success") {
            alert("Account created successfully!");
            window.location.href = "index.html";
        }
        else if (response === "exists") {
            alert("Username already exists!");
        }
        else {
            alert("Something went wrong. Please try again.");
        }
    };

    xhr.send(formData);
}