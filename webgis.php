<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Web GIS - Kecamatan di Yogyakarta</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Poppins", Arial, sans-serif;
      margin: 0;
      background: #f5f7fa;
      color: #333;
    }

    header {
      background: linear-gradient(135deg, #4e73df, #1cc88a);
      color: white;
      text-align: center;
      padding: 20px 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    header h1 {
      margin: 0;
      font-size: 28px;
    }

    header h3 {
      margin: 5px 0 0;
      font-weight: normal;
      font-size: 18px;
      opacity: 0.9;
    }

    .container {
      display: flex;
      flex-wrap: wrap; /* agar bisa responsif */
      justify-content: space-between;
      padding: 25px;
      gap: 20px;
    }

    .table-container {
      flex: 1;
      min-width: 350px;
      max-width: 45%;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 15px;
      overflow: auto;
      height: 520px;
      transition: transform 0.2s ease;
    }

    .table-container:hover {
      transform: translateY(-3px);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    th, td {
      padding: 10px 12px;
      border-bottom: 1px solid #e0e0e0;
      text-align: center;
    }

    th {
      background: #4e73df;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1;
    }

    tr:hover {
      background-color: #f1f5ff;
    }

    #map {
      flex: 1;
      min-width: 400px;
      height: 520px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    footer {
      text-align: center;
      font-size: 13px;
      color: #666;
      margin-top: 15px;
      padding-bottom: 20px;
    }

    /* Responsif di layar kecil */
    @media (max-width: 992px) {
      .container {
        flex-direction: column;
      }
      .table-container, #map {
        max-width: 100%;
      }
      #map {
        height: 400px;
      }
    }
  </style>
</head>

<body>
  <header>
    <h1>🌍 Web GIS</h1>
    <h3>Kecamatan di Yogyakarta</h3>
  </header>

  <div class="container">
    <div class="table-container">
      <table>
        <tr>
          <th>Kecamatan</th>
          <th>Latitude</th>
          <th>Longitude</th>
          <th>Luas (km²)</th>
          <th>Jumlah Penduduk</th>
        </tr>

        <?php
        // koneksi ke database
        $conn = new mysqli("localhost", "root", "", "kecamatan");
        if ($conn->connect_error) {
          die("<tr><td colspan='5'>Koneksi gagal: " . $conn->connect_error . "</td></tr>");
        }

        $sql = "SELECT * FROM penduduk";
        $result = $conn->query($sql);
        $markers = [];

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['kecamatan']}</td>
                    <td>{$row['latitude']}</td>
                    <td>{$row['longitude']}</td>
                    <td>{$row['luas']}</td>
                    <td>{$row['jumlah_penduduk']}</td>
                  </tr>";
            $markers[] = $row;
          }
        } else {
          echo "<tr><td colspan='5'>Tidak ada data</td></tr>";
        }

        $conn->close();
        ?>
      </table>
    </div>

    <div id="map"></div>
  </div>

  <footer>
    &copy; Azzahra Reisa Putri | NIM 24/540468/SV/24849
  </footer>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    var map = L.map('map').setView([-7.8, 110.37], 13);

    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var satellite = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
      maxZoom: 20,
      subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
      attribution: '© Google Satellite'
    });

    L.control.layers({
      "OpenStreetMap": osm,
      "Google Satellite": satellite
    }).addTo(map);

    var data = <?php echo json_encode($markers); ?>;

    var bounds = [];
    data.forEach(function(item) {
      var lat = parseFloat(item.latitude);
      var lon = parseFloat(item.longitude);

      var marker = L.marker([lat, lon]).addTo(map);
      marker.bindPopup(
        `<b>${item.kecamatan}</b><br>
        🌐 ${lat.toFixed(4)}, ${lon.toFixed(4)}<br>
        📏 ${item.luas} km²<br>
        👥 ${item.jumlah_penduduk} jiwa`
      );

      marker.on('mouseover', function () { marker.openPopup(); });
      marker.on('mouseout', function () { marker.closePopup(); });
      bounds.push([lat, lon]);
    });

    if (bounds.length > 0) {
      map.fitBounds(bounds);
    }
  </script>
</body>
</html>
