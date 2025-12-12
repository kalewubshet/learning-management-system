// ========================
// Password Toggle
// ========================
document.querySelectorAll(".toggle-password").forEach(icon => {
    icon.addEventListener("click", () => {
        let input = icon.previousElementSibling;
        input.type = input.type === "password" ? "text" : "password";
        icon.textContent = input.type === "password" ? "👁️" : "🙈";
    });
});


// ========================
// Login Validation (frontend only)
// ========================
const loginForm = document.querySelector("#login-form");

if (loginForm) {
    loginForm.addEventListener("submit", e => {
        const email = document.getElementById("login-email").value.trim();
        const password = document.getElementById("login-password").value.trim();

        if (email === "" || password === "") {
            alert("Please fill all fields.");
            e.preventDefault();
        }
    });
}


// ========================
// Register Validation (frontend only)
// ========================
const registerForm = document.querySelector("#register-form");

if (registerForm) {
    registerForm.addEventListener("submit", e => {
        const name = document.getElementById("reg-name").value.trim();
        const email = document.getElementById("reg-email").value.trim();
        const pass = document.getElementById("reg-password").value.trim();

        if (name === "" || email === "" || pass === "") {
            alert("Please fill all fields.");
            e.preventDefault();
        }
    });
}
