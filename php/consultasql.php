<?php

require_once "../php/funcionesPHP.php";

$cadena = $_GET['seleccion'];
$base = conexion();
$consulta = $base->query($cadena);

if($consulta->rowCount()>1){
    $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
}else{
    $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
}

$resul= json_encode($resultado);

echo $resul;
$base=null;
