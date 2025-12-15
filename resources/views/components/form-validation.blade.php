<script>
// Form Validation Functions
function showError(fieldId, message) {
    const errorElement = document.getElementById(fieldId + "Error");
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.classList.remove("hidden");
    }
    const field = document.getElementById(fieldId);
    if (field) {
        field.classList.add("border-red-500");
    }
}

function hideError(fieldId) {
    const errorElement = document.getElementById(fieldId + "Error");
    if (errorElement) {
        errorElement.classList.add("hidden");
    }
    const field = document.getElementById(fieldId);
    if (field) {
        field.classList.remove("border-red-500");
    }
}

function validateName(name) {
    if (!name.trim()) {
        return "Name is required";
    }
    if (name.trim().length < 2) {
        return "Name must be at least 2 characters long";
    }
    if (!/^[a-zA-Z\s]+$/.test(name)) {
        return "Name can only contain letters and spaces";
    }
    return null;
}

function validateMobile(mobile) {
    if (!mobile.trim()) {
        return "Mobile number is required";
    }
    if (!/^[6-9]\d{9}$/.test(mobile.replace(/[\s-+()]/g, ""))) {
        return "Please enter a valid 10-digit mobile number";
    }
    return null;
}

function validateEmail(email) {
    if (!email.trim()) {
        return "Email is required";
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        return "Please enter a valid email address";
    }
    return null;
}

function handleSubmit(event) {
    event.preventDefault();

    const name = document.getElementById("name").value;
    const mobile = document.getElementById("mobile").value;
    const email = document.getElementById("email").value;
    const message = document.getElementById("message").value;

    let isValid = true;

    // Clear previous errors
    ["name", "mobile", "email", "message"].forEach((field) => hideError(field));

    // Validate name
    const nameError = validateName(name);
    if (nameError) {
        showError("name", nameError);
        isValid = false;
    }

    // Validate mobile
    const mobileError = validateMobile(mobile);
    if (mobileError) {
        showError("mobile", mobileError);
        isValid = false;
    }

    // Validate email
    const emailError = validateEmail(email);
    if (emailError) {
        showError("email", emailError);
        isValid = false;
    }

    if (isValid) {
        alert("Thank you for your message! We will get back to you soon.");
        document.getElementById("contactFormMain").reset();
        goHome();
    }
}

// Real-time validation
document.addEventListener("DOMContentLoaded", function () {
    const nameField = document.getElementById("name");
    const mobileField = document.getElementById("mobile");
    const emailField = document.getElementById("email");

    if (nameField) {
        nameField.addEventListener("blur", function () {
            const error = validateName(this.value);
            if (error) {
                showError("name", error);
            } else {
                hideError("name");
            }
        });
    }

    if (mobileField) {
        mobileField.addEventListener("blur", function () {
            const error = validateMobile(this.value);
            if (error) {
                showError("mobile", error);
            } else {
                hideError("mobile");
            }
        });
    }

    if (emailField) {
        emailField.addEventListener("blur", function () {
            const error = validateEmail(this.value);
            if (error) {
                showError("email", error);
            } else {
                hideError("email");
            }
        });
    }
});
</script>