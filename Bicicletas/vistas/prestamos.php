<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    echo 
    '
    <script>
    alert("Inicia Sesión Para Acceder");
    </script>
    ';
    return;
}
elseif ($_SESSION['rol'] != 2) {
    echo 
    '
    <script>
    alert("Rol no acorde");
    </script>
    ';
    return;
}

$iduser = $_SESSION['iduser'];

if ($iduser != null) {
    VerPrestamos($conn,$iduser);
}
else {
    echo 
    '
    <script>
    alert("No Hemos podido cargar Los Datos");
    </script>
    ';
}




?>
</body>
</html>