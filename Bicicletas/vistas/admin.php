<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');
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
<div class="nav-links">
    <a href="../backend/log_out.php">Cerrar Sesión</a> 
    <a href="addbici.php">Registrar una Nueva Bici</a>
    <a href="addcentro.php">Registrar un Centro Nuevo</a>
</div>

<?php
AdminBicicletas($conn);
?>

</body>
</html>

