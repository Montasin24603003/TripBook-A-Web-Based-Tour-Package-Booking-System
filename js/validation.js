// TripBook Client-Side JavaScript Live Validation
(function () {
    "use strict";

    function setMsg(id, text) {
        var el = document.getElementById(id);
        if (el) el.textContent = text;
    }

    // Login Form Live JS Validation
    var loginEmail = document.querySelector("#loginForm #email");
    var loginPass = document.querySelector("#loginForm #password");

    if (loginEmail) {
        loginEmail.addEventListener("input", function () {
            var val = loginEmail.value.trim();
            if (val === "") {
                setMsg("loginEmailError", "Email is required.");
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                setMsg("loginEmailError", "JS Check: Enter a valid email format (e.g., admin@tripbook.com).");
            } else {
                setMsg("loginEmailError", "");
            }
        });
    }

    if (loginPass) {
        loginPass.addEventListener("input", function () {
            var v = loginPass.value;
            if (v.length < 8 || !/[A-Z]/.test(v) || !/[a-z]/.test(v) || !/[0-9]/.test(v)) {
                setMsg("loginPasswordError", "JS Check: 8+ chars with uppercase, lowercase, and a number.");
            } else {
                setMsg("loginPasswordError", "");
            }
        });
    }

    // Admin Registration Live JS Validation
    var regForm = document.getElementById("registrationForm");
    if (regForm) {
        var fields = {
            fullname: function (v) {
                return /^[A-Za-z ]+$/.test(v.trim()) ? "" : "Use letters and spaces only.";
            },
            email: function (v) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? "" : "Enter a valid email address.";
            },
            phone: function (v) {
                return /^01[3-9][0-9]{8}$/.test(v.trim()) ? "" : "Must be 11 digits starting with 013-019.";
            },
            username: function (v) {
                return /^[A-Za-z0-9_.-]{4,20}$/.test(v.trim()) ? "" : "4-20 chars (letters, numbers, . _ -).";
            },
            password: function (v) {
                return (v.length >= 8 && /[A-Z]/.test(v) && /[a-z]/.test(v) && /[0-9]/.test(v))
                    ? ""
                    : "8+ chars with uppercase, lowercase, and a number.";
            },
            confirmPassword: function (v) {
                var pw = document.getElementById("password");
                return (pw && v === pw.value) ? "" : "Passwords do not match.";
            },
            adminid: function (v) {
                return /^ADM-[0-9]{4,6}$/i.test(v.trim()) ? "" : "Format must look like ADM-1001.";
            }
        };

        Object.keys(fields).forEach(function (name) {
            var input = document.getElementById(name);
            if (!input) return;
            input.addEventListener("input", function () {
                setMsg(name + "Error", fields[name](input.value));
            });
        });
    }
})();
