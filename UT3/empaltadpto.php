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
    $codigo = "";

    if(empty($nombre)){
        trigger_error("El nombre del departamento es obligatorio");
        exit;
    }



    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    try{

        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->beginTransaction();

        $stmt = $conn->prepare("SELECT MAX(cod_dpto) FROM departamento");
        $stmt->execute();
        $ultimo = $stmt->fetchColumn();

        if($ultimo == null){
            $codigo = "D001";
        }else{
        $numCod = substr($ultimo, 1);
        $numCod = intval($numCod) + 1;
        $numCod = str_pad($numCod,3,"0", STR_PAD_LEFT);
        $codigo = "D" . $numCod;
        }

        $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto, nom_Dpto) VALUES (:cod_dpto , :nom_dpto)");
        $stmt->bindParam(':cod_dpto', $codigo);
        $stmt->bindParam(':nom_dpto', $nombre);
        $stmt->execute();

        $conn->commit();
        echo "Departamento añadido correctamente.";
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