<?php
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

$name = $_POST['nombre'];
$direccion = $_POST['direccion'];

if ($name == null || $direccion == null) {
    echo
    '
    <script>
    alert("Rellena Los Campos");
    window.location.href="../vistas/addcentro.php";
    </script>
    ';
    exit();
}
else {
    AddCentro($conn,$name,$direccion);
}
?>