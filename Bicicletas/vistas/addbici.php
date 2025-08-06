
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['rol'])) {
    echo '
    <script>
    alert("Inicia Sesion Para Acceder a la Vista");
    window.location.href="login.html";
    </script>
    ';
    
}
elseif ($_SESSION['rol'] != 1) {
    echo '
    <script>
    alert("Tu Rol No es Acorde con esta Vista");
    window.location.href="login.html";
    </script>
    ';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seleccionar ubicación de bicicleta</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map { height: 350px; width: 100%; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Registrar Bicicleta</h2>

<a href="../backend/log_out.php">Cerrar Sesión</a>
<a href="../vistas/admin.php">Volver Atrás</a>

<form action="../backend/addbici.php" method="POST">
    <label>Nombre de la bicicleta:</label>
    <input type="text" name="name" placeholder="Nombre" required><br><br>

    <select name="centro" id="">
        <option value="0">Centro de Bicicletas</option>
        <?php
        require_once('../conexion/conexion.php');
        $sql = "SELECT * FROM centros";
        $stmt = mysqli_query($conn,$sql);

        while ($row = mysqli_fetch_assoc($stmt)) {
            echo "<option value=".$row['id_centro'].">".$row['nombre']."</option>";
        }
        ?>
    </select>

    <input type="hidden" name="latitud" id="latitud">
    <input type="hidden" name="longitud" id="longitud">

    <div id="map"></div>

    <p>Haz clic en el mapa para seleccionar la ubicación de la bicicleta.</p>

    <button type="submit">Registrar</button>
</form>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
let map = L.map('map').setView([4.710989, -74.072090], 13); // Bogotá como punto inicial

// Cargar tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

let marker;

// Intentar usar ubicación del usuario
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {
        let lat = position.coords.latitude;
        let lng = position.coords.longitude;
        map.setView([lat, lng], 15);
    });
}

// Al hacer clic en el mapa
map.on('click', function(e) {
    let lat = e.latlng.lat.toFixed(6);
    let lng = e.latlng.lng.toFixed(6);

    // Mostrar marcador
    if (marker) {
        marker.setLatLng(e.latlng);
    } else {
        marker = L.marker(e.latlng).addTo(map);
    }

    marker.bindPopup(`Lat: ${lat}<br>Lng: ${lng}`).openPopup();

    // Guardar en inputs ocultos
    document.getElementById('latitud').value = lat;
    document.getElementById('longitud').value = lng;
});
</script>

</body>
</html>
