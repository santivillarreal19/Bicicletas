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
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

if ($_SERVER["REQUEST_METHOD"]== "GET") {
    $idbici = $_GET['idbici'];
    $iduser = $_GET['iduser'];
}

HacerPrestamo($conn,$idbici,$iduser);
?>
</body>
</html>

