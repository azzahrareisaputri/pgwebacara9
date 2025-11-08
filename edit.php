<?php
$conn = new mysqli("localhost", "root", "", "kecamatan");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

if (!isset($_GET['id'])) die("❌ ID tidak ditemukan!");
$id = intval($_GET['id']);

// Update data jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kecamatan = $_POST['kecamatan'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $luas = $_POST['luas'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    $sql = "UPDATE penduduk SET kecamatan='$kecamatan', latitude='$latitude', longitude='$longitude',
            luas='$luas', jumlah_penduduk='$jumlah_penduduk' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Data berhasil diperbarui!<br>";
        echo "<a href='tabel.php'>Kembali ke Tabel</a>";
        exit;
    } else {
        echo "❌ Gagal update: " . $conn->error;
    }
}

// Ambil data lama
$result = $conn->query("SELECT * FROM penduduk WHERE id=$id");
if ($result->num_rows == 0) die("Data tidak ditemukan.");
$row = $result->fetch_assoc();
?>

<h2>Edit Data Kecamatan</h2>
<form method="POST">
    Kecamatan: <input type="text" name="kecamatan" value="<?= $row['kecamatan'] ?>"><br><br>
    Latitude: <input type="text" name="latitude" value="<?= $row['latitude'] ?>"><br><br>
    Longitude: <input type="text" name="longitude" value="<?= $row['longitude'] ?>"><br><br>
    Luas (km²): <input type="number" step="0.01" name="luas" value="<?= $row['luas'] ?>"><br><br>
    Jumlah Penduduk: <input type="number" name="jumlah_penduduk" value="<?= $row['jumlah_penduduk'] ?>"><br><br>
    <input type="submit" value="Update">
</form>

<a href="tabel.php">Kembali</a>
