<?php
$lat = $_GET['lat'] ?? '';
$lng = $_GET['long'] ?? '';
$nombre = $_GET['nomb'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ubicación de la Bicicleta</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #2c3e50;
        }

        #map {
            height: 500px;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        .btn-volver {
            margin-top: 25px;
            display: block;
            width: fit-content;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-volver:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Ubicación de la bicicleta "<?php echo htmlspecialchars($nombre); ?>"</h2>
        <div id="map"></div>
        <a href="javascript:history.back()" class="btn-volver">← Volver</a>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const lat = parseFloat("<?php echo $lat; ?>");
        const lng = parseFloat("<?php echo $lng; ?>");

        const map = L.map('map').setView([lat, lng], 17);

        setTimeout(() => {
            map.invalidateSize();
        }, 100);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup("<?php echo htmlspecialchars($nombre); ?>")
            .openPopup();
    </script>
</body>
</html>
