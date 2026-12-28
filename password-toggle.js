document.querySelectorAll("[data-password-toggle]").forEach((button) => {
    const input = document.getElementById(button.getAttribute("aria-controls"));
    const label = button.querySelector(".visually-hidden");
    const slash = button.querySelector(".password-slash");

    if (!input) {
        return;
    }

    button.addEventListener("click", () => {
        const showPassword = input.type === "password";
        const accessibleLabel = showPassword ? "Hide password" : "Show password";

        input.type = showPassword ? "text" : "password";
        button.setAttribute("aria-label", accessibleLabel);
        button.setAttribute("aria-pressed", String(showPassword));

        if (label) {
            label.textContent = accessibleLabel;
        }

        if (slash) {
            slash.hidden = showPassword;
        }
    });
});
