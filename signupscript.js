document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("signupForm");
    const message = document.querySelector(".message");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const name = document.getElementById("signupName").value.trim();
        const email = document.getElementById("signupEmail").value.trim();
        const password = document.getElementById("signupPassword").value.trim();
        const confirmPassword = document.getElementById("signupConfirmPassword").value.trim();

        if (!name || !email || !password || !confirmPassword) {
            message.innerHTML = "<p class='error'>Please fill all fields.</p>";
            return;
        }

        if (password !== confirmPassword) {
            message.innerHTML = "<p class='error'>Passwords do not match.</p>";
            return;
        }

        // Demo success (replace with backend API later)
        message.innerHTML = "<p class='success'>Signup successful!</p>";
        form.reset();
    });

});