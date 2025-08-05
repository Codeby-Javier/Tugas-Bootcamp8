<?php
// Koneksi ke database
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "tugas_php";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil kategori jika ada
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Query ambil produk
if ($kategori) {
    $stmt = $conn->prepare("SELECT * FROM produk WHERE deskripsi LIKE ?");
    $search = "%" . $kategori . "%";
    $stmt->bind_param("s", $search);
} else {
    $stmt = $conn->prepare("SELECT * FROM produk");
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="text-center mb-4">Daftar Produk</h2>

    <!-- Filter -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" class="form-control" name="kategori" placeholder="Cari berdasarkan kategori/deskripsi..." value="<?= htmlspecialchars($kategori) ?>">
            <a href="Tugas_8.html" class="btn btn-success mb-3">+ Tambah Produk</a>
            <button class="btn btn-primary" type="submit">Filter</button>
            <a href="Produk_Tugas_8.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="row">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
             <div class="card h-100 shadow-sm">
    <!-- Gambar produk -->
    <img src="https://via.placeholder.com/150" class="card-img-top" alt="Gambar Produk">
    
    <!-- Konten produk -->
    <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($row['nama_produk']) ?></h5>
        <h6 class="card-subtitle mb-2 text-muted">Rp<?= number_format($row['harga'], 0, ',', '.') ?></h6>
        <p class="card-text"><?= htmlspecialchars($row['deskripsi']) ?></p>
    </div>
</div>

            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
