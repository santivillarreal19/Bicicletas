
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

if (!isset($_SESSION['rol'])) {
    echo '
    <script>
    alert("Inicia Sesión para acceder a la vista");
    window.location.href="login.html";
    </script>
    ';
    exit;
} elseif ($_SESSION['rol'] != 2) {
    echo '
    <script>
    alert("Tu rol no es acorde con esta vista");
    window.location.href="login.html";
    </script>
    ';
    exit;
}
$iduser = $_SESSION['iduser'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Catalogos</title>
   <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
   <a href="../vistas/prestamos.php">Mis Prestamos</a>
   <?php
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

$centro = $_POST['centro'];

if ($centro == 0) {
         echo
        '
        <script>
        alert("Escoge un Centro");
        window.location.href = "../vistas/user.php";
        </script>
        ';

        return;
}
else
{
    ?>
    <a href="javascript:history.back()">Volver</a>
    <?php
   EnviarCentro($conn,$centro,$iduser); 
}

 
?>
</body>
</html>
