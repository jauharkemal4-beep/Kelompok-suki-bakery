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

const modal = document.getElementById("modal");
const modalGambar = document.getElementById("modal-gambar");
const modalNama = document.getElementById("modal-nama");
const modalDeskripsi = document.getElementById("modal-deskripsi");

if (modal) {
    document.querySelectorAll(".boxproduk").forEach(function (kotak) {
        kotak.addEventListener("click", function () {
            const gambar = kotak.querySelector("img");
            const nama = kotak.dataset.nama || kotak.querySelector("p").textContent;

            modalGambar.src = gambar.src;
            modalGambar.alt = nama;
            modalNama.textContent = nama;
            modalDeskripsi.textContent = kotak.dataset.deskripsi || "";
            modal.classList.add("buka");
        });
    });

    function tutupModal() { modal.classList.remove("buka"); }

    document.getElementById("modal-tutup").addEventListener("click", tutupModal);

    // klik area gelap di luar kotak putih juga menutup
    modal.addEventListener("click", function (e) {
        if (e.target === modal) tutupModal();
    });

    // tombol Esc juga menutup
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") tutupModal();
    });
}