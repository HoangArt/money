const toggleBtn = document.getElementById("themeToggle");
const icon = toggleBtn.querySelector("i");

const currentTheme = localStorage.getItem("theme") || "dark";
document.documentElement.setAttribute("data-theme", currentTheme);
updateIcon(currentTheme);

toggleBtn.addEventListener("click", () => {
    const theme =
        document.documentElement.getAttribute("data-theme") === "dark"
            ? "light"
            : "dark";

    document.documentElement.setAttribute("data-theme", theme);
    localStorage.setItem("theme", theme);
    updateIcon(theme);

    updateCharts(theme);
});

function updateIcon(theme) {
    icon.className = theme === "dark" ? "bi bi-sun" : "bi bi-moon";
}