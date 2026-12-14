<?php
require "functions.php";
set_error_handler("errores");
$nombre = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta Departamento</title>
</head>
<body>
    <h1>Alta Departamento</h1>
<form action="empaltadpto.php" method="post">
    nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>"><br>
    <input type="submit" value="Añadir" name="añadir">
    <input type="reset" value="Limpiar" name="limpiar"><br>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = limpiarCampos($_POST['nombre']);

    if(empty($nombre)){
        trigger_error("No se ha añadido el departamento: el nombre es obligatorio");
        exit;
    }

    $conn = null;

    try{
        $conn = conectarBD();
        $conn->beginTransaction();

        $codigo = obtenerCod($conn);
        altaDep($conn, $nombre, $codigo);

        $conn->commit();
        echo "Departamento $codigo añadido correctamente.";

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
        if ($conn != null){
            $conn->rollBack();
        }
    }
    $conn = null;
}
?>
</body>
</html>