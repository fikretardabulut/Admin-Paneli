const pages = [
    { title: "Ayarlar / Sistem Ayarları", url: "sistem-ayarlari#sistemAyarlari" },
    { title: "Ayarlar / Sosyal Medya", url: "sistem-ayarlari#sosyalMedya" },
    { title: "Ayarlar / Türkçe Ayarlar", url: "sistem-ayarlari#turkceAyarlari" },
    { title: "Profilim", url: "profil" },
    { title: "Kontrol Paneli", url: "/admin" }
];

const searchInput = document.getElementById('navbarSearch');
const searchResults = document.getElementById('searchResults');

searchInput.addEventListener('input', function () {
    const query = this.value.toLowerCase();
    searchResults.innerHTML = '';

    if (query.length > 0) {
        const matches = pages.filter(page => page.title.toLowerCase().includes(query));

        if (matches.length > 0) {
            matches.forEach(match => {
                const link = document.createElement('a');
                link.href = match.url;
                link.textContent = match.title;
                searchResults.appendChild(link);
            });
        } else {
            const noResult = document.createElement('div');
            noResult.textContent = "Sonuç bulunamadı";
            noResult.classList.add('no-results');
            searchResults.appendChild(noResult);
        }
        searchResults.style.display = 'block';
    } else {
        searchResults.style.display = 'none';
    }
});

// Input dışında tıklanınca kapatma
document.addEventListener('click', function (e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.style.display = 'none';
    }
});