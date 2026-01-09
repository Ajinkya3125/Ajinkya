document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");
    const emailInput = document.querySelector("#email");

    form.addEventListener("submit", (event) => {
        // Prevent the form from submitting by default
        event.preventDefault();

        const email = emailInput.value.trim();

        // Simple email validation
        if (!validateEmail(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        // Simulate form submission (replace with actual backend call)
        alert(email);
        emailInput.value = ""; // Clear the input field
    });

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});