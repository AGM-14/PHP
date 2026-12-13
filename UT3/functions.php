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



 ?>