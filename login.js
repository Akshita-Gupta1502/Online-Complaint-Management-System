function loginUser() {

    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "login.php", true);

    xhr.onload = function () {
        let response = this.responseText.trim();

        if (response === "success") {
            window.location.href = "redirect.php";
        }
        else if (response === "invalid") {
            alert("Invalid email or password!");
        }
        else {
            alert("Server error. Try again.");
        }
    };

    let formData = new FormData();
    formData.append("email", email);
    formData.append("password", password);

    xhr.send(formData);
}