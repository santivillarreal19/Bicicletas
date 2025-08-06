<?php
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

$name = $_POST['name'];
$centro = $_POST['centro'];
$lat = $_POST['latitud'];
$long = $_POST['longitud'];

if ($name != null && $lat !=null && $long != null) {

    if ($centro > 0) {
        AddBici($conn,$name,$centro,$lat,$long);
    }
    else {
    echo '
    <script>
    alert("Asigna un Centro al que corresponde la Bicicleta");
    window.location.href="../vistas/addbici.php";
    </script>
    ';
}

}
else {
    echo '
    <script>
    alert("Información faltante");
    window.location.href="../vistas/addbici.php";
    </script>
    ';
}

?>