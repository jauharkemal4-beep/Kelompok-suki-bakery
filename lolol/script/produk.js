const tombol = document.querySelectorAll(".kategori button");
const produk = document.querySelectorAll(".listproduk");
const judulKategori = document.getElementById("judul-kategori");

function pilihKategori(nama) {
    tombol.forEach(function (btn) {
        btn.classList.toggle("aktif", btn.dataset.filter === nama);
        if (btn.dataset.filter == nama) {
            judulKategori.textContent = btn.textContent;
        }
    });

    produk.forEach(function (p) {
        p.classList.toggle("sembunyi", p.dataset.kategori !== nama);
    });
}

function kategoriDariAlamat() {
    const params = new URLSearchParams(window.location.search);
    const dariLink = params.get("kategori");
    const ada = Array.from(tombol).some(function (btn) {
        return btn.dataset.filter === dariLink;
    });
    return ada ? dariLink : "roti";
}

tombol.forEach(function (btn) {
    btn.addEventListener("click", function () {
        const nama = btn.dataset.filter;
        pilihKategori(nama);
        history.pushState(null, "", "?kategori=" + nama);
    });
});

window.addEventListener("popstate", function () {
    pilihKategori(kategoriDariAlamat());
});

pilihKategori(kategoriDariAlamat());

const pilihUrut = document.getElementById("urut");

function urutkan(arah) {
    produk.forEach(function (daftar) {
        const kotak = Array.from(daftar.children);
        kotak.sort(function (a, b) {
            const namaA = a.querySelector("p").textContent.trim();
            const namaB = b.querySelector("p").textContent.trim();
            return arah === "za"
                ? namaB.localeCompare(namaA, "id")
                : namaA.localeCompare(namaB, "id");
        });
        kotak.forEach(function (k) { daftar.appendChild(k); });
    });
}

pilihUrut.addEventListener("change", function () {
    urutkan(pilihUrut.value);
});