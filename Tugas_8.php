<?php
// TUGAS DASAR PHP: Koneksi dan proses data form

// Konfigurasi Database
$servername = "localhost";
$username   = "root"; // Sesuaikan dengan username MySQL Anda
$password   = "";     // Sesuaikan dengan password MySQL Anda
$dbname     = "tugas_php"; // Ganti dengan nama database Anda

// Buat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// TUGAS VALIDASI: Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form dan bersihkan (sanitize)
    $nama_produk = trim($_POST['nama_produk']);
    $harga       = trim($_POST['harga']);
    $deskripsi   = trim($_POST['deskripsi']);

    // Validasi Sisi Server
    $pesan_error = [];
    if (empty($nama_produk)) {
        $pesan_error[] = "Nama produk tidak boleh kosong.";
    }
    if (empty($harga) || !is_numeric($harga) || $harga <= 0) {
        $pesan_error[] = "Harga harus berupa angka dan lebih dari 0.";
    }
    if (empty($deskripsi)) {
        $pesan_error[] = "Deskripsi tidak boleh kosong.";
    }

    // Tampilkan hasil
    if (empty($pesan_error)) {
        // Jika validasi sukses, simpan data ke database
        $sql = "INSERT INTO produk (nama_produk, harga, deskripsi) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sds", $nama_produk, $harga, $deskripsi); // s = string, d = double, s = string

        if ($stmt->execute()) {
            // Jika berhasil disimpan
            echo "<!DOCTYPE html><html><head><title>Sukses</title><link href='Tugas_8.css' rel='stylesheet'><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head><body><div class='container my-5 text-center'><div class='alert alert-success' role='alert'>Data produk berhasil disimpan ke database!</div><a href='Tugas_8.html' class='btn btn-primary'>Kembali ke Form</a></div></body></html>";
        } else {
            // Jika gagal
            echo "<!DOCTYPE html><html><head><title>Gagal</title><link href='Tugas_8.css' rel='stylesheet'><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head><body><div class='container my-5 text-center'><div class='alert alert-danger' role='alert'>Error: " . $stmt->error . "</div><a href='8.html' class='btn btn-warning'>Kembali ke Form</a></div></body></html>";
        }

        $stmt->close();
    } else {
        // Jika ada error validasi
        echo "<!DOCTYPE html><html><head><title>Validasi Gagal</title><link href='Tugas_8.css' rel='stylesheet'><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head><body><div class='container my-5'><div class='alert alert-danger' role='alert'><h4>Validasi Gagal!</h4><ul>";
        foreach ($pesan_error as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul></div><a href='Tugas_8.html' class='btn btn-warning'>Kembali ke Form</a></div></body></html>";
    }

} else {
    // Jika diakses langsung
    echo "<!DOCTYPE html><html><head><title>Akses Ditolak</title><link href='Tugas_8.css' rel='stylesheet'><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head><body><div class='container my-5 text-center'><div class='alert alert-info' role='alert'>Akses ditolak. Silakan isi form terlebih dahulu.</div><a href='Tugas_8.html' class='btn btn-primary'>Kembali ke Form</a></div></body></html>";
}

$conn->close();
?>