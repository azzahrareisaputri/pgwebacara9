<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kecamatan = $_POST['kecamatan'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $luas = $_POST['luas'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    $conn = new mysqli("localhost", "root", "", "kecamatan");
    if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

    $sql = "INSERT INTO penduduk (kecamatan, latitude, longitude, luas, jumlah_penduduk)
            VALUES ('$kecamatan', '$latitude', '$longitude', '$luas', '$jumlah_penduduk')";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Data berhasil disimpan!<br>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
    echo "<a href='tabel.php'>Kembali ke Tabel</a>";
    $conn->close();
    exit;
}
?>

<h2>Tambah Data Kecamatan</h2>
<form method="POST">
    Kecamatan: <input type="text" name="kecamatan" required><br><br>
    Latitude: <input type="text" name="latitude" required><br><br>
    Longitude: <input type="text" name="longitude" required><br><br>
    Luas (km²): <input type="number" step="0.01" name="luas" required><br><br>
    Jumlah Penduduk: <input type="number" name="jumlah_penduduk" required><br><br>
    <input type="submit" value="Simpan">
</form>

<a href="tabel.php">Kembali</a>