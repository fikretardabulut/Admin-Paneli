const pages = [
    { title: "Sistem Ayarları", url: "sistem-ayarlari" },
    { title: "Sistem Ayarları / Şirket Bilgileri", url: "sistem-ayarlari#sirketBilgileri" },
    { title: "Sistem Ayarları / Sosyal Medya", url: "sistem-ayarlari#sosyalMedya" },
    { title: "Sistem Ayarları / Türkçe Ayarlar", url: "sistem-ayarlari#turkceAyarlari" },
    { title: "Sistem Ayarları / Anahtar Bilgileri", url: "yonetici-profili#anahtarBilgileri" },
    { title: "Yönetici Profili", url: "yonetici-profili" },
    { title: "Yönetici Profili / Menü Görünümü", url: "yonetici-profili#menuGorunumu" },
    { title: "Yönetici Profili / Genel Bilgiler", url: "yonetici-profili#genelBilgiler" },
    { title: "Yönetici Profili / 3. Parti Özelleştirmeler", url: "yonetici-profili#partiOzellestirmeler" },
    { title: "Dil & Yerelleştirme", url: "dil-yerellestirme" },
    { title: "Dil & Yerelleştirme / Dil Ekleme", url: "dil-yerellestirme/create" },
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