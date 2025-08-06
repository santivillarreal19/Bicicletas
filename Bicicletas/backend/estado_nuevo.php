<?php
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

$estado = $_POST['newstatus'];
$id = $_POST['id'];

if ($estado == 0) {
    echo 
    '
    <script>
    alert("Asigna Un estado");
    window.location.href="../vistas/admin.php";
    </script>
    ';
}
else {
    ActualizarStatus($conn,$estado,$id);
}
?>