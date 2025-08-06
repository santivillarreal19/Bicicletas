<?php

require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

$email = $_POST['emailLogin'];
$pass = $_POST['contraLogin'];

ValidateLogin($conn,$email,$pass)




?>