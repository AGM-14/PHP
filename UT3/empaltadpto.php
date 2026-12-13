<?php
require "functions.php";
set_error_handler("errores");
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
    
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    try{

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("INSERT INTO departamentos (nombre) VALUES (:nombre)");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->execute();

        echo "Departamento añadido correctamente.";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>
</body>
</html>