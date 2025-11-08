<?php
// Konfigurasi koneksi ke MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kecamatan";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Cek apakah tabel penduduk kosong
$check = $conn->query("SELECT COUNT(*) AS total FROM penduduk");
$row = $check->fetch_assoc();

if ($row['total'] == 0) {
    // Tambahkan data contoh otomatis
    $sql_insert = "
        INSERT INTO penduduk (kecamatan, latitude, longitude, luas, jumlah_penduduk) VALUES
        ('Mantrijeron', -7.8206, 110.3648, 2.61, 21000),
        ('Kraton', -7.8099, 110.3651, 1.97, 17500),
        ('Mergangsan', -7.8134, 110.3737, 2.14, 23000),
        ('Gondokusuman', -7.7826, 110.3777, 3.31, 29000),
        ('Jetis', -7.7897, 110.3641, 2.87, 26000);
    ";
    $conn->query($sql_insert);
}

// Ambil data dari tabel penduduk
$sql = "SELECT * FROM penduduk";
$result = $conn->query($sql);

// CSS biar tabel rapi
echo "<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
}
h2 {
    color: #222;
}
table {
    border-collapse: collapse;
    width: 80%;
}
th, td {
    border: 1px solid #777;
    padding: 8px 10px;
    text-align: left;
}
th {
    background-color: #f0f0f0;
}
a {
    text-decoration: none;
    margin: 0 5px;
}
a.edit {
    color: #007bff;
}
a.hapus {
    color: #d9534f;
}
a:hover {
    text-decoration: underline;
}
</style>";

if ($result->num_rows > 0) {
    echo "<h2>Data Kecamatan</h2>";
    echo "<table>
    <tr>
        <th>Kecamatan</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Luas (km²)</th>
        <th>Jumlah Penduduk</th>
        <th>Aksi</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row["kecamatan"]."</td>
            <td>".$row["latitude"]."</td>
            <td>".$row["longitude"]."</td>
            <td align='right'>".$row["luas"]."</td>
            <td align='right'>".$row["jumlah_penduduk"]."</td>
            <td>
                <a class='edit' href='edit.php?id=".$row["id"]."'>Edit</a> |
                <a class='hapus' href='delete.php?id=".$row["id"]."' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Hapus</a>
            </td>
        </tr>";
    }

    echo "</table>";
} else {
    echo "Tidak ada data.";
}

$conn->close();
?>