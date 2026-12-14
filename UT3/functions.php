<?php
function errores($errno, $errstr){
    echo "Error: $errstr";
}

function limpiarCampos($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function conectarBD(){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function obtenerCod($conn){
    $stmt = $conn->prepare("SELECT MAX(cod_dpto) FROM departamento");
    $stmt->execute();
    $ultimo = $stmt->fetchColumn();

    if($ultimo == null){
        $codigo = "D001";
    }else{
        $numCod = substr($ultimo, 1);
        $numCod = intval($numCod) + 1;
        $numCod = str_pad($numCod, 3, "0", STR_PAD_LEFT);
        $codigo = "D" . $numCod;
    }
    return $codigo;
}

function altaDep($conn, $nombre, $codigo){
    $stmt = $conn->prepare("INSERT INTO departamento (cod_dpto, nom_Dpto) VALUES (:cod_dpto, :nom_dpto)");
    $stmt->bindParam(':cod_dpto', $codigo);
    $stmt->bindParam(':nom_dpto', $nombre);
    $stmt->execute();
}
?>