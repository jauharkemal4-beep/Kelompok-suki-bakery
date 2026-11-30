function validateForm() {
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();
    const error = document.getElementById("errorMessage");

    if (username === "" || password === "") {
        error.textContent = "Username dan Password wajib diisi!";
        return false;
    }

    return true;
}

function validateRegistrasi() {
    const nim = document.getElementById("nim").value.trim();
    const password = document.getElementById("password").value;
    const konfirmasi = document.getElementById("konfirmasi").value;
    const error = document.getElementById("errorMessage");

    if (!/^[0-9]{8}$/.test(nim)) {
        error.textContent = "NIM harus 8 digit angka!";
        return false;
    }

    if (password !== konfirmasi) {
        error.textContent = "Konfirmasi password tidak sama!";
        return false;
    }

    return true;
}
