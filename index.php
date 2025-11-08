<?php
// ====== KONEKSI DATABASE ======
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "kecamatan";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari tabel penduduk
$sql = "SELECT * FROM penduduk";
$result = $conn->query($sql);

$markers = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $markers[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Kecamatan</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
        }
        #map {
            width: 100%;
            height: 100vh;
        }
    </style>
</head>

<body>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // Inisialisasi peta
        var map = L.map('map').setView([-7.8, 110.37], 13);

        // ====== BASEMAPS ======
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>'
        });

        var satellite = L.tileLayer(
            'https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                attribution: 'Google Satellite'
            }
        );

        // Default basemap
        satellite.addTo(map);

        // Tambahkan kontrol ganti peta
        var baseMaps = {
            "OpenStreetMap": osm,
            "Satelit (Google)": satellite
        };
        L.control.layers(baseMaps).addTo(map);

        // ====== MARKER DARI DATABASE ======
        var markers = <?php echo json_encode($markers); ?>;

        markers.forEach(function(item) {
            if (item.latitude && item.longitude) {
                var marker = L.marker([item.latitude, item.longitude]).addTo(map);

                // Popup info utama
                marker.bindPopup(`
                    <b>${item.kecamatan}</b><br>
                    Luas: ${item.luas} km²<br>
                    Penduduk: ${item.jumlah_penduduk}<br>
                    Koordinat: ${item.latitude}, ${item.longitude}
                `);

                // Tooltip saat diarahkan
                marker.bindTooltip(
                    `${item.kecamatan}<br>(${item.latitude}, ${item.longitude})`,
                    {permanent: false, direction: "top"}
                );
            }
        });

        // Tambahkan skala peta
        L.control.scale({imperial: false, position: 'bottomright'}).addTo(map);
    </script>
</body>
</html>
