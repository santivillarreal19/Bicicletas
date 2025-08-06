<?php
require_once('../conexion/conexion.php');
require_once('../modelo/funciones.php');

if (isset($_GET['idbici'])) {
    $idbici = $_GET['idbici'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../backend/estado_nuevo.php" method="post">

    <input type="hidden"name="id" value="<?= $idbici ?>">
    <select name="newstatus" id="">
        <option value="0">- - - - - - - - - - - - - - - - - - - -</option>
        <?php
        $sql = "SELECT * FROM estado WHERE id_estado != $idbici";
        $stmt = mysqli_query($conn,$sql);

        while ($row = mysqli_fetch_assoc($stmt)) {
            echo "<option value=".$row['id_estado'].">".$row['estado']."</option>";
        }
        ?>
    </select>

    <button type="submit">Actualizar</button>

    </form>
</body>
</html>