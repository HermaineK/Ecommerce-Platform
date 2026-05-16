// Theme Toggle
const themeToggle = document.getElementById('theme-toggle');
themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    document.body.classList.toggle('light-mode');

    // Save preference in localStorage
    if(document.body.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
        themeToggle.textContent = '☀️';
    } else {
        localStorage.setItem('theme', 'light');
        themeToggle.textContent = '🌙';
    }
});

// Load saved theme
const savedTheme = localStorage.getItem('theme');
if(savedTheme) {
    document.body.classList.remove('light-mode', 'dark-mode');
    document.body.classList.add(savedTheme + '-mode');
    themeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
}

// Language Selector
const languageSelect = document.getElementById('language-select');
const elements = document.querySelectorAll('[data-lang-key]');

const translations = {
    "en": {
        "welcome": "Welcome to YouthConnect!",
        "tagline": "Your multi-vendor marketplace in Namibia."
    },
    "osh": {
        "welcome": "Oshiwambo: Welcome!",
        "tagline": "Oshiwambo: Marketplace iNamibia."
    },
    "kho": {
        "welcome": "Khoekhoegowab: Welcome!",
        "tagline": "Khoekhoegowab: Marketplace iNamibia."
    },
    "otj": {
        "welcome": "Otjiherero: Welcome!",
        "tagline": "Otjiherero: Marketplace iNamibia."
    }
};

languageSelect.addEventListener('change', (e) => {
    const lang = e.target.value;
    elements.forEach(el => {
        const key = el.getAttribute('data-lang-key');
        el.textContent = translations[lang][key] || el.textContent;
    });
});
