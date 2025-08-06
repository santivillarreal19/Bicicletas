<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<?php

require_once('../conexion/conexion.php');

function ValidateLogin($conn,$email,$pass)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $sql = "SELECT * FROM usuarios WHERE correo = ? AND contrasena = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ss",$email,$pass);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $idrol = $row["id_rol"];
        $iduser = $row["id_usuario"];

        if ($idrol == 1) {
        $_SESSION['rol'] = $idrol;
        $_SESSION['iduser'] = $iduser;
            echo
        '
        <script>
        alert("Administrador");
        window.location.href = "../vistas/admin.php";
        </script>
        ';
        }
        elseif ($idrol == 2) {

        $_SESSION['rol'] = $idrol;
        $_SESSION['iduser'] = $iduser;
        echo
        '
        <script>
        alert("Login Exitoso");
        window.location.href = "../vistas/user.php";
        </script>
        ';
        }
         
    }
    else {
         echo
        '
        <script>
        alert("Usuario No Encontrado");
        window.location.href = "../vistas/login.html";
        </script>
        ';
    }
}

function EnviarCentro($conn,$centro,$iduser)
{
    $estado = 2;
    $sql = "SELECT * FROM bicicletas WHERE id_centro = ? AND id_estado = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ii",$centro,$estado);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    echo"<table class='tabla-admin'>";
    echo "
    <tr>
        <th>Nombre de la Bicicleta</th>
        <th>Acceder a La Ubicación</th>
        <th>Solicitar Prestamo</th>
    </tr>";
    while ($row = mysqli_fetch_assoc($result)) 
    {
        $idbici = $row["id_bicicleta"];
        $lat = $row["latitud"];
        $long = $row["longitud"];
        $nombre = $row["nombre"];
        echo"<tr>";
        echo"<td>".htmlspecialchars($row["nombre"])."</td>";
        echo"<td><a href='../vistas/mapa.php?lat=$lat&long=$long&nomb=$nombre'>Ver Ubicación</a></td>";
        echo"<td><a href='../backend/prestamo.php?idbici=$idbici&iduser=$iduser'>Solicitar</a></td>";
        echo"</tr>";
    }

    echo "</table>";

}

function AdminBicicletas($conn)
{
    $sql = "SELECT b.nombre AS bnom, b.*, c.*, e.*
FROM bicicletas AS b 
	INNER JOIN centros AS c ON b.id_centro = c.id_centro 
	INNER JOIN estado AS e ON b.id_estado = e.id_estado";
    $stmt = mysqli_query($conn,$sql);

    echo "<table class='tabla-admin'>";
    echo "<tr>";
    echo "<th>Nombre de la bicicleta</th>";
    echo "<th>Centro al que Pertenece</th>";
    echo "<th>Estado</th>";
    echo "<th>Ubicación actual</th>";
    echo "<th>Editar Estado</th>";
    echo "</tr>";

    while($row = mysqli_fetch_assoc($stmt))
    {
        $id = htmlspecialchars($row["id_bicicleta"]);
        $nombre = htmlspecialchars($row["nombre"]);
        $lat = htmlspecialchars($row["latitud"]);
        $long = htmlspecialchars($row["longitud"]);
        echo "<tr>";
        echo "<td>".htmlspecialchars($row["bnom"])."</td>";
        echo "<td>".htmlspecialchars($row["nombre"])."</td>";
        echo "<td>".htmlspecialchars($row["estado"])."</td>";
        echo "<td><a href='../vistas/mapa.php?lat=$lat&long=$long&nomb=$nombre'>Ver Ubicación</a></td>";
        echo "<td><a href='../vistas/edit_estado.php?idbici=$id'>Editar</a></td>"; 
    echo "</tr>";
    }
    echo "</table>";
}

function ActualizarStatus($conn,$estado,$id)
{
    $sql = "UPDATE bicicletas SET id_estado = ? WHERE id_bicicleta = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ii",$estado,$id);

    if (mysqli_stmt_execute($stmt)) {
        echo 
        '
        <script>
        alert("Estado Actualizado Con Exito");
        window.location.href="../vistas/admin.php";
        </script>
        ';
    }
}

function AddBici($conn,$name,$centro,$lat,$long)
{

    $idestado = 2;
    $chip = 25;
    $sql = "INSERT INTO bicicletas(nombre, chip_gps, id_centro, id_estado, latitud, longitud) VALUES (?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"siiiss",$name,$chip,$centro,$idestado,$lat,$long);

    if (mysqli_stmt_execute($stmt)) {
        echo
        '
        <script>
        alert("Bicicleta Registrada");
        window.location.href="../vistas/addbici.php";
        </script>
        ';
    }
}

function AddCentro($conn,$name,$direccion)
{
    $sql = "INSERT INTO centros (nombre, direccion) VALUES (?,?)";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ss",$name,$direccion);

    if (mysqli_stmt_execute($stmt)) {
        echo
        '
        <script>
        alert("Registro de Centro Nuevo Realizado");
        window.location.href="../vistas/addcentro.php";
        </script>
        ';
    }

}

function HacerPrestamo($conn,$idbici,$iduser)
{
    $prestamo = 1;
    $sql = "UPDATE bicicletas SET id_estado = ? WHERE id_bicicleta = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ii",$prestamo,$idbici);

    if (mysqli_stmt_execute($stmt)) {
        $fechaini = date('Y-m-d');
        $fechafin = date('Y-m-d', strtotime('+30 days'));
        $sql2 = "INSERT INTO prestamos(id_bicicleta,usuario,fecha_inicio,fecha_fin,id_estado) VALUES(?,?,?,?,?)";
        $stmt2 = mysqli_prepare($conn,$sql2);
        mysqli_stmt_bind_param($stmt2,"iisii",$idbici,$iduser,$fechaini,$fechafin,$prestamo);

        if (mysqli_stmt_execute($stmt2)) {
            echo
        '
        <script>
        alert("Prestamo Realizado Exitosamente");
        window.location.href="../vistas/user.php";
        </script>
        ';
        }
        
    }
}

function VerPrestamos($conn,$iduser)
{
    $sql = "SELECT u.*, p.*, b.*
    FROM usuarios AS u 
	INNER JOIN prestamos AS p ON p.usuario = u.id_usuario 
	INNER JOIN bicicletas AS b ON p.id_bicicleta = b.id_bicicleta
    WHERE u.id_usuario = ?";

    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"i",$iduser);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<table class='tabla-admin'>";
    echo "<tr>";
    echo "<th>Bicicleta</th>";
    echo "<th>Ubicación</th>";
    echo "<th>Devolución</th>";
    echo "</tr>";

    while ($row = mysqli_fetch_assoc($result)) {
    $idbici = htmlspecialchars($row["id_bicicleta"]);
    $lat = htmlspecialchars($row["latitud"]);
    $lng = htmlspecialchars($row["longitud"]);
    $nomb = htmlspecialchars($row["nombre"]);
    echo "<tr>";
    echo "<td>".htmlspecialchars($row["nombre"])."</td>";
    echo "<td><a href='../vistas/mapa.php?lat=$lat&long=$lng&nomb=$nomb'>Visualizar Ubicación</a></td>";
    echo "<td><a href='../backend/devolucion.php?idbici=$idbici'>Devolución del Prestamo</a></td>";
    echo "</tr>";
    }

    echo "</table>";
}

function Devolucion($conn,$idbi)
{

    
    $sql = "DELETE FROM prestamos WHERE id_bicicleta = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"i",$idbi);

    if (mysqli_stmt_execute($stmt)) {
    $est = 2;
    $sql1 = "UPDATE bicicletas SET id_estado = ? WHERE id_bicicleta = ?";
    $stmt1 = mysqli_prepare($conn,$sql1);
    mysqli_stmt_bind_param($stmt1,"ii",$est,$idbi);

    if (mysqli_stmt_execute($stmt1)) {
            echo
        '
        <script>
        alert("Has Devuelto La Bicicleta");
        window.location.href="../vistas/prestamos.php";
        </script>
        ';
    }
    }
}

?>