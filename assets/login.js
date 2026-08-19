// ==============================
// SHOW / HIDE PASSWORD
// ==============================

const password = document.getElementById("password");
const toggle = document.getElementById("togglePassword");

if (toggle && password) {

    toggle.addEventListener("click", function () {

        if (password.type === "password") {

            password.type = "text";
            toggle.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';

        } else {

            password.type = "password";
            toggle.innerHTML = '<i class="fa-solid fa-eye"></i>';

        }

    });

}

// ==============================
// INPUT ANIMATION
// ==============================

const inputs = document.querySelectorAll(".input-box input");

inputs.forEach(input => {

    input.addEventListener("focus", function () {

        this.parentElement.style.transform = "scale(1.03)";
        this.parentElement.style.transition = ".3s";

    });

    input.addEventListener("blur", function () {

        this.parentElement.style.transform = "scale(1)";

    });

});

// ==============================
// BUTTON RIPPLE EFFECT
// ==============================

const loginBtn = document.querySelector(".login-btn");

if (loginBtn) {

    loginBtn.addEventListener("mouseenter", function () {

        this.style.boxShadow = "0 0 30px rgba(229,9,20,.8)";

    });

    loginBtn.addEventListener("mouseleave", function () {

        this.style.boxShadow = "none";

    });

}

// ==============================
// SOCIAL ICON ANIMATION
// ==============================

const socialIcons = document.querySelectorAll(".social-login a");

socialIcons.forEach(icon => {

    icon.addEventListener("mouseenter", function () {

        this.style.transform = "translateY(-8px) rotate(8deg)";

    });

    icon.addEventListener("mouseleave", function () {

        this.style.transform = "translateY(0) rotate(0deg)";

    });

});

// ==============================
// PAGE LOAD ANIMATION
// ==============================

window.addEventListener("load", function () {

    document.body.style.opacity = "1";

});

// ==============================
// SIMPLE FORM VALIDATION
// ==============================

const form = document.querySelector("form");

if (form) {

    form.addEventListener("submit", function (e) {

        const email = document.querySelector("input[name='email']").value.trim();
        const pass = document.querySelector("input[name='password']").value.trim();

        if (email === "" || pass === "") {

            e.preventDefault();
            alert("Please fill in all fields.");

        }

    });

}

// ==============================
// FLOATING ICONS
// ==============================

const movieIcons = document.querySelectorAll(".movie-icons i");

movieIcons.forEach((icon, index) => {

    setInterval(() => {

        icon.style.transform =
            `translateY(${Math.sin(Date.now()/400 + index)*8}px)`;

    }, 30);

});