// Default language
const defaultLang = localStorage.getItem('lang') || 'en';
setLanguage(defaultLang);

function setLanguage(lang) {
    localStorage.setItem('lang', lang);
    document.querySelectorAll('[data-lang]').forEach(el => {
        const text = el.getAttribute(`data-lang-${lang}`);
        if (text) el.textContent = text;
    });
}

// Attach to dropdown
document.addEventListener('DOMContentLoaded', () => {
    const langSelect = document.getElementById('lang-select');
    if (langSelect) {
        langSelect.value = defaultLang;
        langSelect.addEventListener('change', (e) => setLanguage(e.target.value));
    }
});
