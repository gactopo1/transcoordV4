<?php

require_once "../php/funcionesPHP.php";
require_once "../php/scrObj.php";
require_once "../php/trandatumObj.php";
require_once "../php/tranconcatenadaObj.php";
require_once "../php/tranparametricaObj.php";
require_once "../php/funcionesgeo.php";

$dato = [
    'ela' => 0.0,
    'nlo' => 0.0,
    'z' => 0.0,
    'h' => 0.0
];

$datosO = [];
$datosD = [];

// Recibir los datos
$od = limpiar_cadena($_POST['OD']);
$tipoO = limpiar_cadena($_POST['tipoO']);
$sisO = limpiar_cadena($_POST['sisO']);
$tipoD = limpiar_cadena($_POST['tipoD']);
$sisD = limpiar_cadena($_POST['sisD']);
$transcod = limpiar_cadena($_POST['transcod']);
$transcod2 = limpiar_cadena($_POST['transcod2']);
$transtip = limpiar_cadena($_POST['transtip']);
$transinv = ($_POST['transinv']==='true' ? true : false );
$transinv2 = ($_POST['transinv2']==='true' ? true : false );
$transfechaO = limpiar_cadena($_POST['transfechaO']);
$transfechaD = limpiar_cadena($_POST['transfechaD']);
$datosJSON = $_POST['datos'];
$datosarray = json_decode($datosJSON, true);
if ($datosarray === null){
    echo "Error al decodificar el JSON";
}else{
    foreach ($datosarray as $dato) {
        if (isset($dato['z'])){
            $valorz=$dato['z'];
        }else{
            $valorz=0;
        }
        if (isset($dato['h'])){
            $valorh=$dato['h'];
        }else{
            $valorh=0;
        }
        $datoNuevo=[
            'ela' => $dato['ela'],
            'nlo' => $dato['nlo'],
            'z' => $valorz,
            'h' => $valorh
        ];
        $datosO[] = $datoNuevo;
    }
}

$result = [
    'ela' => 0.0,
    'nlo' => 0.0,
    'z' => 0.0,
    'h' => 0.0
];
$resultados = [];

$scrO = new scrObj();
$scrD = new scrObj();
$trandat = new trandatumObj();
$trancon = new tranconcatenadaObj();
$tranpar = new tranparametricaObj();
//$uniPar=array();
$tranwgs = [];
$unidad=[
    "linuni"=>0.0,
    "anguni"=>0.0,
    "escuni"=>0.0
];

$unidadesO = [
    "linunisemi" => 0.0,
    "angunipri" => 0.0,
    "anguni" => 0.0,
    "linuni" => 0.0,
    "escuni" => 0.0
];
$unidadesD = [
    "linunisemi" => 0.0,
    "angunipri" => 0.0,
    "anguni" => 0.0,
    "linuni" => 0.0,
    "escuni" => 0.0
];

$base = conexion(); // Conexión a la base de datos

//obtener datos de sistema origen
switch ($tipoO){
    case "geocentricas":
        $cad="SELECT siscoorgeocentricas.*,elipsoides.semimayor,elipsoides.semimenor,elipsoides.invflattening,elipsoides.linuni AS linunisemi, ".
            "primeridiano.longitud AS primeridiano, primeridiano.anguni AS angunipri FROM siscoorgeocentricas ".
            "JOIN datumhor ON siscoorgeocentricas.datumhor=datumhor.codigo ".
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo ".
            "JOIN primeridiano ON datumhor.priMeridiano=primeridiano.codigo ".
            "WHERE siscoorgeocentricas.codigo='".$sisO."'";
        break;
    case "geodesicas":
        $cad= "SELECT siscoorgeodesicas.*,elipsoides.semimayor,elipsoides.semimenor,elipsoides.invflattening,elipsoides.linuni AS linunisemi, ".
            "primeridiano.longitud AS primeridiano, primeridiano.anguni AS angunipri FROM siscoorgeodesicas ".
            "JOIN datumhor ON siscoorgeodesicas.datumhor=datumhor.codigo JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo ".
            "JOIN primeridiano ON datumhor.priMeridiano=primeridiano.codigo  WHERE siscoorgeodesicas.codigo='".$sisO."'";
        break;
    case "proyectadas":
        $cad="SELECT siscoorproyectadas.*,elipsoides.semimayor,elipsoides.semimenor,elipsoides.invflattening,elipsoides.linuni AS linunisemi, ".
            "primeridiano.longitud AS primeridiano, primeridiano.anguni AS angunipri FROM siscoorproyectadas ".
            "JOIN datumhor ON siscoorproyectadas.datumhor=datumhor.codigo ".
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo ".
            "JOIN primeridiano ON datumhor.priMeridiano=primeridiano.codigo ".
            "WHERE siscoorproyectadas.codigo='".$sisO."'";
        break;
}

$consulta = $base->query($cad);
$fila = $consulta->fetch(PDO::FETCH_ASSOC);
if($fila){
    // Acceder a cada columna de la fila
    $scrO->tipo=$tipoO;
    $scrO->sistema = $sisO;
    $scrO->datum = $fila["datumhor"];
    $scrO->semimayor = $fila["semimayor"];
    if($fila["invflattening"]>0){
        $scrO->aplanamiento = 1 / $fila["invflattening"];
    }else{
        $scrO->aplanamiento=faplanamientoAE($fila["semimayor"],$fila["semimenor"]);
    }
    if($fila["semimenor"]>0){
        $scrO->semimenor = $fila["semimenor"];
    }else{
        $scrO->semimenor = fsemimenorAF($fila["semimayor"],$scrO->aplanamiento);
    }
    $unidadesO["linunisemi"]=$fila["linunisemi"];
    $unidadesO["angunipri"]=$fila["angunipri"];
    $scrO->linunisemi = 1.0;
    $scrO->primeridiano = $fila["primeridiano"];
    $scrO->angunipri = 1.0;
    $scrO->anguni = 1.0;
    $scrO->linuni = 1.0;
    $scrO->escuni = 1.0;
    if ($tipoO==="proyectadas"){
        $scrO->geodesicas = $fila["geodesicas"];
        $scrO->proyeccion = $fila["proyeccion"];
        $scrO->falsoeste = $fila["fe"];
        $scrO->falsonorte = $fila["fn"];
        $scrO->elevacion = $fila["elevacion"];
        $scrO->radioesfera = $fila["radio"];
        $scrO->factorescala = $fila["facesc"];
        $scrO->longitudorigen = $fila["lo0"];
        $scrO->latitudorigen = $fila["la0"];
        $scrO->paraleloestandar1 = $fila["la1"];
        $scrO->paraleloestandar2 = $fila["la2"];
        $scrO->azimuth = $fila["az"];
        $scrO->azimuthskew = $fila["azskew"];
        $scrO->angulorot = $fila["angrot"];
        $scrO->parametros = $fila["parametros"];
        $unidadesO["anguni"] = $fila["anguni"];
        $unidadesO["linuni"] = $fila["linuni"];
        $unidadesO["escuni"] = $fila["escuni"];
    }
}

//obtener datos de sistema destino
switch ($tipoD){
    case "geocentricas":
        $cad="SELECT siscoorgeocentricas.*,elipsoides.semimayor,elipsoides.semimenor,elipsoides.invflattening,elipsoides.linuni AS linunisemi, ".
            "primeridiano.longitud AS primeridiano, primeridiano.anguni AS angunipri FROM siscoorgeocentricas ".
            "JOIN datumhor ON siscoorgeocentricas.datumhor=datumhor.codigo ".
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo ".
            "JOIN primeridiano ON datumhor.priMeridiano=primeridiano.codigo ".
            "WHERE siscoorgeocentricas.codigo='".$sisD."'";
        break;
    case "geodesicas":
        $cad="SELECT siscoorgeodesicas.*,elipsoides.semimayor,elipsoides.semimenor,elipsoides.invflattening,elipsoides.linuni AS linunisemi, ".
            "primeridiano.longitud AS primeridiano, primeridiano.anguni AS angunipri FROM siscoorgeodesicas ".
            "JOIN datumhor ON siscoorgeodesicas.datumhor=datumhor.codigo ".
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo ".
            "JOIN primeridiano ON datumhor.priMeridiano=primeridiano.codigo ".
            "WHERE siscoorgeodesicas.codigo='".$sisD."'";
        break;
    case "proyectadas":
        $cad="SELECT siscoorproyectadas.*,elipsoides.semimayor,elipsoides.semimenor,elipsoides.invflattening,elipsoides.linuni AS linunisemi, ".
            "primeridiano.longitud AS primeridiano, primeridiano.anguni AS angunipri FROM siscoorproyectadas ".
            "JOIN datumhor ON siscoorproyectadas.datumhor=datumhor.codigo ".
            "JOIN elipsoides ON datumhor.elipsoide=elipsoides.codigo ".
            "JOIN primeridiano ON datumhor.priMeridiano=primeridiano.codigo ".
            "WHERE siscoorproyectadas.codigo='".$sisD."'";
        break;
}

$consulta = $base->query($cad);
$fila = $consulta->fetch(PDO::FETCH_ASSOC);
if ($fila) {
    // Acceder a cada columna de la fila
    $scrD->tipo=$tipoD;
    $scrD->sistema = $sisD;
    $scrD->datum = $fila["datumhor"];
    $scrD->semimayor = $fila["semimayor"];
    if($fila["invflattening"]>0){
        $scrD->aplanamiento = 1 / $fila["invflattening"];
    }else{
        $scrD->aplanamiento=faplanamientoAE($fila["semimayor"],$fila["semimenor"]);
    }
    if($fila["semimenor"]>0){
        $scrD->semimenor = $fila["semimenor"];
    }else{
        $scrD->semimenor = fsemimenorAF($fila["semimayor"],$scrD->aplanamiento);
    }
    $unidadesD["linunisemi"]=$fila["linunisemi"];
    $unidadesD["angunipri"]=$fila["angunipri"];
    $scrD->linunisemi = 1.0;
    $scrD->primeridiano = $fila["primeridiano"];
    $scrD->angunipri = 1.0;
    $scrD->anguni = 1.0;
    $scrD->linuni = 1.0;
    $scrD->escuni = 1.0;
    if ($tipoD==="proyectadas"){
        $scrD->geodesicas = $fila["geodesicas"];
        $scrD->proyeccion = $fila["proyeccion"];
        $scrD->falsoeste = $fila["fe"];
        $scrD->falsonorte = $fila["fn"];
        $scrD->elevacion = $fila["elevacion"];
        $scrD->radioesfera = $fila["radio"];
        $scrD->factorescala = $fila["facesc"];
        $scrD->longitudorigen = $fila["lo0"];
        $scrD->latitudorigen = $fila["la0"];
        $scrD->paraleloestandar1 = $fila["la1"];
        $scrD->paraleloestandar2 = $fila["la2"];
        $scrD->azimuth = $fila["az"];
        $scrD->azimuthskew = $fila["azskew"];
        $scrD->angulorot = $fila["angrot"];
        $scrD->parametros = $fila["parametros"];
        $unidadesD["anguni"] = $fila["anguni"];
        $unidadesD["linuni"] = $fila["linuni"];
        $unidadesD["escuni"] = $fila["escuni"];
    }
}

//cargar los valores de las unidades
$consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesO["linunisemi"]."'");
$valor = $consulta->fetch(PDO::FETCH_ASSOC);
$scrO->linunisemi = $valor['units'];
$consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesO["angunipri"]."'");
$valor = $consulta->fetch(PDO::FETCH_ASSOC);
$scrO->angunipri = $valor['units'];
if($tipoO==="proyectadas"){
    if($unidadesO["anguni"] !== ""){
        $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesO["anguni"]."'");
        $valor = $consulta->fetch(PDO::FETCH_ASSOC);
        $scrO->anguni = $valor['units'];
    }
    if($unidadesO["linuni"] !== ""){
        $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesO["linuni"]."'");
        $valor = $consulta->fetch(PDO::FETCH_ASSOC);
        $scrO->linuni = $valor['units'];
    }
    if($unidadesO["escuni"] !== ""){
        $consulta = $base->query("SELECT units,abreviatura FROM unidades WHERE codigo='".$unidadesO["escuni"]."'");
        $valor = $consulta->fetch(PDO::FETCH_ASSOC);
        $scrO->escuni = $valor['units'];
    }
}

//convertir valores angulares a grados y luego a radianes, lineales a metros y escalares a unidades
if($scrO->linunisemi>0){$scrO->semimenor = $scrO->semimenor / $scrO->linunisemi;}
if($scrO->linunisemi>0){$scrO->semimayor = $scrO->semimayor / $scrO->linunisemi;}
if($scrO->angunipri>0){$scrO->primeridiano = Radianes($scrO->primeridiano / $scrO->angunipri);}        

if($tipoO==="proyectadas"){
    if($scrO->anguni>0){
        $scrO->longitudorigen = Radianes($scrO->longitudorigen / $scrO->anguni);
        $scrO->latitudorigen = Radianes($scrO->latitudorigen / $scrO->anguni);
        $scrO->paraleloestandar1 = Radianes($scrO->paraleloestandar1 / $scrO->anguni);
        $scrO->paraleloestandar2 = Radianes($scrO->paraleloestandar2 / $scrO->anguni);
        $scrO->azimuth = Radianes($scrO->azimuth / $scrO->anguni);
        $scrO->azimuthskew = Radianes($scrO->azimuthskew / $scrO->anguni);
        $scrO->angulorot = Radianes($scrO->angulorot / $scrO->anguni);
    }
    if($scrO->linuni>0){
        $scrO->falsoeste = $scrO->falsoeste / $scrO->linuni;        
        $scrO->falsonorte = $scrO->falsonorte / $scrO->linuni;        
        $scrO->elevacion = $scrO->elevacion / $scrO->linuni;        
        $scrO->radioesfera = $scrO->radioesfera / $scrO->linuni; 
    }
    if($scrO->escuni>0){$scrO->factorescala = $scrO->factorescala / $scrO->escuni;}
}
//Ajustar el meridiano cenral respecto de primeridiano
if($scrO->primeridiano != 0){
    $scrO->longitudorigen += $scrO->primeridiano;
}

$consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesD["linunisemi"]."'");
$valor = $consulta->fetch(PDO::FETCH_ASSOC);
$scrD->linunisemi = $valor['units'];
$consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesD["angunipri"]."'");
$valor = $consulta->fetch(PDO::FETCH_ASSOC);
$scrD->angunipri = $valor['units'];
if($tipoD==="proyectadas"){
    if($unidadesD["anguni"] !== ""){
        $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesD["anguni"]."'");
        $valor = $consulta->fetch(PDO::FETCH_ASSOC);
        $scrD->anguni = $valor['units'];
    }
    if($unidadesD["linuni"] !== ""){
        $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesD["linuni"]."'");
        $valor = $consulta->fetch(PDO::FETCH_ASSOC);
        $scrD->linuni = $valor['units'];
    }
    if($unidadesD["escuni"] !== ""){
        $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidadesD["escuni"]."'");
        $valor = $consulta->fetch(PDO::FETCH_ASSOC);
        $scrD->escuni = $valor['units'];
    }
}
if($scrD->linunisemi>0){
    $scrD->semimenor = $scrD->semimenor / $scrD->linunisemi;
    $scrD->semimayor = $scrD->semimayor / $scrD->linunisemi;        
}
if($scrD->angunipri>0){$scrD->primeridiano = Radianes($scrD->primeridiano / $scrD->angunipri);}
if($tipoD==='proyectadas'){
    if($scrD->anguni>0){
        $scrD->longitudorigen = Radianes($scrD->longitudorigen / $scrD->anguni);
        $scrD->latitudorigen = Radianes($scrD->latitudorigen / $scrD->anguni);
        $scrD->paraleloestandar1 = Radianes($scrD->paraleloestandar1 / $scrD->anguni);
        $scrD->paraleloestandar2 = Radianes($scrD->paraleloestandar2 / $scrD->anguni);
        $scrD->azimuth = Radianes($scrD->azimuth / $scrD->anguni);
        $scrD->azimuthskew = Radianes($scrD->azimuthskew / $scrD->anguni);
        $scrD->angulorot = Radianes($scrD->angulorot / $scrD->anguni);
    }
    if($scrD->linuni>0){
        $scrD->falsoeste = $scrD->falsoeste / $scrD->linuni;        
        $scrD->falsonorte = $scrD->falsonorte / $scrD->linuni;        
        $scrD->elevacion = $scrD->elevacion / $scrD->linuni;        
        $scrD->radioesfera = $scrD->radioesfera / $scrD->linuni; 
    }
    if($scrD->escuni>0){$scrD->factorescala = $scrD->factorescala / $scrD->escuni;}
}
//Ajustar el meridiano cenral respecto de primeridiano
if($scrD->primeridiano != 0){
    $scrD->longitudorigen += $scrD->primeridiano;
}

//Transformacion de datum
if ($transtip !== ""){
    Switch($transtip){
        //contemplar el caso de "wgs" que implica dos transformaciones via wgs84
        case "wgs":{
            $cad="SELECT * FROM trandatum WHERE codigo='".$transcod."'";
            $cad2="SELECT * FROM trandatum WHERE codigo='".$transcod2."'";
            break;
        }
        case "dat":{
            $cad="SELECT * FROM trandatum WHERE codigo='".$transcod."'";
            break;
        }
        case "con":{
            $cad="SELECT * FROM tranconcatenada WHERE codigo='".$transcod."'";
            break;
        }
        case "par":{
            $cad="SELECT * FROM tranparametrica WHERE codigo='".$transcod."'";
            break;
        }
    }
    $consulta=$base->query($cad);
    $fila=$consulta->fetch(PDO::FETCH_ASSOC);
    Switch($transtip){
        case "wgs":{
            $trandat->codigo=$fila['codigo'];
            $trandat->trans=$fila['transformacion'];
            if ($transinv){
                $trandat->inverso=1;
            }  
            $trandat->dx=$fila['dx'];
            $trandat->dy=$fila['dy'];
            $trandat->dz=$fila['dz'];
            $trandat->xp=$fila['xp'];
            $trandat->yp=$fila['yp'];
            $trandat->zp=$fila['zp'];
            if ($fila['linuni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila['linuni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $trandat->linuni=$valor['units'];
            }else{
                $trandat->linuni=1;
            }
            $trandat->k=$fila['k'];
            $trandat->ds=$fila['ds'];
            if ($fila['escuni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila['escuni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $trandat->escuni=$valor['units'];
            }else{
                $trandat->escuni=1;
            }
            $trandat->rx=$fila['rx'];
            $trandat->ry=$fila['ry'];
            $trandat->rz=$fila['rz'];
            $trandat->drx=$fila['drx'];
            $trandat->dry=$fila['dry'];
            $trandat->drz=$fila['drz'];
            if ($fila['anguni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila['anguni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $trandat->anguni=$valor['units'];
            }else{
                $trandat->anguni=1;
            }
            $trandat->param1=$fila['param1'];
            $trandat->param2=$fila['param2'];
            $tranwgs[]=$trandat;
            $trandat2 = new trandatumObj();
            $consulta2=$base->query($cad2);
            $fila2=$consulta2->fetch(PDO::FETCH_ASSOC);
            $trandat2->codigo=$fila2['codigo'];
            $trandat2->trans=$fila2['transformacion'];
            if ($transinv2){
                $trandat2->inverso=1;
            }  
            $trandat2->dx=$fila2['dx'];
            $trandat2->dy=$fila2['dy'];
            $trandat2->dz=$fila2['dz'];
            $trandat2->xp=$fila2['xp'];
            $trandat2->yp=$fila2['yp'];
            $trandat2->zp=$fila2['zp'];
            if ($fila2['linuni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila2['linuni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $trandat2->linuni=$valor['units'];
            }else{
                $trandat2->linuni=1;
            }
            $trandat2->k=$fila2['k'];
            $trandat2->ds=$fila2['ds'];
            if ($fila2['escuni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila2['escuni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $trandat2->escuni=$valor['units'];
            }else{
                $trandat2->escuni=1;
            }
            $trandat2->rx=$fila2['rx'];
            $trandat2->ry=$fila2['ry'];
            $trandat2->rz=$fila2['rz'];
            $trandat2->drx=$fila2['drx'];
            $trandat2->dry=$fila2['dry'];
            $trandat2->drz=$fila2['drz'];
            if ($fila2['anguni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila2['anguni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $trandat2->anguni=$valor['units'];
            }else{
                $trandat2->anguni=1;
            }
            $trandat2->param1=$fila2['param1'];
            $trandat2->param2=$fila2['param2'];
            $tranwgs[]=$trandat2;
            break;
        }
        case "dat":{
            $trandat->codigo=$fila['codigo'];
            $trandat->trans=$fila['transformacion'];
            if ($transinv){
                $trandat->inverso=1;
            }  
            $trandat->dx=$fila['dx'];
            $trandat->dy=$fila['dy'];
            $trandat->dz=$fila['dz'];
            $trandat->xp=$fila['xp'];
            $trandat->yp=$fila['yp'];
            $trandat->zp=$fila['zp'];
            $trandat->linuni=1;
            $unidad['linuni']=$fila['linuni'];
            $trandat->k=$fila['k'];
            $trandat->ds=$fila['ds'];
            $trandat->escuni=1;
            $unidad['escuni']=$fila['escuni'];
            $trandat->rx=$fila['rx'];
            $trandat->ry=$fila['ry'];
            $trandat->rz=$fila['rz'];
            $trandat->drx=$fila['drx'];
            $trandat->dry=$fila['dry'];
            $trandat->drz=$fila['drz'];
            $trandat->anguni=1;
            $unidad['anguni']=$fila['anguni'];
            $trandat->param1=$fila['param1'];
            $trandat->param2=$fila['param2'];
            break;
        }
        case "con":{
            $trancon->tran1=$fila['tran1'];
            $trancon->tran2=$fila['tran2'];
            $trancon->tran3=$fila['tran3'];
            $trancon->tran4=$fila['tran4'];
            break;
        }
        case "par":{
            $tranpar->trans=$fila['transformacion'];
            $tranpar->a0=$fila['a0'];
            $tranpar->a1=$fila['a1'];
            $tranpar->a2=$fila['a2'];
            $tranpar->b0=$fila['b0'];
            $tranpar->b1=$fila['b1'];
            $tranpar->b2=$fila['b2'];
            $tranpar->linuni=0.0;
            $uniPar=$fila['linuni'];
            $tranpar->param1=$fila['param1'];
            $tranpar->param2=$fila['param2'];
        }
    }
    switch ($transtip){
        case "dat":{
            if ($unidad["anguni"]!==''){
                $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidad["anguni"]."'");
                $valor = $consulta->fetch(PDO::FETCH_ASSOC);
                $trandat->anguni = $valor['units'];
            }
            if ($unidad["linuni"]!==''){
                $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidad["linuni"]."'");
                $valor = $consulta->fetch(PDO::FETCH_ASSOC);
                $trandat->linuni = $valor['units'];
            }
            if ($unidad["escuni"]!==''){
                $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidad["escuni"]."'");
                $valor = $consulta->fetch(PDO::FETCH_ASSOC);
                $trandat->escuni = $valor['units'];
            }
            break;
        }
        case "par":{
            if ($unipar !== ''){
                $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unipar."'");
                $valor = $consulta->fetch(PDO::FETCH_ASSOC);
                $tranpar->linuni = $valor['units'];
            }
        }
    }
}

$base=null;

if ($scrO->tipo === "geodesicas" and $scrD->tipo === "proyectadas"):
    $transcoortipo="geodesproyec";
elseif ($scrO->tipo === "proyectadas" and $scrD->tipo === "geodesicas"):
    $transcoortipo="proyecgeodes";
elseif ($scrO->tipo === "geodesicas" and $scrD->tipo === "geocentricas"):
    $transcoortipo="geodesgeocen";
elseif ($scrO->tipo === "geocentricas" and $scrD->tipo === "geodesicas"):
    $transcoortipo="geocengeodes";
elseif ($scrO->tipo === "geocentricas" and $scrD->tipo === "proyectadas"):
    $transcoortipo="geocenproyec";
elseif ($scrO->tipo === "proyectadas" and $scrD->tipo === "geocentricas"):
    $transcoortipo="proyecgeocen";
elseif ($scrO->tipo === "geodesicas" and $scrD->tipo === "geodesicas"):
    $transcoortipo="geodesgeodes";
elseif ($scrO->tipo === "geocentricas" and $scrD->tipo === "geocentricas"):
    $transcoortipo="geocengeocen";
elseif ($scrO->tipo === "proyectadas" and $scrD->tipo === "proyectadas"):
    $transcoortipo="proyecproyec";
endif;

foreach($datosO as $dato){
    switch ($transcoortipo){
        case "geodesproyec":
            $dato['ela']=$dato['ela'] / $scrO->angunipri;
            $dato['nlo']=$dato['nlo'] / $scrO->angunipri;
            $dato['ela']= Radianes($dato['ela']);
            $dato['nlo']= Radianes($dato['nlo']);
            if($scrD->primeridiano != 0){
                $dato['nlo']=$dato['nlo'] += $scrD->primeridiano;
            }
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato=geodesproyec(true,$scrD,$dato);
            $dato['ela']=$dato['ela']*$scrD->linuni;
            $dato['nlo']=$dato['nlo']*$scrD->linuni; 
            break;
        case "proyecgeodes":
            $dato['ela']=$dato['ela'] / $scrO->linuni;
            $dato['nlo']=$dato['nlo'] / $scrO->linuni;
            $dato=geodesproyec(false,$scrO,$dato);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            if($scrO->primeridiano != 0){
                $dato['nlo']=$dato['nlo'] -= $scrO->primeridiano;
            }
            $dato['ela']=Grados($dato['ela'])*$scrD->angunipri;
            $dato['nlo']=Grados($dato['nlo'])*$scrD->angunipri; 
            break;
        case "geodesgeocen":
            $dato['ela']=$dato['ela'] / $scrO->angunipri;
            $dato['nlo']=$dato['nlo'] / $scrO->angunipri;
            $dato['ela']= Radianes($dato['ela']);
            $dato['nlo']= Radianes($dato['nlo']);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato=geodesgeocen(true,$scrD,$dato);
            $dato['ela']=$dato['ela']*$scrD->linuni;
            $dato['nlo']=$dato['nlo']*$scrD->linuni; 
            $dato['z']=$dato['z']*$scrD->linuni; 
            break;
        case "geocengeodes":
            $dato['ela']=$dato['ela'] / $scrO->linuni;
            $dato['nlo']=$dato['nlo'] / $scrO->linuni;
            $dato['z']=$dato['z'] / $scrO->linuni;
            $dato=geodesgeocen(false,$scrO,$dato);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato['ela']=Grados($dato['ela'])*$scrD->angunipri;
            $dato['nlo']=Grados($dato['nlo'])*$scrD->angunipri; 
            break;
        case "geocenproyec":
            $dato['ela']=$dato['ela'] / $scrO->linuni;
            $dato['nlo']=$dato['nlo'] / $scrO->linuni;
            $dato['z']=$dato['z'] / $scrO->linuni;
            $dato=geodesgeocen(false,$scrO,$dato);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato=geodesproyec(true,$scrD,$dato);
            $dato['ela']=$dato['ela']*$scrD->linuni;
            $dato['nlo']=$dato['nlo']*$scrD->linuni; 
            break;
        case "proyecgeocen":
            $dato['ela']=$dato['ela'] / $scrO->linuni;
            $dato['nlo']=$dato['nlo'] / $scrO->linuni;
            $dato=geodesproyec(false,$scrO,$dato);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato=geodesgeocen(true,$scrD,$dato);
            $dato['ela']=$dato['ela']*$scrD->linuni;
            $dato['nlo']=$dato['nlo']*$scrD->linuni; 
            $dato['z']=$dato['z']*$scrD->linuni; 
            break;
        case "geodesgeodes":
            $dato['ela']=$dato['ela'] / $scrO->angunipri;
            $dato['nlo']=$dato['nlo'] / $scrO->angunipri;
            $dato['ela']= Radianes($dato['ela']);
            $dato['nlo']= Radianes($dato['nlo']);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato['ela']=Grados($dato['ela'])*$scrD->angunipri;
            $dato['nlo']=Grados($dato['nlo'])*$scrD->angunipri; 
            break;
        case "proyecproyec":
            $dato['ela']=$dato['ela'] / $scrO->linuni;
            $dato['nlo']=$dato['nlo'] / $scrO->linuni;
            $dato=geodesproyec(false,$scrO,$dato);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato=geodesproyec(true,$scrD,$dato);
            $dato['ela']=$dato['ela']*$scrD->linuni;
            $dato['nlo']=$dato['nlo']*$scrD->linuni; 
            break;
        case "geocengeocen":    
            $dato['ela']=$dato['ela'] / $scrO->linuni;
            $dato['nlo']=$dato['nlo'] / $scrO->linuni;
            $dato['z']=$dato['z'] / $scrO->linuni;
            $dato=geodesgeocen(false,$scrO,$dato);
            switch($transtip){
                case "wgs":
                    $dato=transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "dat":
                    $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "con":
                    $dato=transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD);
                    break;
                case "par":    
                    $dato=transformarpar($dato,$tranpar,$scrO,$scrD);
            }
            $dato=geodesgeocen(true,$scrD,$dato);
            $dato['ela']=$dato['ela']*$scrD->linuni;
            $dato['nlo']=$dato['nlo']*$scrD->linuni; 
            $dato['z']=$dato['z']*$scrD->linuni;
    }
    $datosD[]=$dato;
}

//RETORNAR EL RESULTADO
echo json_encode($datosD);
