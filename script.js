document.addEventListener("DOMContentLoaded", () => {
  // Validate the employee form only when it exists on the current page.
  const form = document.getElementById("employeeForm");
  if (form) {
    form.addEventListener("submit", (event) => {
      const fullName = document.getElementById("full_name")?.value.trim() || "";
      const email = document.getElementById("email")?.value.trim() || "";
      const salary = Number(document.getElementById("salary")?.value);
      const phone = document.getElementById("phone")?.value.trim() || "";
      const errors = [];

      if (!fullName) errors.push("Full name is required.");
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Enter a valid email address.");
      if (!Number.isFinite(salary) || salary <= 0) errors.push("Salary must be a positive number.");
      if (!/^\d{8,15}$/.test(phone)) errors.push("Phone number must contain 8–15 digits.");

      const oldAlert = form.parentElement.querySelector(".client-validation-alert");
      if (oldAlert) oldAlert.remove();

      if (errors.length) {
        event.preventDefault();
        const alertBox = document.createElement("div");
        alertBox.className = "alert alert-danger mt-3 client-validation-alert";
        alertBox.textContent = errors.join(" ");
        form.parentElement.insertBefore(alertBox, form);
      }
    });
  }

  // Remember the user's light/dark theme preference.
  const toggleBtn = document.getElementById("themeToggle");
  let savedTheme = "light";
  try { savedTheme = localStorage.getItem("theme") || "light"; } catch (error) {}

  const applyTheme = (dark) => {
    document.body.classList.toggle("dark-mode", dark);
    if (toggleBtn) {
      toggleBtn.textContent = dark ? "☀️ Light Mode" : "🌙 Dark Mode";
      toggleBtn.classList.toggle("btn-light", !dark);
      toggleBtn.classList.toggle("btn-dark", dark);
    }
  };

  applyTheme(savedTheme === "dark");
  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      const dark = !document.body.classList.contains("dark-mode");
      applyTheme(dark);
      try { localStorage.setItem("theme", dark ? "dark" : "light"); } catch (error) {}
    });
  }
});
