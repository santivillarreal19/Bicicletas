<?php
    require_once('../conexion/conexion.php');
    require_once('../modelo/funciones.php');

    $idbi = $_GET['idbici'];

    Devolucion($conn,$idbi);

?>