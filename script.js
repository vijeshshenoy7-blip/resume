$(function () {
    function showError(input, message) {
        input.addClass("invalid");
        input.closest(".field").find(".field-error").text(message);
    }

    function clearError(input) {
        input.removeClass("invalid");
        input.closest(".field").find(".field-error").text("");
    }

    $("#registrationForm").on("submit", function (event) {
        let valid = true;
        const fields = [
            { id: "#full_name", check: v => v.trim().length >= 3, message: "Enter your name (at least 3 characters)." },
            { id: "#email", check: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), message: "Enter a valid email address." },
            { id: "#phone", check: v => /^[0-9]{10}$/.test(v), message: "Enter a 10-digit phone number." },
            { id: "#dob", check: v => v !== "", message: "Choose your date of birth." },
            { id: "#gender", check: v => v !== "", message: "Select your gender." },
            { id: "#course", check: v => v !== "", message: "Select a course." },
            { id: "#address", check: v => v.trim().length >= 5, message: "Enter your address." }
        ];

        fields.forEach(field => {
            const input = $(field.id);
            const value = input.val() || "";
            if (!field.check(value)) {
                showError(input, field.message);
                valid = false;
            } else {
                clearError(input);
            }
        });

        if (!valid) {
            event.preventDefault();
            $(".invalid").first().trigger("focus");
            $(".error-box").stop(true, true).fadeIn(180);
        } else {
            const button = $(this).find('button[type="submit"]');
            button.addClass("is-submitting").text("Submitting application...");
        }
    });

    $("#registrationForm input, #registrationForm select, #registrationForm textarea").on("input change", function () {
        clearError($(this));
    });
});
