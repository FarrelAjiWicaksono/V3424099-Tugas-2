<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "db_tugas_form");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data dari form
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];
$kategori = $_POST['kategori'];
$status = $_POST['status'];
$promo = isset($_POST['promo']) ? implode(", ", $_POST['promo']) : "";
$admin_pass = $_POST['admin_pass']; // hanya contoh penggunaan password

// Query insert
$sql = "INSERT INTO produk (nama, harga, deskripsi, kategori, status, promo) 
        VALUES ('$nama', '$harga', '$deskripsi', '$kategori', '$status', '$promo')";

if (mysqli_query($koneksi, $sql)) {
    echo "Data produk berhasil disimpan! <br>";
    echo "<a href='index.php'>Input lagi</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
