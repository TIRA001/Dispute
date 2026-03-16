document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("loginForm");
    const message = document.querySelector(".message");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const email = document.getElementById("loginEmail").value.trim();
        const password = document.getElementById("loginPassword").value.trim();

        if (!email || !password) {
            message.innerHTML = "<p class='error'>Please fill all fields.</p>";
            return;
        }

        // Demo success (replace with backend API later)
        message.innerHTML = "<p class='success'>Login successful!</p>";
        form.reset();
    });

});