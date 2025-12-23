document.addEventListener("DOMContentLoaded", function () {
    let authBtn = document.getElementById("authBtn");

    function updateButton() {
        let loggedIn = localStorage.getItem("loggedIn");

        if (loggedIn === "true") {
            authBtn.textContent = "Sign out";
            authBtn.href = "logout.php"; // now points to logout.php
            // Remove onclick because logout.php handles everything
            authBtn.onclick = null;
        } else {
            authBtn.textContent = "Sign in";
            authBtn.href = "login.html";
        }
    }

    updateButton();
});
