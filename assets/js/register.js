// Theme toggle
const themeToggle = document.getElementById("themeToggle");
themeToggle.addEventListener("change", () => {
  document.body.classList.toggle("dark");
  localStorage.setItem("theme", themeToggle.checked ? "dark" : "light");
});

window.addEventListener("load", () => {
  if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark");
    themeToggle.checked = true;
  }
});

// Language selector
const languageSelect = document.getElementById("language");
languageSelect.addEventListener("change", () => {
  localStorage.setItem("language", languageSelect.value);
});

window.addEventListener("DOMContentLoaded", () => {
  const savedLang = localStorage.getItem("language");
  if (savedLang) languageSelect.value = savedLang;
});

// Show/hide password
function togglePassword() {
  const pass = document.getElementById("password");
  pass.type = pass.type === "password" ? "text" : "password";
}
function toggleConfirmPassword() {
  const pass = document.getElementById("confirm_password");
  pass.type = pass.type === "password" ? "text" : "password";
}
