<?php

$s = getenv("HOST_DB");
$u = getenv("HOST_USER");
$c = getenv("HOST_PASS");
$db = getenv("HOST_NAME_DB");
$port = getenv("HOST_PORT");

$conn = new mysqli($s,$u,$c,$db,$port) or die("ERROR EN LA CONEXION");


?>
