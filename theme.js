
(() => {
    const STORAGE_KEY = "mobilecare-theme";

    function applyTheme(theme) {
        document.documentElement.setAttribute("data-theme", theme);
        localStorage.setItem(STORAGE_KEY, theme);

        const toggle = document.getElementById("themeToggle");

        if (toggle) {
            toggle.textContent =
                theme === "dark" ? "☀ Light Mode" : "☾ Dark Mode";

            toggle.setAttribute(
                "aria-label",
                theme === "dark"
                    ? "Switch to light mode"
                    : "Switch to dark mode"
            );
        }
    }

    function initializeTheme() {
        const savedTheme = localStorage.getItem(STORAGE_KEY);
        applyTheme(savedTheme === "light" ? "light" : "dark");

        // Find the existing navigation bar.
        const navbar = document.querySelector(
            "header nav, nav, .navbar, .navigation"
        );

        if (!navbar) {
            console.error(
                "MobileCare Pro: Navbar not found. Check your navbar HTML."
            );
            return;
        }

        let toggle = document.getElementById("themeToggle");

        // Remove the old fixed-position toggle, if it exists.
        if (toggle) {
            toggle.remove();
        }

        toggle = document.createElement("button");
        toggle.id = "themeToggle";
        toggle.type = "button";
        toggle.className = "theme-toggle";
        toggle.addEventListener("click", () => {
            const current =
                document.documentElement.getAttribute("data-theme");

            applyTheme(current === "dark" ? "light" : "dark");
        });

        navbar.appendChild(toggle);
        applyTheme(savedTheme === "light" ? "light" : "dark");
    }

    // Apply the saved theme early to reduce colour flicker.
    const initialTheme = localStorage.getItem(STORAGE_KEY);
    document.documentElement.setAttribute(
        "data-theme",
        initialTheme === "light" ? "light" : "dark"
    );

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeTheme);
    } else {
        initializeTheme();
    }
})();

