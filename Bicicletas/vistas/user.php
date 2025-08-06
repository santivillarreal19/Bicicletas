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

//PROCESAR MENSAJES DE DATOS DE LA BASE DE DATOS, COMO CANTIDADES
$respuestaChatbot = '';
$mensaje = strtolower(trim($_POST['mensaje']??''));

if (strpos($mensaje, 'bicicletas hay') !== false || strpos($mensaje, 'bicicletas tiene') !== false) {
    $sql = "SELECT COUNT(*) AS total FROM bicicletas";
    $res = mysqli_query($conn,$sql);

    $data = mysqli_fetch_assoc($res);

    $respuestaChatbot = "Tenemos un Total de ". $data['total']." Bicicletas Registradas en Nuestro Sistema";
}
elseif (strpos($mensaje, 'cuantos centros') !== false || strpos($mensaje, 'centros hay') !== false) {
    $sql = "SELECT COUNT(*) AS total FROM centros";
    $res = mysqli_query($conn,$sql);
    $data = mysqli_fetch_assoc($res);

    $respuestaChatbot = "En este momento tenemos un total de ".$data["total"]." Centros Asociados";

}
else {
    $sql = "SELECT * FROM chatbot WHERE pregunta LIKE '%$mensaje%'";
    $res = mysqli_query($conn,$sql);

    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $respuestaChatbot = $row["respuesta"];
    }
    else {
        $respuestaChatbot = "Lo siento, No se Encontraron Respuestas 🥹";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Seleccionar Centro</title>
    <link rel="stylesheet" href="../css/estilo.css" />
    <style>
        .contenedor {
            padding: 30px;
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }
        .form-centro {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .form-centro select, .form-centro button {
            padding: 10px;
            font-size: 16px;
        }
        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #2c3e50;
        }

        .chatbot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 320px;
            background-color: #ffffff;
            border: 2px solid #ddd;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 15px;
            z-index: 999;
            font-family: sans-serif;
        }
        .chatbot-container h4 {
            margin-top: 0;
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .chatbot-container form {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }
        .chatbot-container input[type="text"] {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        .chatbot-container button {
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .chatbot-container button:hover {
            background-color: #1f2d3a;
        }
        .respuesta-chatbot {
            background-color: #e0f7fa;
            border: 1px solid #26c6da;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #2c3e50;
        }

        @media screen and (max-width: 600px) {
            .chatbot-container {
                width: 95%;
                right: 10px;
                left: 10px;
                bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Escoge el centro para ver el catálogo</h2>
        <form action="../backend/catalogo.php" method="post" class="form-centro">
            <label for="centro">Centro:</label>
            <select name="centro" id="centro" required>
                <option value="">-- Selecciona un centro --</option>
                <?php
                $sql = "SELECT * FROM centros";
                $stmt = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($stmt)) {
                    echo '<option value="' . $row["id_centro"] . '">' . $row["nombre"] . '</option>';
                }
                ?>
            </select>
            <button type="submit">Ver Catálogo</button>
        </form>
        <a href="../vistas/prestamos.php">Mis Préstamos</a>
    </div>

    <!-- Chatbot flotante -->
    <div class="chatbot-container">
        <h4>Asistente Virtual</h4>

        <?php if (!empty($respuestaChatbot)): ?>
            <div class="respuesta-chatbot"><?php echo htmlspecialchars($respuestaChatbot); ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <input type="text" name="mensaje" placeholder="Haz una pregunta..." required />
            <button type="submit">Enviar</button>
        </form>
    </div>
</body>
</html>
