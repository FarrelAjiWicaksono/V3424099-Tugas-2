<?php
// Koneksi database
$host = "localhost";
$user = "root";  // default XAMPP
$pass = "";      // default XAMPP kosong
$db   = "db_tugas_form";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data produk
$sql = "SELECT * FROM produk";
$result = $conn->query($sql);

echo "<h2>Daftar Produk</h2>";
echo "<a href='index.php'>+ Tambah Produk</a><br><br>";

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Promo</th>
          </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nama']."</td>
                <td>".$row['harga']."</td>
                <td>".$row['deskripsi']."</td>
                <td>".$row['kategori']."</td>
                <td>".$row['status']."</td>
                <td>".$row['promo']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada data produk.";
}

$conn->close();
?>
