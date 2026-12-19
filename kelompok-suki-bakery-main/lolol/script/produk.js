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

const DESKRIPSI = {
    "roti abon": "Roti lembut dengan taburan abon gurih, favorit untuk sarapan dan bekal.",
    "roti sosis pedas": "Roti lembut berisi sosis dengan saus pedas dan mayones, cocok untuk pecinta rasa pedas.",
    "roti coklat": "Roti empuk dengan isian dan taburan coklat yang manis dan lumer.",
    "roti susu": "Roti bulat yang lembut dengan rasa susu yang manis dan harum.",
    "roti keju": "Roti lembut dengan keju gurih, enak dinikmati hangat maupun dingin.",
    "cheese swirl toast": "Roti tawar gulung dengan olesan keju di dalamnya, lembut dan gurih.",
    "choco raisin": "Roti lembut berisi coklat dan kismis, perpaduan manis dan sedikit asam.",
    "raisin toast": "Roti tawar dengan butiran kismis di dalamnya, manis alami dan lembut.",
    "choco cheese": "Perpaduan coklat manis dan keju gurih dalam satu roti yang lembut.",
    "roti abon sosis": "Roti lembut dengan sosis dan taburan abon, gurih dan mengenyangkan.",
    "roti kopi": "Roti dengan olesan rasa kopi yang harum dan manis, tekstur luarnya renyah.",
    "roti bulat mini": "Roti bulat berukuran kecil yang lembut, pas untuk camilan atau teman sup.",
    "roti panggang": "Roti yang dipanggang hingga matang, serbaguna untuk sandwich dan sarapan.",
    "roti panggang tanpa kulit": "Roti panggang tanpa pinggiran, lebih empuk dan praktis untuk sandwich.",
    "roti panggang gandum": "Roti panggang dari gandum utuh yang kaya serat, pilihan lebih sehat untuk sarapan.",
    "roti panggang gandum tanpa kulit": "Roti panggang gandum utuh tanpa pinggiran, empuk dan kaya serat.",

    "cheesecake": "Kue keju dengan tekstur lembut dan creamy di atas dasar biskuit renyah.",
    "blueberry cheesecake": "Cheesecake lembut dengan topping saus blueberry yang manis dan sedikit asam.",
    "kue pelangi": "Kue berlapis warna-warni yang lembut dan manis, cantik untuk acara spesial.",
    "kue lapis legit original": "Kue lapis legit klasik dengan banyak lapisan, aroma rempah dan rasa manis legit.",
    "kue lapis legit keju": "Kue lapis legit dengan tambahan keju, manis legit berpadu gurih.",
    "kue lapis legit prune": "Kue lapis legit dengan isian prune yang manis dan sedikit asam.",
    "kue lapis surabaya": "Kue lapis khas Surabaya dengan lapisan lembut dan selai di tengahnya.",
    "kue krim kismis": "Kue lembut dengan krim dan taburan kismis, manis dan segar.",
    "kue krim red velvet": "Kue red velvet berwarna merah dengan krim keju yang lembut.",
    "kue black forest": "Kue coklat berlapis krim dan serutan coklat, klasik untuk perayaan.",

    "pastry sosis": "Pastry berlapis renyah dengan isian sosis gurih.",
    "spicy beef puff": "Puff pastry renyah dengan isian daging sapi berbumbu pedas.",
    "spicy tuna puff": "Puff pastry renyah dengan isian tuna pedas yang gurih.",
    "cheese tuna puff": "Puff pastry renyah dengan isian tuna dan keju yang gurih.",
    "apple pie": "Pie renyah dengan isian apel manis berbumbu kayu manis.",
    "croissant": "Croissant berlapis dengan aroma mentega, renyah di luar dan lembut di dalam.",
    "cheese croissant": "Croissant renyah dengan isian keju yang gurih.",
    "chocolate croissant": "Croissant renyah dengan isian coklat yang manis dan lumer.",
    "double chocolate croissant": "Croissant dengan coklat berlapis ganda, untuk pecinta coklat sejati.",

    "dadar gulung": "Dadar hijau lembut berisi kelapa parut manis dengan gula merah.",
    "kroket": "Kudapan berbalut tepung roti renyah dengan isian kentang dan daging yang gurih.",
    "kue ku kacang hijau": "Kue kenyal berbentuk cantik dengan isian kacang hijau yang manis.",
    "lemper ayam": "Ketan pulen berisi suwiran ayam berbumbu, dibungkus daun pisang.",
    "lontong": "Lontong pulen dari beras yang dimasak dalam daun pisang.",
    "onde-onde": "Bola ketan berbalut wijen renyah dengan isian kacang hijau manis.",
    "mochi kacang hijau": "Mochi kenyal dengan isian kacang hijau yang manis.",
    "mochi kacang merah": "Mochi kenyal dengan isian kacang merah yang manis.",
    "risol": "Kulit tipis berisi isian gurih, digoreng renyah dengan balutan tepung roti.",
    "sosis solo": "Kulit dadar gulung tipis berisi daging ayam dan telur, khas Solo."
};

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
            modalDeskripsi.textContent = kotak.dataset.deskripsi || DESKRIPSI[nama.toLowerCase().trim()] || "";
            modal.classList.add("buka");
        });
    });

    function tutupModal() { modal.classList.remove("buka"); }

    document.getElementById("modal-tutup").addEventListener("click", tutupModal);

    modal.addEventListener("click", function (e) {
        if (e.target === modal) tutupModal();
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") tutupModal();
    });
}