<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "empresa";

$mensaje = "";
$departamentos = [];

try {
    // 1. Conexión
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Si se envió el formulario, recoger parámetros e insertar
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $dni = $_POST['dni'];
        $nombre = $_POST['nombre'];
        $cod_dpto = $_POST['cod_dpto'];
        $fecha_ini = $_POST['fecha_ini'];

        $conn->beginTransaction();

        // Insert en empleado
        $nuevo_empleado = $conn->prepare("INSERT INTO empleado (dni, nombre) VALUES (:dni, :nombre)"
        );
        $nuevo_empleado->bindParam(':dni', $dni);
        $nuevo_empleado->bindParam(':nombre', $nombre);
        $nuevo_empleado->execute();

        // Insert en departamento_empleado
        $nuevo_empleado = $conn->prepare("INSERT INTO departamento_empleado (cod_dpto, dni, fecha_ini)
                                          VALUES (:cod_dpto, :dni, :fecha_ini)"
        );
        $nuevo_empleado->bindParam(':cod_dpto', $cod_dpto);
        $nuevo_empleado->bindParam(':dni', $dni);
        $nuevo_empleado->bindParam(':fecha_ini', $fecha_ini);
        $nuevo_empleado->execute();

        $conn->commit();
        $mensaje = "Empleado dado de alta correctamente";
    }

    // 3. Departamentos para el desplegable
    $nuevo_empleado = $conn->query("SELECT cod_dpto, nom_Dpto FROM departamento ORDER BY nom_Dpto");
    $departamentos = $nuevo_empleado->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    $mensaje = "Error: " . $e->getMessage();
}

$conn = null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de empleado</title>
</head>
<body>
    <h1>Alta de empleado</h1>

    <?php if ($mensaje != ""): ?>
        <p><strong><?= htmlspecialchars($mensaje) ?></strong></p>
    <?php endif; ?>

    <form method="post" action="">
        <p>DNI: <input type="text" name="dni" maxlength="9" required></p>
        <p>Nombre: <input type="text" name="nombre" maxlength="40" required></p>
        <p>Departamento:
            <select name="cod_dpto" required>
                <option value="">-- Elige un departamento --</option>
                <?php foreach ($departamentos as $d): ?>
                    <option value="<?= htmlspecialchars($d['cod_dpto']) ?>">
                        <?= htmlspecialchars($d['nom_Dpto']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Fecha de alta: <input type="date" name="fecha_ini" required></p>
        <p><input type="submit" value="Dar de alta"></p>
    </form>
</body>
</html>