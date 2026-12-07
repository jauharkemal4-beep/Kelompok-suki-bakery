(function () {
    const listProduk = document.querySelectorAll(".listproduk");
    if (listProduk.length === 0) {
        return;
    }

    const STORAGE_KEY = "k1_bakery_keranjang";
    const ONGKIR_ANTAR = 10000;

    const tombolKategori = document.querySelectorAll(".kategori button");
    const selectUrut = document.getElementById("urut");
    const semuaBoxProduk = document.querySelectorAll(".boxproduk");

    const btnBukaKeranjang = document.getElementById("btnBukaKeranjang");
    const jumlahKeranjangAtas = document.getElementById("jumlahKeranjangAtas");
    const barKeranjang = document.getElementById("barKeranjang");
    const barJumlahItem = document.getElementById("barJumlahItem");
    const barTotalHarga = document.getElementById("barTotalHarga");
    const btnBarOrder = document.getElementById("btnBarOrder");

    const panelKeranjang = document.getElementById("panelKeranjang");
    const btnTutupKeranjang = document.getElementById("btnTutupKeranjang");
    const isiKeranjangPanel = document.getElementById("isiKeranjangPanel");
    const daftarKeranjang = document.getElementById("daftarKeranjang");
    const jumlahItemModal = document.getElementById("jumlahItemModal");
    const btnKosongkan = document.getElementById("btnKosongkan");

    const tombolPengiriman = document.querySelectorAll(".btn-pengiriman");
    const blokAlamat = document.getElementById("blokAlamat");
    const alamatPemesan = document.getElementById("alamatPemesan");
    const formOrder = document.getElementById("formOrder");
    const pesanOrderError = document.getElementById("pesanOrderError");

    const subtotalKeranjang = document.getElementById("subtotalKeranjang");
    const ongkirKeranjang = document.getElementById("ongkirKeranjang");
    const totalKeranjang = document.getElementById("totalKeranjang");
    const metodeBayarSelect = document.getElementById("metodeBayar");
    const infoPembayaran = document.getElementById("infoPembayaran");

    const strukOrder = document.getElementById("strukOrder");
    const detailStruk = document.getElementById("detailStruk");
    const areaQrisStruk = document.getElementById("areaQrisStruk");
    const btnBelanjaLagi = document.getElementById("btnBelanjaLagi");

    const panelDetailProduk = document.getElementById("panelDetailProduk");
    const btnTutupDetail = document.getElementById("btnTutupDetail");
    const detailGambarProduk = document.getElementById("detailGambarProduk");
    const detailKategoriProduk = document.getElementById("detailKategoriProduk");
    const detailNamaProduk = document.getElementById("detailNamaProduk");
    const detailHargaProduk = document.getElementById("detailHargaProduk");
    const detailDeskripsiProduk = document.getElementById("detailDeskripsiProduk");
    const btnDetailTambah = document.getElementById("btnDetailTambah");
    const detailAturJumlah = document.getElementById("detailAturJumlah");
    const btnDetailKurang = document.getElementById("btnDetailKurang");
    const btnDetailPlus = document.getElementById("btnDetailPlus");
    const detailJumlahItem = document.getElementById("detailJumlahItem");

    const labelKategori = {
        roti: "Roti",
        kue: "Kue",
        pastry: "Pastry",
        jajanan: "Jajanan Tradisional"
    };

    const deskripsiProduk = {
        "roti abon": "Roti lembut dengan olesan krim gurih dan taburan abon sapi melimpah di atasnya.",
        "roti sosis pedas": "Roti empuk berisi sosis pilihan dengan balutan saus pedas gurih yang menggugah selera.",
        "roti coklat": "Roti manis bertekstur lembut dengan isian coklat lumer yang kaya rasa.",
        "roti susu": "Roti panggang empuk dengan aroma dan rasa susu manis yang lembut di setiap gigitan.",
        "roti keju": "Roti lembut dengan isian dan taburan keju parut gurih yang dipanggang keemasan.",
        "cheese swirl toast": "Roti panggang gulung dengan lapisan keju gurih di tiap lipatannya, cocok untuk sarapan.",
        "choco raisin": "Roti lembut perpaduan coklat manis dan potongan kismis segar yang legit.",
        "raisin toast": "Roti tawar panggang bertekstur empuk dengan taburan kismis manis di dalamnya.",
        "choco cheese": "Roti manis lembut dengan kombinasi isian coklat lumer dan keju gurih yang seimbang.",
        "roti abon sosis": "Roti gurih dengan isian sosis dan topping abon sapi berlimpah, mengenyangkan dan nikmat.",
        "roti kopi": "Roti dengan lapisan krim kopi harum renyah di bagian luar dan mentega lembut di bagian dalam.",
        "Roti Bulat Mini": "Roti bulat polos berukuran mini dengan tekstur empuk dan rasa gurih ringan.",
        "Roti Tawar": "Roti tawar klasik yang lembut dan padat, cocok disajikan dengan berbagai selai atau isian sandwich.",
        "Roti tawar tanpa kulit": "Roti tawar kupas tanpa pinggiran kulit, lebih lembut dan praktis untuk sandwich.",
        "Roti Tawar Gandum utuh": "Roti tawar berbahan gandum utuh kaya serat dengan cita rasa gurih alami yang sehat.",
        "Roti Tawar Gandum utuh tanpa kulit": "Roti tawar gandum utuh tanpa kulit pinggiran, lembut dan kaya serat untuk menu harian sehat.",
        "cheesecake": "Kue keju lembut dan creamy dengan rasa gurih manis yang lumer di mulut.",
        "Blueberry Cheesecake": "Cheesecake lembut berpadu dengan saus selai blueberry segar yang manis asam.",
        "Kue Pelangi": "Kue bolu berlapis warna-warni cerah dengan olesan krim lembut yang disukai semua usia.",
        "Kue Lapis Legit Original": "Kue lapis tradisional klasik dengan aroma mentega dan rempah yang harum serta tekstur padat lembut.",
        "Kue Lapis Legit Keju": "Kue lapis legit berlapis-lapis dengan tambahan parutan keju gurih di antara lapisannya.",
        "Kue Lapis Legit Prune": "Kue lapis legit premium beraroma mentega dengan potongan buah prune manis legit di tiap lapis.",
        "Kue Lapis Surabaya": "Kue bolu tiga lapis kuning dan coklat dengan olesan selai manis serta tekstur ekstra lembut.",
        "Kue Krim Kismis": "Kue bolu lembut berlapis krim manis dengan taburan buah kismis pilihan.",
        "Kue Krim Red Velvet": "Kue red velvet lembut berwarna merah khas dengan paduan krim keju yang creamy dan nikmat.",
        "Kue Black Forest": "Kue coklat klasik berlapis krim, selai ceri, dan serutan coklat hitam yang kaya rasa.",
        "Pastry Sosis": "Puff pastry renyah berlapis-lapis dengan isian sosis gurih di bagian tengahnya.",
        "Spicy Beef Puff": "Puff pastry renyah berisi tumisan daging sapi cincang berbumbu pedas gurih.",
        "Spicy Tuna Puff": "Puff pastry renyah keemasan dengan isian daging tuna berbumbu pedas yang nikmat.",
        "Cheese Tuna Puff": "Puff pastry renyah berisi olahan tuna gurih berpadu dengan lelehan keju.",
        "Apple Pie": "Pai renyah berisi potongan apel karamel manis dengan aroma kayu manis yang hangat.",
        "Croissant": "Croissant klasik khas Prancis dengan lapisan renyah di luar dan lembut bermentega di dalam.",
        "Cheese Croissant": "Croissant renyah berlapis mentega dengan isian dan taburan keju panggang gurih.",
        "Chocolate Croissant": "Croissant renyah berisi batangan coklat manis yang lumer di bagian dalam.",
        "Double Chocolate Croissant": "Croissant coklat dengan isian coklat melimpah dan lapisan coklat di bagian luar.",
        "Dadar Gulung": "Kue dadar pandan lembut berisi unti kelapa parut dan gula merah yang manis legit.",
        "Kroket": "Kroket kentang lembut berisi tumisan sayur dan daging gurih dengan balutan tepung panir renyah.",
        "Kue Ku Kacang Hijau": "Kue tradisional kenyal berwarna merah cerah dengan isian pasta kacang hijau manis halus.",
        "Lemper Ayam": "Ketan gurih santan dengan isian suwiran ayam berbumbu rempah, dibungkus daun pisang harum.",
        "Lontong": "Lontong nasi padat lembut dengan isian sayuran gurih, cocok untuk camilan atau sarapan.",
        "Onde-Onde": "Bola ketan goreng berlapis wijen renyah dengan isian kacang hijau manis yang lembut.",
        "Mochi Kacang Hijau": "Kue mochi kenyal lembut dengan isian kacang hijau manis yang halus.",
        "Mochi Kacang Merah": "Kue mochi kenyal lembut dengan isian pasta kacang merah manis khas.",
        "Risol": "Risoles kulit lembut berbalut panir renyah dengan isian sayur dan daging yang gurih.",
        "Sosis Solo": "Dadar gulung gurih tipis berisi suwiran daging ayam berbumbu manis gurih khas Solo."
    };

    let produkDetailAktif = null;
    let kategoriAktif = "";
    let metodeKirim = "antar";
    let keranjang = muatKeranjang();

    function muatKeranjang() {
        try {
            const tersimpan = localStorage.getItem(STORAGE_KEY);
            if (!tersimpan) {
                return [];
            }
            const parsed = JSON.parse(tersimpan);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function simpanKeranjang() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(keranjang));
        } catch (e) {
            // Abaikan jika penyimpanan lokal tidak tersedia
        }
    }

    function formatRupiah(angka) {
        return "Rp " + Number(angka).toLocaleString("id-ID");
    }

    function buatSvgQris(className) {
        const ns = "http://www.w3.org/2000/svg";
        const svg = document.createElementNS(ns, "svg");
        svg.setAttribute("viewBox", "0 0 21 21");
        if (className) {
            svg.setAttribute("class", className);
        }

        const pola = [
            "111111101011001111111",
            "100000100101001000001",
            "101110101110101011101",
            "101110100101001011101",
            "101110101011101011101",
            "100000101100101000001",
            "111111101010101111111",
            "000000001101000000000",
            "101101110010111011010",
            "010110001101000101101",
            "111010110110101100110",
            "001101001001010011001",
            "110111101110111010110",
            "000000001010100101011",
            "111111100111011011001",
            "100000101001000100110",
            "101110101110111110101",
            "101110100011001011010",
            "101110101100101100111",
            "100000100111010010100",
            "111111101001101101011"
        ];

        for (let y = 0; y < pola.length; y++) {
            for (let x = 0; x < pola[y].length; x++) {
                if (pola[y][x] === "1") {
                    const rect = document.createElementNS(ns, "rect");
                    rect.setAttribute("x", String(x));
                    rect.setAttribute("y", String(y));
                    rect.setAttribute("width", "1");
                    rect.setAttribute("height", "1");
                    rect.setAttribute("fill", "#000");
                    svg.appendChild(rect);
                }
            }
        }

        return svg;
    }

    function renderInfoPembayaran() {
        if (!metodeBayarSelect || !infoPembayaran) {
            return;
        }
        const metode = metodeBayarSelect.value;
        infoPembayaran.innerHTML = "";

        if (metode === "QRIS") {
            const bungkus = document.createElement("div");
            bungkus.className = "info-pembayaran-qris";
            bungkus.appendChild(buatSvgQris(""));

            const teks = document.createElement("div");
            const judul = document.createElement("strong");
            judul.textContent = "QRIS K1 Bakery (NMID: ID1020304050607)";
            const ket = document.createElement("div");
            ket.textContent = "Kode QRIS juga akan tampil beserta nominal setelah klik Pesan Sekarang.";
            teks.appendChild(judul);
            teks.appendChild(ket);

            bungkus.appendChild(teks);
            infoPembayaran.appendChild(bungkus);
            infoPembayaran.classList.remove("sembunyi");
        } else if (metode === "Transfer Bank") {
            infoPembayaran.textContent = "Transfer Bank BCA: 1234567890 a.n. K1 Bakery";
            infoPembayaran.classList.remove("sembunyi");
        } else {
            infoPembayaran.textContent = "Siapkan uang tunai saat pesanan diterima.";
            infoPembayaran.classList.remove("sembunyi");
        }
    }

    function terapkanKategori(filter) {
        kategoriAktif = filter;
        tombolKategori.forEach(function (btn) {
            if (btn.dataset.filter === kategoriAktif) {
                btn.classList.add("aktif");
            } else {
                btn.classList.remove("aktif");
            }
        });

        listProduk.forEach(function (list) {
            if (!kategoriAktif || list.dataset.kategori === kategoriAktif) {
                list.classList.remove("sembunyi");
            } else {
                list.classList.add("sembunyi");
            }
        });
    }

    tombolKategori.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const filter = btn.dataset.filter;
            if (kategoriAktif === filter) {
                terapkanKategori("");
            } else {
                terapkanKategori(filter);
            }
        });
    });

    if (selectUrut) {
        selectUrut.addEventListener("change", function () {
            const arah = selectUrut.value;
            listProduk.forEach(function (list) {
                const items = Array.from(list.querySelectorAll(".boxproduk"));
                items.sort(function (a, b) {
                    const namaA = (a.dataset.nama || "").toLowerCase();
                    const namaB = (b.dataset.nama || "").toLowerCase();
                    if (arah === "za") {
                        return namaB.localeCompare(namaA);
                    }
                    return namaA.localeCompare(namaB);
                });
                items.forEach(function (item) {
                    list.appendChild(item);
                });
            });
        });
    }

    function cekParameterKategori() {
        const params = new URLSearchParams(window.location.search);
        const kat = (params.get("kategori") || "").trim().toLowerCase();
        if (kat) {
            const cocok = Array.from(tombolKategori).some(function (btn) {
                return btn.dataset.filter === kat;
            });
            if (cocok) {
                terapkanKategori(kat);
            }
        }
    }

    function ubahJumlah(nama, harga, gambar, delta) {
        const index = keranjang.findIndex(function (item) {
            return item.nama === nama;
        });

        if (index === -1 && delta > 0) {
            keranjang.push({
                nama: nama,
                harga: Number(harga),
                gambar: gambar,
                jumlah: delta
            });
        } else if (index !== -1) {
            keranjang[index].jumlah += delta;
            if (keranjang[index].jumlah <= 0) {
                keranjang.splice(index, 1);
            }
        }

        simpanKeranjang();
        renderSemua();
    }

    function hapusItem(nama) {
        keranjang = keranjang.filter(function (item) {
            return item.nama !== nama;
        });
        simpanKeranjang();
        renderSemua();
    }

    function hitungRingkasan() {
        let totalItem = 0;
        let subtotal = 0;

        keranjang.forEach(function (item) {
            totalItem += item.jumlah;
            subtotal += item.harga * item.jumlah;
        });

        const ongkir = totalItem > 0 && metodeKirim === "antar" ? ONGKIR_ANTAR : 0;
        const total = subtotal + ongkir;

        return {
            totalItem: totalItem,
            subtotal: subtotal,
            ongkir: ongkir,
            total: total
        };
    }

    function renderKartuProduk() {
        semuaBoxProduk.forEach(function (box) {
            const nama = box.dataset.nama;
            const item = keranjang.find(function (k) {
                return k.nama === nama;
            });
            const qty = item ? item.jumlah : 0;

            const btnTambah = box.querySelector(".btn-tambah");
            const aturJumlah = box.querySelector(".atur-jumlah");
            const jumlahEl = box.querySelector(".jumlah-item");

            if (!btnTambah || !aturJumlah || !jumlahEl) {
                return;
            }

            if (qty > 0) {
                btnTambah.classList.add("sembunyi");
                aturJumlah.classList.remove("sembunyi");
                jumlahEl.textContent = qty;
            } else {
                btnTambah.classList.remove("sembunyi");
                aturJumlah.classList.add("sembunyi");
                jumlahEl.textContent = "0";
            }
        });
    }

    function renderBarDanTombol(ringkasan) {
        if (jumlahKeranjangAtas) {
            jumlahKeranjangAtas.textContent = ringkasan.totalItem;
        }
        if (jumlahItemModal) {
            jumlahItemModal.textContent = ringkasan.totalItem;
        }
        if (barJumlahItem) {
            barJumlahItem.textContent = ringkasan.totalItem + " Produk";
        }
        if (barTotalHarga) {
            barTotalHarga.textContent = formatRupiah(ringkasan.subtotal);
        }
        if (barKeranjang) {
            if (ringkasan.totalItem > 0) {
                barKeranjang.classList.remove("sembunyi");
            } else {
                barKeranjang.classList.add("sembunyi");
            }
        }
    }

    function renderDaftarKeranjang(ringkasan) {
        if (!daftarKeranjang) {
            return;
        }

        daftarKeranjang.innerHTML = "";

        if (keranjang.length === 0) {
            const kosong = document.createElement("div");
            kosong.className = "keranjang-kosong";
            kosong.textContent = "Keranjang masih kosong. Silakan pilih produk terlebih dahulu.";
            daftarKeranjang.appendChild(kosong);
        } else {
            keranjang.forEach(function (item) {
                const baris = document.createElement("div");
                baris.className = "item-keranjang";

                const kiri = document.createElement("div");
                kiri.className = "item-keranjang-kiri";

                const img = document.createElement("img");
                img.src = item.gambar;
                img.alt = item.nama;

                const info = document.createElement("div");
                const namaEl = document.createElement("p");
                namaEl.className = "item-keranjang-nama";
                namaEl.textContent = item.nama;

                const hargaEl = document.createElement("p");
                hargaEl.className = "item-keranjang-harga";
                hargaEl.textContent = formatRupiah(item.harga);

                info.appendChild(namaEl);
                info.appendChild(hargaEl);
                kiri.appendChild(img);
                kiri.appendChild(info);

                const kanan = document.createElement("div");
                kanan.className = "item-keranjang-kanan";

                const stepper = document.createElement("div");
                stepper.className = "atur-jumlah-mini";

                const btnMin = document.createElement("button");
                btnMin.type = "button";
                btnMin.textContent = "-";
                btnMin.addEventListener("click", function () {
                    ubahJumlah(item.nama, item.harga, item.gambar, -1);
                });

                const qtySpan = document.createElement("span");
                qtySpan.textContent = item.jumlah;

                const btnPlus = document.createElement("button");
                btnPlus.type = "button";
                btnPlus.textContent = "+";
                btnPlus.addEventListener("click", function () {
                    ubahJumlah(item.nama, item.harga, item.gambar, 1);
                });

                stepper.appendChild(btnMin);
                stepper.appendChild(qtySpan);
                stepper.appendChild(btnPlus);

                const subtotalRow = document.createElement("div");
                subtotalRow.className = "item-subtotal-row";

                const subEl = document.createElement("strong");
                subEl.textContent = formatRupiah(item.harga * item.jumlah);

                const btnHapus = document.createElement("button");
                btnHapus.type = "button";
                btnHapus.className = "btn-hapus-item";
                btnHapus.textContent = "Hapus";
                btnHapus.addEventListener("click", function () {
                    hapusItem(item.nama);
                });

                subtotalRow.appendChild(subEl);
                subtotalRow.appendChild(btnHapus);

                kanan.appendChild(stepper);
                kanan.appendChild(subtotalRow);

                baris.appendChild(kiri);
                baris.appendChild(kanan);
                daftarKeranjang.appendChild(baris);
            });
        }

        if (subtotalKeranjang) {
            subtotalKeranjang.textContent = formatRupiah(ringkasan.subtotal);
        }
        if (ongkirKeranjang) {
            ongkirKeranjang.textContent =
                ringkasan.ongkir === 0 ? "Gratis" : formatRupiah(ringkasan.ongkir);
        }
        if (totalKeranjang) {
            totalKeranjang.textContent = formatRupiah(ringkasan.total);
        }
    }

    function renderDetailProdukAksi() {
        if (!produkDetailAktif || !btnDetailTambah || !detailAturJumlah || !detailJumlahItem) {
            return;
        }
        const item = keranjang.find(function (k) {
            return k.nama === produkDetailAktif.nama;
        });
        const qty = item ? item.jumlah : 0;

        if (qty > 0) {
            btnDetailTambah.classList.add("sembunyi");
            detailAturJumlah.classList.remove("sembunyi");
            detailJumlahItem.textContent = qty;
        } else {
            btnDetailTambah.classList.remove("sembunyi");
            detailAturJumlah.classList.add("sembunyi");
            detailJumlahItem.textContent = "0";
        }
    }

    function bukaDetailProduk(box) {
        if (!panelDetailProduk) {
            return;
        }
        const nama = box.dataset.nama;
        const harga = Number(box.dataset.harga || 0);
        const imgEl = box.querySelector("img");
        const gambar = imgEl ? imgEl.getAttribute("src") : "";
        const parentList = box.closest(".listproduk");
        const kat = parentList ? parentList.dataset.kategori : "";

        produkDetailAktif = {
            nama: nama,
            harga: harga,
            gambar: gambar,
            kategori: kat
        };

        if (detailGambarProduk) {
            detailGambarProduk.src = gambar;
            detailGambarProduk.alt = nama;
        }
        if (detailKategoriProduk) {
            detailKategoriProduk.textContent = labelKategori[kat] || "Produk";
        }
        if (detailNamaProduk) {
            detailNamaProduk.textContent = nama;
        }
        if (detailHargaProduk) {
            detailHargaProduk.textContent = formatRupiah(harga);
        }
        if (detailDeskripsiProduk) {
            detailDeskripsiProduk.textContent =
                deskripsiProduk[nama] || "Produk bakery segar pilihan dari K1 Bakery.";
        }

        renderDetailProdukAksi();
        panelDetailProduk.classList.remove("sembunyi");
    }

    function tutupDetailProduk() {
        if (panelDetailProduk) {
            panelDetailProduk.classList.add("sembunyi");
        }
    }

    function renderSemua() {
        const ringkasan = hitungRingkasan();
        renderKartuProduk();
        renderBarDanTombol(ringkasan);
        renderDaftarKeranjang(ringkasan);
        renderDetailProdukAksi();
    }

    function bukaPanel() {
        if (!panelKeranjang) {
            return;
        }
        if (pesanOrderError) {
            pesanOrderError.classList.add("sembunyi");
            pesanOrderError.textContent = "";
        }
        if (isiKeranjangPanel) {
            isiKeranjangPanel.classList.remove("sembunyi");
        }
        if (strukOrder) {
            strukOrder.classList.add("sembunyi");
        }
        panelKeranjang.classList.remove("sembunyi");
    }

    function tutupPanel() {
        if (panelKeranjang) {
            panelKeranjang.classList.add("sembunyi");
        }
    }

    semuaBoxProduk.forEach(function (box) {
        const nama = box.dataset.nama;
        const harga = Number(box.dataset.harga || 0);
        const imgEl = box.querySelector("img");
        const gambar = imgEl ? imgEl.getAttribute("src") : "";

        const linkProduk = box.querySelector(".linkproduk");
        const btnTambah = box.querySelector(".btn-tambah");
        const btnPlus = box.querySelector(".btn-plus");
        const btnKurang = box.querySelector(".btn-kurang");

        if (linkProduk) {
            linkProduk.addEventListener("click", function () {
                bukaDetailProduk(box);
            });
        }
        if (btnTambah) {
            btnTambah.addEventListener("click", function () {
                ubahJumlah(nama, harga, gambar, 1);
            });
        }
        if (btnPlus) {
            btnPlus.addEventListener("click", function () {
                ubahJumlah(nama, harga, gambar, 1);
            });
        }
        if (btnKurang) {
            btnKurang.addEventListener("click", function () {
                ubahJumlah(nama, harga, gambar, -1);
            });
        }
    });

    if (btnDetailTambah) {
        btnDetailTambah.addEventListener("click", function () {
            if (produkDetailAktif) {
                ubahJumlah(produkDetailAktif.nama, produkDetailAktif.harga, produkDetailAktif.gambar, 1);
            }
        });
    }
    if (btnDetailPlus) {
        btnDetailPlus.addEventListener("click", function () {
            if (produkDetailAktif) {
                ubahJumlah(produkDetailAktif.nama, produkDetailAktif.harga, produkDetailAktif.gambar, 1);
            }
        });
    }
    if (btnDetailKurang) {
        btnDetailKurang.addEventListener("click", function () {
            if (produkDetailAktif) {
                ubahJumlah(produkDetailAktif.nama, produkDetailAktif.harga, produkDetailAktif.gambar, -1);
            }
        });
    }
    if (btnTutupDetail) {
        btnTutupDetail.addEventListener("click", tutupDetailProduk);
    }
    if (panelDetailProduk) {
        panelDetailProduk.addEventListener("click", function (e) {
            if (e.target === panelDetailProduk) {
                tutupDetailProduk();
            }
        });
    }

    if (btnBukaKeranjang) {
        btnBukaKeranjang.addEventListener("click", bukaPanel);
    }
    if (btnBarOrder) {
        btnBarOrder.addEventListener("click", bukaPanel);
    }
    if (btnTutupKeranjang) {
        btnTutupKeranjang.addEventListener("click", tutupPanel);
    }
    if (panelKeranjang) {
        panelKeranjang.addEventListener("click", function (e) {
            if (e.target === panelKeranjang) {
                tutupPanel();
            }
        });
    }

    if (btnKosongkan) {
        btnKosongkan.addEventListener("click", function () {
            keranjang = [];
            simpanKeranjang();
            renderSemua();
        });
    }

    tombolPengiriman.forEach(function (btn) {
        btn.addEventListener("click", function () {
            metodeKirim = btn.dataset.kirim;
            tombolPengiriman.forEach(function (b) {
                b.classList.remove("aktif");
            });
            btn.classList.add("aktif");

            if (metodeKirim === "ambil") {
                if (blokAlamat) {
                    blokAlamat.classList.add("sembunyi");
                }
                if (alamatPemesan) {
                    alamatPemesan.required = false;
                }
            } else {
                if (blokAlamat) {
                    blokAlamat.classList.remove("sembunyi");
                }
                if (alamatPemesan) {
                    alamatPemesan.required = true;
                }
            }

            renderSemua();
        });
    });

    if (metodeBayarSelect) {
        metodeBayarSelect.addEventListener("change", renderInfoPembayaran);
    }

    if (formOrder) {
        formOrder.addEventListener("submit", function (e) {
            e.preventDefault();

            if (keranjang.length === 0) {
                pesanOrderError.textContent = "Keranjang masih kosong. Pilih produk terlebih dahulu.";
                pesanOrderError.classList.remove("sembunyi");
                return;
            }

            const nama = document.getElementById("namaPemesan").value.trim();
            const hp = document.getElementById("hpPemesan").value.trim();
            const alamat = alamatPemesan ? alamatPemesan.value.trim() : "";
            const catatan = document.getElementById("catatanPemesan").value.trim();
            const metodeBayar = metodeBayarSelect ? metodeBayarSelect.value : "Transfer Bank";

            if (!nama || !hp || (metodeKirim === "antar" && !alamat)) {
                pesanOrderError.textContent = "Harap lengkapi data pemesan terlebih dahulu.";
                pesanOrderError.classList.remove("sembunyi");
                return;
            }

            pesanOrderError.classList.add("sembunyi");

            const ringkasan = hitungRingkasan();
            const nomorOrder = "K1-" + Math.floor(100000 + Math.random() * 900000);

            detailStruk.innerHTML = "";

            const infoBaris = [
                "No. Pesanan: " + nomorOrder,
                "Nama Pemesan: " + nama,
                "No. HP / WhatsApp: " + hp,
                "Pengiriman: " + (metodeKirim === "antar" ? "Kirim ke Alamat (" + alamat + ")" : "Ambil di Toko"),
                "Pembayaran: " + metodeBayar
            ];
            if (catatan) {
                infoBaris.push("Catatan: " + catatan);
            }

            infoBaris.forEach(function (teks) {
                const p = document.createElement("p");
                p.textContent = teks;
                detailStruk.appendChild(p);
            });

            const statusP = document.createElement("p");
            const statusStrong = document.createElement("strong");
            if (metodeBayar === "QRIS") {
                statusStrong.textContent = "Status: Menunggu Pembayaran QRIS";
            } else if (metodeBayar === "Transfer Bank") {
                statusStrong.textContent = "Status: Menunggu Transfer Bank (BCA 1234567890 a.n. K1 Bakery)";
            } else {
                statusStrong.textContent = "Status: Pesanan Diproses (COD)";
            }
            statusP.appendChild(statusStrong);
            detailStruk.appendChild(statusP);

            const daftarUl = document.createElement("ul");
            keranjang.forEach(function (item) {
                const li = document.createElement("li");
                li.textContent = item.nama + " x " + item.jumlah + " = " + formatRupiah(item.harga * item.jumlah);
                daftarUl.appendChild(li);
            });
            detailStruk.appendChild(daftarUl);

            const totalP = document.createElement("p");
            const totalStrong = document.createElement("strong");
            totalStrong.textContent =
                "Total Bayar: " +
                formatRupiah(ringkasan.total) +
                (ringkasan.ongkir > 0 ? " (termasuk ongkir " + formatRupiah(ringkasan.ongkir) + ")" : " (Gratis Ongkir)");
            totalP.appendChild(totalStrong);
            detailStruk.appendChild(totalP);

            if (areaQrisStruk) {
                areaQrisStruk.innerHTML = "";
                if (metodeBayar === "QRIS") {
                    const qrisJudul = document.createElement("p");
                    qrisJudul.className = "qris-judul";
                    qrisJudul.textContent = "Scan QRIS untuk Membayar";

                    const qrisMerchant = document.createElement("p");
                    qrisMerchant.className = "qris-merchant";
                    qrisMerchant.textContent = "K1 Bakery - NMID: ID1020304050607";

                    const qrisNominal = document.createElement("p");
                    qrisNominal.className = "qris-nominal";
                    qrisNominal.textContent = "Nominal: " + formatRupiah(ringkasan.total);

                    const btnSudahBayar = document.createElement("button");
                    btnSudahBayar.type = "button";
                    btnSudahBayar.className = "btn-konfirmasi-bayar";
                    btnSudahBayar.textContent = "Saya Sudah Bayar";
                    btnSudahBayar.addEventListener("click", function () {
                        statusStrong.textContent = "Status: Pembayaran QRIS Dikonfirmasi";
                        btnSudahBayar.textContent = "Pembayaran Diterima";
                        btnSudahBayar.disabled = true;
                    });

                    areaQrisStruk.appendChild(qrisJudul);
                    areaQrisStruk.appendChild(qrisMerchant);
                    areaQrisStruk.appendChild(buatSvgQris("qris-svg-besar"));
                    areaQrisStruk.appendChild(qrisNominal);
                    areaQrisStruk.appendChild(btnSudahBayar);
                    areaQrisStruk.classList.remove("sembunyi");
                } else {
                    areaQrisStruk.classList.add("sembunyi");
                }
            }

            keranjang = [];
            simpanKeranjang();
            renderSemua();

            isiKeranjangPanel.classList.add("sembunyi");
            strukOrder.classList.remove("sembunyi");
        });
    }

    if (btnBelanjaLagi) {
        btnBelanjaLagi.addEventListener("click", function () {
            if (formOrder) {
                formOrder.reset();
            }
            if (areaQrisStruk) {
                areaQrisStruk.innerHTML = "";
                areaQrisStruk.classList.add("sembunyi");
            }
            if (strukOrder) {
                strukOrder.classList.add("sembunyi");
            }
            if (isiKeranjangPanel) {
                isiKeranjangPanel.classList.remove("sembunyi");
            }
            renderInfoPembayaran();
            tutupPanel();
        });
    }

    cekParameterKategori();
    renderInfoPembayaran();
    renderSemua();
})();
