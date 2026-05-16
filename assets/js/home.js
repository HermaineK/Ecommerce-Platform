// Sidebar toggle
const sidebar = document.getElementById("sidebar");
const openSidebar = document.getElementById("openSidebar");
const closeSidebar = document.getElementById("closeSidebar");

openSidebar.addEventListener("click", () => {
  sidebar.classList.add("active");
});

closeSidebar.addEventListener("click", () => {
  sidebar.classList.remove("active");
});


    // Language dictionary
    const translations = {
        en: { profile: 'Profile', resources: 'Resources', favourites: 'Favourites', store: 'Store' },
        af: { profile: 'Profiel', resources: 'Hulpbronne', favourites: 'Gunstelinge', store: 'Winkel' },
        kj: { profile: 'Eendjiwa', resources: 'Oshinyalo', favourites: 'Oshike', store: 'Eengano' },
        hz: { profile: 'Profiri', resources: 'Oshinyalo', favourites: 'Okwatila', store: 'Otjigandjo' }
    };

    const languageSelect = document.getElementById('lang');
    const labels = document.querySelectorAll('.lang-label');

    languageSelect.addEventListener('change', () => {
        const selectedLang = languageSelect.value;
        labels.forEach(label => {
            const key = label.dataset.key;
            if(translations[selectedLang][key]) {
                label.textContent = translations[selectedLang][key];
            }
        });
    });

