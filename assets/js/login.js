// Theme toggle
const themeToggle = document.getElementById("themeToggle");
themeToggle.addEventListener("change", () => {
  document.body.classList.toggle("dark");
  localStorage.setItem("theme", themeToggle.checked ? "dark" : "light");
});

// Restore theme preference
window.addEventListener("load", () => {
  if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark");
    themeToggle.checked = true;
  }
});

// Language selection
const languageSelect = document.getElementById("language");
languageSelect.addEventListener("change", () => {
  const selectedLang = languageSelect.value;
  localStorage.setItem("language", selectedLang);
  alert(`Language switched to: ${languageSelect.options[languageSelect.selectedIndex].text}`);
});

// Restore saved language
window.addEventListener("DOMContentLoaded", () => {
  const savedLang = localStorage.getItem("language");
  if (savedLang) languageSelect.value = savedLang;
});
