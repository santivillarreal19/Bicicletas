<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['rol'])) {
    echo
    '
    <script>
    alert("Inicia Sesión Para Acceder");
    window.location.href="login.html";
    </script>
    ';
    return;
}
elseif ($_SESSION['rol'] != 1) {
    echo
    '
    <script>
    alert("Inicia Sesión Para Acceder");
    window.location.href="login.html";
    </script>
    ';
    return;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Centro</title>
</head>
<body>
    
<a href="../backend/log_out.php">Cerrar Sesión</a>
<a href="../vistas/admin.php">Volver Atrás</a>
    
    <form action="../backend/addcenter.php" method="post">
        <input type="text" onkeypress="return event.charCode < 47 || event.charCode > 57" name="nombre" placeholder="Nombre del Centro">
        <input type="text" name="direccion" placeholder="Direccion del Lugar">
        <button type="submit">Registrar</button>
    </form>
</body>
</html>