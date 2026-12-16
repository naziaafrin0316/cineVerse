
document.getElementById("staffForm").addEventListener("submit", function(event) {

    let name = document.getElementById("name").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let password = document.getElementById("password").value;

    let gender = document.querySelector('input[name="gender"]:checked');

    if (name.length < 2) {
        alert("Name must contain at least 2 characters.");
        event.preventDefault();
        return;
    }

    let phonePattern = /^01[3-9][0-9]{8}$/;

    if (!phonePattern.test(phone)) {
        alert("Enter a valid 11-digit Bangladesh phone number.");
        event.preventDefault();
        return;
    }

    if (!gender) {
        alert("Please select your gender.");
        event.preventDefault();
        return;
    }

    if (password.length < 6) {
        alert("Password must contain at least 6 characters.");
        event.preventDefault();
        return;
    }

});
