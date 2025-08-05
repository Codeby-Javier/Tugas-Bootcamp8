// Validasi form menggunakan JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formProduk');
    const namaProduk = document.getElementById('nama_produk');
    const harga = document.getElementById('harga');
    const deskripsi = document.getElementById('deskripsi');

    form.addEventListener('submit', function(event) {
        let formIsValid = true;

        // Validasi Nama Produk
        if (namaProduk.value.trim() === '') {
            namaProduk.classList.add('is-invalid');
            formIsValid = false;
        } else {
            namaProduk.classList.remove('is-invalid');
        }

        // Validasi Harga
        if (harga.value.trim() === '' || parseFloat(harga.value) <= 0) {
            harga.classList.add('is-invalid');
            formIsValid = false;
        } else {
            harga.classList.remove('is-invalid');
        }

        // Validasi Deskripsi
        if (deskripsi.value.trim() === '') {
            deskripsi.classList.add('is-invalid');
            formIsValid = false;
        } else {
            deskripsi.classList.remove('is-invalid');
        }

        // Jika ada validasi yang gagal, cegah form dikirim
        if (!formIsValid) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, false);
});