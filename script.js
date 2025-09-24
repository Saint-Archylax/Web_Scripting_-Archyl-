
document.querySelector("form").addEventListener("submit", function(e) {
    let fullname = document.querySelector("input[name='fullname']").value.trim();
    let email = document.querySelector("input[name='email']").value.trim();
    let password = document.querySelector("input[name='password']").value.trim();
    let confirm = document.querySelector("input[name='confirm-password']").value.trim();
    let gender = document.querySelector("input[name='gender']:checked");
    let country = document.querySelector("select[name='countries']").value;

    let errors = [];

    if (fullname === "") {
        errors.push("Full name is required");
    }

    if (email === "" || !/^\S+@\S+\.\S+$/.test(email)) {
        errors.push("Valid email is required");
    }

    if (password.length < 6) {
        errors.push("Password must be at least 6 characters");
    }

    if (password !== confirm) {
        errors.push("Passwords do not match");
    }

    if (!gender) {
        errors.push("Please select gender");
    }

    if (country === "") {
        errors.push("Please select your country");
    }

    if (errors.length > 0) {
        e.preventDefault(); // stop form submission
        alert(errors.join("\n"));
    }
});

