<?php

require_once "../php/funcionesPHP.php";

// Recibir los datos
//$od = limpiar_cadena($_POST['OD']);
$sisO = limpiar_cadena($_POST['sisO']);
$sisD = limpiar_cadena($_POST['sisD']);

$datos = [
    "tipo"=>" ",
    "codigo"=>" ",
    "nombre"=>" ",
    "exactitud"=>0.0,
    "inverso"=>false,
    "uso"=>" ",
    "codigo2"=>" ",
    "nombre2"=>" ",
    "exactitud2"=>0.0,
    "inverso2"=>false,
    "uso2"=>" "
];
$respuesta = array();            


$base = conexion();
//buscar en trandatum
$inv=false;
$encontro=false;
//$cad = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE sisorigen='".$sisO."' AND sisdestino='".$sisD."'";
$cad = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE datumorigen='".$sisO."' AND datumdestino='".$sisD."'";
$consulta=$base->query($cad);
if (!$consulta->rowCount()>0){
    //$cad = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE sisorigen='".$sisD."' AND sisdestino='".$sisO."'";
    $cad = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE datumorigen='".$sisD."' AND datumdestino='".$sisO."'";
    $consulta=$base->query($cad);
    if ($consulta->rowCount()>0){
        $inv=true;
        $encontro=true;
    }
}else{
    $encontro=true;
}
if($encontro){
    $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
    foreach ($resultado as $fila) {
        $datos["tipo"]="dat";
        $datos["codigo"]=$fila["codigo"];
        $datos["nombre"]=$fila["nombre"];
        $datos["exactitud"]=$fila["exactitud"];
        $datos["inverso"]=$inv;
        $cad="SELECT nombre FROM uso WHERE codigo='".$fila["uso"]."'";
        $cons=$base->query($cad);
        $resp=$cons->fetch(PDO::FETCH_DEFAULT);
        if ($cons->rowCount()>0){
            $datos["uso"]=$resp["nombre"];
        }else{
            $datos["uso"]=$fila["uso"];
        }
        $respuesta[]=$datos;
    }
}else{    
    //Cargar transformaciones parametricas
    //$cad = "SELECT codigo,nombre,exactitud,uso FROM tranparametrica WHERE sisorigen='".$sisO."' AND sisdestino='".$sisD."'";
    $cad = "SELECT codigo,nombre,exactitud,uso FROM tranparametrica WHERE datumorigen='".$sisO."' AND datumdestino='".$sisD."'";
    $consulta=$base->query($cad);
    if($consulta->rowCount()>0){
        $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as $fila) {
            $datos["tipo"]="par";
            $datos["codigo"]=$fila["codigo"];
            $datos["nombre"]=$fila["nombre"];
            $datos["exactitud"]=$fila["exactitud"];
            $datos["uso"]=$fila["uso"];
            $respuesta[]=$datos;
        }
    }else{
        //Cargar transformaciones concatenadas
        //$cad = "SELECT codigo,nombre,exactitud,uso FROM tranconcatenada WHERE sisorigen='".$sisO."' AND sisdestino='".$sisD."'";
        $cad = "SELECT codigo,nombre,exactitud,uso FROM tranconcatenada WHERE datumorigen='".$sisO."' AND datumdestino='".$sisD."'";
        $consulta=$base->query($cad);
        if($consulta->rowCount()>0){
            $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
            foreach ($resultado as $fila) {
                $datos["tipo"]="con";
                $datos["codigo"]=$fila["codigo"];
                $datos["nombre"]=$fila["nombre"];
                $datos["exactitud"]=$fila["exactitud"];
                $datos["uso"]=$fila["uso"];
                $respuesta[]=$datos;
            }
        }
    }
}
//Cargar transformaciones de datum via WGS84
//$cad = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE sisorigen='".$sisO."' AND sisdestino='4979'";
$cad = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE datumorigen='".$sisO."' AND datumdestino='WGS84'";
$consulta=$base->query($cad);
if ($consulta->rowCount()>0){
    $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);
    foreach ($resultado as $fila) {
        //$cad2 = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE sisorigen='".$sisD."' AND sisdestino='4979'";
        $cad2 = "SELECT codigo,nombre,exactitud,uso FROM trandatum WHERE datumorigen='".$sisD."' AND datumdestino='WGS84'";
        $consulta2=$base->query($cad2);
        $resultado2 = $consulta2->fetchAll(PDO::FETCH_ASSOC);
        if ($consulta2->rowCount()>0){
            foreach ($resultado2 as $fila2) {
                $datos["tipo"]="wgs";
                $datos["codigo"]=$fila["codigo"];
                $datos["nombre"]=$fila["nombre"];
                $datos["exactitud"]=$fila["exactitud"];
                $datos["inverso"]=false;
                $cad3="SELECT nombre FROM uso WHERE codigo='".$fila["uso"]."'";
                $cons=$base->query($cad3);
                $resp=$cons->fetch(PDO::FETCH_DEFAULT);
                if ($cons->rowCount()>0){
                    $datos["uso"]=$resp["nombre"];
                }else{
                    $datos["uso"]=$fila["uso"];
                }
                $datos["codigo2"]=$fila2["codigo"];
                $datos["nombre2"]=$fila2["nombre"];
                $datos["exactitud2"]=$fila2["exactitud"];
                $datos["inverso2"]=true;
                $cad3="SELECT nombre FROM uso WHERE codigo='".$fila2["uso"]."'";
                $cons=$base->query($cad3);
                $resp=$cons->fetch(PDO::FETCH_DEFAULT);
                if ($cons->rowCount()>0){
                    $datos["uso2"]=$resp["nombre"];
                }else{
                    $datos["uso2"]=$fila2["uso"];
                }
                $respuesta[]=$datos;
            }
        }
    }
}

$resul= json_encode($respuesta);

echo $resul;

$base = null;