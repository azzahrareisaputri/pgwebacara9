<?php
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) die("❌ ID tidak valid!");
$id = intval($_GET['id']);

$conn = new mysqli("localhost", "root", "", "kecamatan");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$sql = "DELETE FROM penduduk WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    echo "✅ Data berhasil dihapus.";
} else {
    echo "❌ Gagal menghapus data: " . $conn->error;
}

$conn->close();
header("Refresh: 1; URL=tabel.php");
exit;
?>