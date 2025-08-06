<?php
require_once('../conexion/conexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensaje = isset($_POST['mensaje']) ? trim(strtolower($_POST['mensaje'])) : '';
    $respuesta = "Lo siento, no entendí tu mensaje.";

    if (!empty($mensaje)) {
        $busqueda = "%" . $mensaje . "%";
        $sql = "SELECT respuesta FROM chatbot WHERE pregunta LIKE ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $busqueda);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $respuesta_bd);

            if (mysqli_stmt_fetch($stmt)) {
                $respuesta = $respuesta_bd;
            }

            mysqli_stmt_close($stmt);
        } else {
            $respuesta = "Error al preparar la consulta.";
        }
    }

    echo '
        <script>
            alert("Respuesta del asistente: ' . addslashes($respuesta) . '");
            window.history.back();
        </script>
    ';
}
?>
