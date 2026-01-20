<?php
require_once 'funcionesgeo.php';
require_once 'proyecciones.php';
require_once 'transformaciones.php';

function conexion() {
    $base = new PDO('mysql:host=localhost;dbname=transcoord', 'root', '');
    return $base;
}

# Limpiar cadenas de texto #
function limpiar_cadena($cadena){
    $cadena=trim($cadena);
    $cadena=stripslashes($cadena);
    $cadena=str_ireplace("<script>", "", $cadena);
    $cadena=str_ireplace("</script>", "", $cadena);
    $cadena=str_ireplace("<script src", "", $cadena);
    $cadena=str_ireplace("<script type=", "", $cadena);
    $cadena=str_ireplace("SELECT * FROM", "", $cadena);
    $cadena=str_ireplace("DELETE FROM", "", $cadena);
    $cadena=str_ireplace("INSERT INTO", "", $cadena);
    $cadena=str_ireplace("DROP TABLE", "", $cadena);
    $cadena=str_ireplace("DROP DATABASE", "", $cadena);
    $cadena=str_ireplace("TRUNCATE TABLE", "", $cadena);
    $cadena=str_ireplace("SHOW TABLES;", "", $cadena);
    $cadena=str_ireplace("SHOW DATABASES;", "", $cadena);
    $cadena=str_ireplace("<?php", "", $cadena);
    $cadena=str_ireplace("?>", "", $cadena);
    $cadena=str_ireplace("--", "", $cadena);
    $cadena=str_ireplace("^", "", $cadena);
    $cadena=str_ireplace("<", "", $cadena);
    $cadena=str_ireplace("[", "", $cadena);
    $cadena=str_ireplace("]", "", $cadena);
    $cadena=str_ireplace("==", "", $cadena);
    $cadena=str_ireplace(";", "", $cadena);
    $cadena=str_ireplace("::", "", $cadena);
    $cadena=trim($cadena);
    $cadena=stripslashes($cadena);
    return $cadena;
}

//Funciones varias
function Radianes($grados) {
    return $grados * M_PI / 180;
}

function Grados($radianes) {
    return $radianes * 180 / M_PI;
}

Function GradGMS($x){
    $a= [0,0,0.0];
    $a[0] = intval($x);
    $a[1] = intval(($x - $a[0]) * 60);
    $a[2] = ((($x - $a[0]) * 60) - $a[1]) * 60;
    return $a;
}

function GMSGrad($x){
    return  $x[0] + ($x[1] / 60) + ($x[2] / 3600);
}

//Funciones de transformacion de datum
function transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD){
    switch($trandat->trans){
        case "10 Parameter Molodensky-Badekas":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = molodenskybadekas($dato,$trandat);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "14 Parameter Time-Dependent (Coordinate Frame Rotation)":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = helmerttimedependant("CFR",$dato,$trandat,$transfechaO,$transfechaD);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "14 Parameter Time-Dependent (Position Vector Rotation)":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = helmerttimedependant("PVR".$dato,$trandat,$transfechaO,$transfechaD);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "3 Parameter Molodensky":
            $dato = molodensky($dato,$trandat,$scrO,$scrD);
            break;
        case "Molodensky Reducido": 
            $dato = molodenskyRed($dato,$trandat,$scrO,$scrD);
            break;
        case "7 Parameter (Coordinate Frame Rotation)":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = helmert("CFR",$dato,$trandat);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "7 Parameter (Position Vector Rotation)":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = helmert("PVR",$dato,$trandat);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "Canadian Velocity Grid":
        case "ED50 To ED87 North Sea":
        case "General Fourth-Order Polynomial":
        case "General Sixth-Order Polynomial":
        case "Geocentric Translation":
            $dato=geodesgeocen(true,$scrO,$dato);
            $dato=geocentrictranslation($dato,$trandat);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "GEOCON":
            $dato=geocon($dato,$trandat);
            break;
        case "KKJ To ETRS89 Finland":
        case "Longitude Rotation":
        case "Madrid to ED50 Polynomial":
            $dato=MadridED50($dato,$trandat);
            break;
        case "Multiple Regression Equation":
        case "NADCON":
            $dato=nadcon($dato,$trandat);
            break;
        case "NADCON5":
            $dato=nadcon5($dato,$trandat);
            break;
        case "NTF To RGF93":
            //formato NTv2
            
        case "NTv1":
            $dato= NTv2($dato, $trandat);
            break;
        case "NTv2":
            $dato= NTv2($dato, $trandat);
            break;
        case "Ordnance Survey Grid":
        case "Time-Specific (Coordinate Frame Rotation)":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = helmerttimespecific("CFR",$dato,$trandat,$scrO,$transfechaO,$transfechaD);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "Time-Specific (Position Vector Rotation)":
            $dato= geodesgeocen(true, $scrO, $dato);
            $dato = helmerttimespecific("PVR",$dato,$trandat,$scrO,$transfechaO,$transfechaD);
            $dato= geodesgeocen(false, $scrD, $dato);
            break;
        case "Tokyo To JGD2000":
            $dato = tokyoJGD($dato,$trandat);
            break;
    }
    return $dato;
}

function transformarpar($dato,$tranpar,$scrO,$scrD){
    switch($tranpar->trans){
        case "Affine Parametric":
        case "General Second-Order Polynomial":
        case "Complex Fourth-Order Polynomial":
        case "Ordnance Survey National Transformation":
    }
    return $dato;
}

function transformarcon($dato,$trancon,$scrO,$scrD,$transfechaO,$transfechaD){
    $unidad=[
        "linuni"=>0.0,
        "anguni"=>0.0,
        "escuni"=>0.0
    ];
    $trandatcon = new trandatumObj;
    $trans = [];
    $trans[]=$trancon->tran1;
    $trans[]=$trancon->tran2;
    $trans[]=$trancon->tran3;
    $trans[]=$trancon->tran4;
    $base= conexion();
    foreach($trans as $cod){
        if($cod !== ""){
            $cad="SELECT * FROM trandatum WHERE codigo='".$cod."'";
            $consulta=$base->query($cad);
            $fila=$consulta->fetch(PDO::FETCH_ASSOC);
            $trandatcon->codigo=$fila['codigo'];
            $trandatcon->trans=$fila['transformacion'];
            $trandatcon->dx=$fila['dx'];
            $trandatcon->dy=$fila['dy'];
            $trandatcon->dz=$fila['dz'];
            $trandatcon->xp=$fila['xp'];
            $trandatcon->yp=$fila['yp'];
            $trandatcon->zp=$fila['zp'];
            $trandatcon->linuni=0.0;
            $unidad['linuni']=$fila['linuni'];
            $trandatcon->k=$fila['k'];
            $trandatcon->ds=$fila['ds'];
            $trandatcon->escuni=0.0;
            $unidad['escuni']=$fila['escuni'];
            $trandatcon->rx=$fila['rx'];
            $trandatcon->ry=$fila['ry'];
            $trandatcon->rz=$fila['rz'];
            $trandatcon->drx=$fila['drx'];
            $trandatcon->dry=$fila['dry'];
            $trandatcon->drz=$fila['drz'];
            $trandatcon->anguni=0.0;
            $unidad['anguni']=$fila['anguni'];
            $trandatcon->param1=$fila['param1'];
            $trandatcon->param2=$fila['param2'];
            $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidad["anguni"]."'");
            $valor = $consulta->fetch(PDO::FETCH_ASSOC);
            $trandatcon->anguni = $valor['units'];
            $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidad["linuni"]."'");
            $valor = $consulta->fetch(PDO::FETCH_ASSOC);
            $trandatcon->linuni = $valor['units'];
            $consulta = $base->query("SELECT units FROM unidades WHERE codigo='".$unidad["escuni"]."'");
            $valor = $consulta->fetch(PDO::FETCH_ASSOC);
            $trandatcon->escuni = $valor['units'];
            $dato=transformardat($dato,$trandat,$scrO,$scrD,$transfechaO,$transfechaD);
        }
    }
    $base=null;
    return $dato;
}

function transformarwgs($dato,$tranwgs,$scrO,$scrD,$transfechaO,$transfechaD){
    $scrWgs = new scrObj();
    $scrWgs->tipo="geodesicas";
    $scrWgs->sistema='4979';
    $scrWgs->datum='WGS84';
    $scrWgs->semimayor=6378137;
    $scrWgs->semimenor=6356752.3142478;
    $scrWgs->aplanamiento=0.00335281066433116;
    $scrWgs->linunisemi=1;
    $scrWgs->angunipri=1;
    $scrWgs->escuni=1;
    $scrWgs->anguni=1;
    $scrWgs->escuni=1;
    $dato = transformardat($dato,$tranwgs[0],$scrO,$scrWgs,$transfechaO,$transfechaD);
    $dato = transformardat($dato,$tranwgs[1],$scrWgs,$scrD,$transfechaO,$transfechaD);
    return $dato;
}

//Funciones de transformacion de coordenadas

function geodesproyec($di,$scrD,$dato){
    switch($scrD->proyeccion){
        case 'Adams Hemisphere in a Square': // proy182a
            $dato=proy182a($di,3,$scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Adams Orthembadic': // proy052
            $dato=proy052($di, $scrD->longitudorigen, $scrD->radioesfera, $scrD->falsonorte , $scrD->falsoeste, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Adams World in a Square I': // proy182a
            $dato=proy182a($di,4,$scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Adams World in a Square II': // proy182a
            $dato=proy182a($di,5,$scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Airy': // proy150
            $dato=proy150($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->paraleloestandar1, $scrD->falsonorte, $scrD->falsoeste, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Aitoff': // proy158
            $dato=proy158($di, $scrD->longitudorigen, $scrD->latitudorigen, $scrD->falsonorte, $scrD->falsoeste, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Alaska 27': // proy079
            $param = explode(",", $scrD->parametros);
            $dato=proy079($di, $param[1], $param[2], $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Alaska 27 Zona 1': // proy078
            $dato=proy078($di, fexentricidadF($scrD->aplanamiento), $scrD->longitudorigen, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Albers Equal Area': // 9822
            $dato=epsg9822($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsonorte, $scrD->falsoeste, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Albers Equal Area Spherical': // proy144
            $dato=proy144($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsonorte, $scrD->falsoeste, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'American Polyconic': // 9818
            $dato=epsg9818($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsonorte, $scrD->falsoeste, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);            
            break;
        case 'Amulet': // proy195
            $dato=proy194("A", $di, $scrD->longitudorigen, $scrD->paraleloestandar1, $scrD->falsonorte, $scrD->falsoeste, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Apian Globular I': // proy173
            $dato=proy173($scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Apian Globular II': // proy174
            $dato=proy174($scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Arden Close': // proy105
            $dato=proy105($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Armadillo': // proy184
            $dato=proy184($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Aspect Adaptative': // proy140
            $dato=proy140($di , floatval($scrD->parametros), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Atlantis': // proy138
            $dato=proy138($di, $scrD->parametros, $scrD->angulorot, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'August Epicycloidal': // proy166
            $dato=proy166($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equal Area': // 9820
            $dato=epsg9820($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equidistant Ecuatorial': // 9831
            $dato=epsg9831($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equidistant Oblicua': // 9831
            $dato=epsg9831($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equidistant Polar': // proy152
            $dato=proy152($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equidistant Spherical Equatorial': // proy153
            $dato=proy153($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equidistant Spherical Oblique': // proy153
            $dato=proy153($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Azimuthal Equidistant Spherical Polar': // proy153
            $dato=proy153($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Babinet': // proy023
            $dato=proy023($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bacon Globular': // proy170
            $dato=proy170($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Baker Dinomic': // proy136
            $dato=proy136($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Balthasart-Maling': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Balthasart-Snyder': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Balthasart Spherical-Mailing': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Balthasart Spherical-Snyder': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Baranyi': // proy189            FALTA
            break;
        case 'Behrmann': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Behrmann Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Belgium 72': // 9803 = 9802 con b=2
            $dato=epsg9802(2, $di, 1,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Berghaus Star': // 
            $dato=proy185($di, intval($scrD->parametros), $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bertin 1953': // proy186
            $dato=proy186($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bipolar Oblique Conic Conformal': // proy111
            $dato=proy111($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Boggs Eumorphic': // proy055
            $dato=proy055($di, $scrD->factorescala,$scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bomford modified Gall': // proy103
            $dato=proy103($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bonne': // 9827
            $dato=epsg9827($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bonne South': // 9828
            $dato=epsg9828($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bonne spherical': // proy116
            $dato=proy116($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsonorte, $scrD->falsoeste, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Boole': // 9802
            $dato=epsg9802(1, $di, 1,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bordone Oval': // proy033
            $dato=proy033($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bottomley': // proy114
            $dato=proy114($di, $scrD->paraleloestandar1, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Braun Cylindrical': // proy013
            $dato=proy013($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Bromley': // proy085
            $dato=proy085($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'BSAM or Kamenetskiy II': // proy013
            $dato=proy013($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Low error pseudocylindrical General Optimization': // proy128
            $dato=proy128($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Low error pseudocylindrical Pointed Pole correct axis ratio': // proy131
            $dato=proy131($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Low error pseudocylindrical Pole 1/2 equator correct axis ratio': // proy130
            $dato=proy130($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Low error pseudocylindrical Pole 1/2 equator': // proy129
            $dato=proy129($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Polyconic Non constrained Optimization': // proy121
            $dato=proy121($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Polyconic Straight equator symmetry about the central meridian': // proy122
            $dato=proy122($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Polyconic Twofold symmetry Equally spaced parallels': // proy124
            $dato=proy124($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Polyconic Twofold symmetry': // proy123
            $dato=proy123($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Polyconic Twofold symmetry Equally spaced parallels Correct ratio of axes': // proy125
            $dato=proy125($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Pseudocylindrical Equally spaced parallels Correct ratio of axes': // proy127
            $dato=proy127($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Canters Minimum error Pseudocylindrical Equally spaced parallels Pole Line': // proy126
            $dato=proy126($di, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Cassini': // 9806
            $dato=epsg9806($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Cassini spherical': // proy014
            $dato=proy014($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Central Cylindrical': // proy005
            $dato=proy005($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Chamberlin Trimetrics': //       FALTA
            break;
        case 'Clarke 1': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1.35, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Clarke 2': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1.65, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Collignon': // proy056
            $dato=proy056($di,  $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Colombia Urban': // 1052
            $dato=epsg1052($di, $scrD->elevacion, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Compact Miller': // proy141
            $dato=proy141($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Conformal of the World in an Ellipse': // proy183
            $dato=proy183($scrD->longitudorigen, $scrD->angulorot, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Conical orthomorphic': // 9801
            $dato=epsg9801(1, $di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Craig': // proy167
            $dato=proy167($di, $scrD->latitudorigen, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Craster Parabolic': // proy045
            $dato=proy045($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Craster rectangular': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
           break;
        case 'Cylindrical Stereographic Spherical': // proy013
            $dato=proy013($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Danish System 34 1999': //       FALTA
            break;
        case 'De Lisle': // proy143
            $dato=proy143($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Deakin Minimum error': // proy137
            $dato=proy137($di, $scrD->factorescala, floatval($scrD->parametros), $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Denoyer Semielliptical': // proy057
            $dato=proy057($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Dépôt de la guerre': // 9827
            $dato=epsg9827($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Die Rechteckige Plattkarte': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Double Stereographic': // proy195
            break;
        case 'E Gradarend and A Niermann minimum linear distortion': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'E Gradarend and A Niermann minimum linear distortion Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'E Grafarend and A Niermann': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'E Grafarend and A Niermann Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert I': // proy025
            $dato=proy025($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert II': // proy026
            $dato=proy026($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert III': // proy027
            $dato=proy027($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert IV': // proy028
            $dato=proy028($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert V': // proy029
            $dato=proy029($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert VI': // proy030
            $dato=proy030($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eckert Greifendorff': // proy156
            $dato=proy156($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Egyseges Orszagos Vetulet': //     FALTA
            $dato=epsg9815($di, 1.5707963267949, 1.5707963267949, 0.99993, 0.822824894309322, 0.332460295324692, 650000, 200000, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Eisenlohr': // proy175
            $dato=proy175($di,  $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Elliptical': // proy023
            $dato=proy023($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equal Area Cylindrical': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equal Area Polynomial': // proy086
            $dato=proy086($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equal Earth': // 1078
            $dato=epsg1078($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equidistant Conic': // proy109
            $dato=proy109($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equidistant Conic Spherical': // proy143
            $dato=proy143($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equidistant Cylindrical': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equidistant Cylindrical  Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Equirectangular': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Erdi Krausz': // proy134
            $dato=proy134($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Fahey': // proy072
            $dato=proy072($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Fairgrieve': // proy138
            $dato=proy138($di, $scrD->parametros, $scrD->angulorot, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Flat Polar Quartic': // proy037
            $dato=proy037($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Foucaut': // proy081
            $dato=proy081($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Foucaut Equal Area': // proy067
            $dato=proy067($di, floatval($scrD->parametros), $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Foucaut Sinusoidal': // proy067
            $dato=proy067($di, floatval($scrD->parametros), $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Foucaut stereographic': // proy068
            $dato=proy068($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Fournier Globular I': // proy172
            $dato=proy172($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Fournier II': // proy087
            $dato=proy087($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gall Orthographic': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gall Orthographic Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gall lsographic': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gall lsographic Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Galls Stereographic': // proy013
            $dato=proy013($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gall Bomford': // proy103
            $dato=proy103($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gall Peters': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gauss Conformal': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gauss conformal conic': // 9802
            $dato=epsg9802(1, $di, 1,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gauss Hannover': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gauss Boaga': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gauss Kruger': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'General Perspective Tilted Case Using Camera Parameters': // proy162
            $param = explode(",", $scrD->parametros); //0- $hv  1-$h0  2-$w en radianes
            $dato=proy162($di, $param[0], $param[1], $param[2], $scrD->azimuth, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h'], 0.0);
            break;
        case 'General Perspective Tilted Case with projective ecuations': // proy163
            $param = explode(",", $scrD->parametros); //0- $hv  1-$h0  2-$w en radianes  3-$ti en radianes  4-$xo  5-y0
            $dato=proy163($di, $param[0], $param[1], $param[2], $param[3], $param[4], $param[5], $scrD->azimuth, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h'], 0.0);
            break;
        case 'General Perspective Vertical Case': // proy161
            $param = explode(",", $scrD->parametros); //0- $hv  1-$h0
            $dato=proy161($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h'], 0.0);
            break;
        case 'Geographic projection': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ginzburg IV TsNIIGAiK Modified Polyconic 1939 1949': // proy119
            $dato=proy119(4, $di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ginzburg IX TsNIIGAiK Modified Polyconic 1966': // proy119
            $dato=proy119(9, $di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ginzburg V TsNIIGAiK Modified Polyconic 1950': // proy119
            $dato=$dato=proy119(5, $di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ginzburg VI BSE Modified Polyconic': // proy119
            $dato=$dato=proy119(6, $di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ginzburg VIII or TsNIIGAiK': // proy082
            $dato=proy082($di, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Gnomonic': // proy148
            $dato=proy148($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Goode Homolosine': // proy031
            $dato=proy031($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'GS50 projection for the 50 states':  //proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'GS50 projection for the 50 states Spherical':  //proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Guam': // 9831
            $dato=epsg9831($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Guam 27': // proy154
            $dato=proy154($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Guyou': // proy182a
            $dato=proy182a($di,1,$scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hammer': // proy155
            $dato=proy155($di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hammer Aitoff': // proy155
            $dato=proy155($di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hammer Wagner': // proy157
            $dato=proy157($di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Harding': // 9801
            $dato=epsg9801(1, $di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hatano Asymmetrical Equal Area': // proy032
            $dato=proy032(1, $di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hatano Symmetrical Equal Area': // proy032
            $dato=proy032(2, $di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'HEALPix': // proy102
            $dato=proy102($di, intval($scrD->parametros), $scrD->factorescala, $scrD->longitudorigen, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hodo Dyer': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
        case 'Hodo Dyer Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hölzel': // proy101
            $dato=proy101($di, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Homalographics': // proy023
            $dato=proy023($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Homolographics': // proy023
            $dato=proy023($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hotine Oblique Mercator Variant B': // 9815
            $dato=epsg9815($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hotine Variante A': // 9812
            $dato=epsg9812($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel I': // proy023
            $dato=proy023($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel II': // proy094
            $dato=proy094($di, 1/18, -1/18, Radianes(90), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel III': // proy094
            $dato=proy094($di, 0.5, 1/18, Radianes(90), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel IV': // proy094
            $dato=proy094($di, 1/12, -1/12, Radianes(90), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel IX': // proy094
            $dato=proy094($di, 2/3, 1/3, Radianes(45), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel VI': // proy042
            $dato=proy094($di, -2/21, 2/21, Radianes(60), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel VII': // proy094
            $dato=proy094($di, 1/12, -1/12, Radianes(60), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel X': // proy094
            $dato=proy094($di, -2/3, 2/3, Radianes(30), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel XI': // proy094
            $dato=proy094($di, 0, -1/9, Radianes(90), 2, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hufnagel XII': // proy094
            $dato=proy094($di, 0, -1/9, Radianes(40), 2.44, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Hyperbolic Cassini-Soldner': // 9833
            $dato=epsg9833($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'James': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1.367, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Kamenetskiy I': // proy013
            $dato=proy013($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Kavraisky V': // proy069
            $dato=proy069($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Kavraisky VI': // proy060
            $dato=proy060($di, 0.866025403784439, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Kavraisky VII': // proy066
            $dato=proy066($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Kharchenko Shabanova': // proy018
            $dato=proy018($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Krovak': // 9819
            $dato=epsg9819($di, $scrD->paraleloestandar1, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Krovak Modified': // 1042
            $dato=epsg1042($di, $scrD->paraleloestandar1, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Krovak Modified North': // 1043
            $dato=epsg1043($di, $scrD->paraleloestandar1, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Krovak North': // 1041
            $dato=epsg1041($di, $scrD->paraleloestandar1, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'La Carte Parallelogrammatique': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'La Hire': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1.70711, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Laborde': // 9813
            $dato=epsg9813($di, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lagrange': // proy165
            $dato=proy165(2, $di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lagrange ecuatorial stereographic': // proy165
            $dato=proy165(1, $di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert 27': // proy108
            $param = explode(",", $scrD->parametros);
            $dato=proy108($di, floatval($param[1]), floatval($param[2]), floatval($param[3]), floatval($param[4]), floatval($param[5]), floatval($param[6]), floatval($param[7]), floatval($param[8]), floatval($param[9]), floatval($param[10]), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Azimuthal Equal Area Spherical': // proy151
            $dato=proy151($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conic Conformal 1SP': //9801
            $dato=epsg9801(1, $di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conformal Conic': // 9802 
            $dato=epsg9802(1, $di, 1,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conformal Conic 2SP Michigan': //9802 con b=3 
            $dato=epsg9802(3, $di, $scrD->factorescala,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conformal Conic Extended': // 9802
            $dato=epsg9802(1, $di, 1,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor + $scrD->elevacion, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conic Conformal 1SP Spherical': // proy107
            $dato=proy107($di, $scrD->factorescala,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conic Conformal 2SP Spherical': // proy107
            $dato=proy107($di, $scrD->factorescala,$scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Conic Conformal 1SP West Orientated': // 9826
            $dato=epsg9801(-1, $di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Cylindrical Equal Area': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Cylindrical Equal Area Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Near Conformal Conic': // 9817
            $dato=epsg9817($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Tangent': // 9801
            $dato=epsg9801(1, $di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lambert Tangent West': //epsg9826 
            $dato=epsg9801(-1, $di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Larrivee': // proy181
            $dato=proy181($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Laskowski Tri Optimal': // proy120
            $param = explode(",", $scrD->parametros);
            $dato=proy120($di, $param[0], $param[1], $param[2], $param[3], $param[4], $param[5], $param[6], $param[7], $param[8], $param[9], $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'lat/lon': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'LEE Conformal of the World in a Triangle': //      FALTA
        case 'Lee Oblated Stereographic for the Pacific Ocean': //proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Littrow': // proy164
            $dato=proy164($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lorgna': // 9820
            $dato=epsg9820($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Lowry': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1.6858, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Loximuthal': // proy033
            $dato=proy033($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Maurer': // proy133
            $dato=proy133($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Mayr Tobler': // proy191
            $dato=proy191($di, floatval($scrD->parametros),  $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde P3': // proy031
            $dato=proy031($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Q3': // proy031
            $dato=proy031($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde S2': // proy031
            $dato=proy031($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde S3': //    FALTA
        case 'McBryde Thomas Flat Polar Parabolic': // proy036
            $dato=proy036($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas Flat Polar Quartic': // proy037
            $dato=proy037($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas Flat Polar Sinusoidal': // proy038
            $dato=proy038($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas I': // proy034
            $dato=proy034($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas II': //    FALTA
        case 'McBryde Thomas III': // proy038
            $dato=proy038($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas IV': // proy037
            $dato=proy037($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas Sine No 1': // proy034
            $dato=proy034($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'McBryde Thomas V': // proy036
            $dato=proy036($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Mecca': // proy167
            $dato=proy167($di, $scrD->latitudorigen, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Mercator': // 9805
            $dato=epsg9805($di, $scrD->paraleloestandar1, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Mercator Spherical': // 1026
            $dato=epsg1026($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Mercator Equal Area': // proy021
            $dato=proy021($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Micronesia Form helipsoidal Oblique aspect': // 9832
            $dato=epsg9832($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Cylindrical': // proy017
            $dato=proy017($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Equirectagular': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Equirectagular  Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller minimum continental scale distortion': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller minimum continental scale distortion Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller minimum overall scale distortion': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller minimum overall scale distortion Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Oblated Stereographic for Europe and Africa': //proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Perspective Compromise': // proy089
            $dato=proy089($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified Stereographic Conformal': // proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified Azimuthal Equidistant': // 9832
            $dato=epsg9832($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified Flamsteed': // 9827
            $dato=epsg9827($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified McBryde Thomas 1': //   FALTA
        case 'Modified Polyconic': // proy113
            $param=explode(",",$scrD->parametros);
            $dato=proy113($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, radianes($param[0]), radianes($param[1]), $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified Stereographic Conformal Spherical': // proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified Stereographic Conformal for USA bounded by near rectangle': //proy160
            $param=explode(",",$scrD->parametros);
            $dato=proy160($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Modified Transverse Mercator Alaska Map': // proy188
            $dato=proy188($di, $scrD->parametros, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Mollweide': // proy023
            $dato=proy023($di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Murdoch I': // proy118
            $dato=proy118(1, $di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->factorescala, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Murdoch II': // proy118
            $dato=proy118(2, $di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->factorescala, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Murdoch III': // proy118
            $dato=proy118(3, $di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->factorescala, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Natural Earth': // proy093
            $dato=proy093($di, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Natural Earth II': // proy139
            $dato = proy139($di, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Near Sided Perspective': // FALTA
        case 'Nell': // proy106
            $dato=proy106($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Nell Hammer': // proy070
            $dato=proy070($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'New Zealand Map Grid': // 9811
            $dato=epsg9811($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Nicolosi Globular': // proy171
            $dato=proy171($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Cylindrical II': // proy088
            $dato=proy088($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Miller Modified Gall': // proy013
            $dato=proy013($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblicua Mercator': // 9812
            $dato=epsg9812($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblicua Mercator Spherical 2 points over central line': // proy002
            $param=explode(",",$scrD->parametros);
            $dato=proy002($di, radianes($param[0]), Radianes($param[1]), $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->factorescala, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblicua Mercator Spherical central point and azimuth of central line': // proy003
            $dato=proy003($di, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Cylindrical Orthomorphic': // 9812
            $dato=epsg9812($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Equidistant cilindrical Spherical 2 points over central line': // proy073
            $param=explode(",",$scrD->parametros);
            $dato=proy073($di, radianes($param[0]), radianes($param[1]), $scrD->factorescala, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Equidistant cilindrical Spherical central point and azimuth of central line': // proy074
            $dato=proy074($di, $scrD->azimuth, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Lambert Cylindrical Equal Area Spherical 2 points over central line': // proy011
            $param=explode(",",$scrD->parametros);
            $dato=proy011($di, radianes($param[0]), radianes($param[1]), $scrD->factorescala, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Lambert Cylindrical Equal Area Spherical central point and azimuth of central line': // proy012
            $dato=proy012($di, $scrD->azimuth, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Lambert Cylindrical Equal Area 2 points over central line': // proy009      FALTA
        case 'Oblique Lambert Cylindrical Equal Area central point and azimuth of central line': // proy010     FALTA
        case 'Oblique Mercator Azimuth': // 9815
            $dato=epsg9815($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oblique Mercator Azimuth Extended': // 9815   
            $dato=epsg9815($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor+$scrD->elevacion, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Optimized Albers': // proy193
            $dato=proy193($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ortelius Oval': // proy176
            $dato=proy176($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Orthographic': // 9840
            $dato=epsg9840($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Orthographic Spherical': // proy149
            $dato=proy149($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Orthophanic': // proy024
            $dato=proy024($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Oxford': // proy132
            $dato=proy132($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Pavlov Polynomial Cylindrical': // proy019
            $dato=proy019($di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Périgonale equal area conic': // proy193
            $dato=proy193($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Perspective Conic': // proy110
            $dato=proy110($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Perspective Cylindrical': // proy005
            $dato=proy005($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Perspective Cylindrical 2SP': // proy080
            $param=explode(",",$scrD->parametros);
            $dato=proy080($di, $scrD->paraleloestandar1, $scrD->latitudorigen, $scrD->longitudorigen, floatval($param[0]), $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Peters-Voxland': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Peters-Mailing': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Peters-Voxland Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Peters-Mailing Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Philbrick SinuMollweide': // proy095
            $dato=proy095($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Pierce Quincuncial': // proy182a
            $dato=proy182a($di,2,$scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Plane chart': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Plate Carrée': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Plate Carrée Spherical': // 1029
            $dato=epsg1029($di,$scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Polar Azimuthal Equal Area': // 9820
            $dato=epsg9820($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Polar Equidistant': // proy152
            $dato=proy152($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Polar Stereographic': // 9829
            $dato=epsg9829($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Polar Stereographic Variant A': // 9810
            $dato=epsg9810($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Polar Stereographic Variant C': // 9830
            $dato=epsg9830($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Polyconic': // 9818
            $dato=epsg9818($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsonorte, $scrD->falsoeste, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);            
            break;
        case 'Popular Visualisation Pseudo Mercator': // 1024
            $dato=epsg1024($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Popular Visualisation Pseudo Mercator Spherical': // proy004
            $dato=proy004($di, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Postel': // proy152
            $dato=proy152($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Projection of Marinus': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ptolemy I': // proy115
            $dato=proy115($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ptolemy II': // proy117
            $dato=proy117($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Ptolemy homeotheric': // proy117
            $dato=proy117($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P1': // proy039
            $dato=proy039($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P1p': // proy040
            $dato=proy040($di, floatval($scrD->parametros), $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P2': // proy041
            $dato=proy041($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P2p': // proy042
            $dato=proy042($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P3': // proy043
            $dato=proy043($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P3p': // proy044
            $dato=proy044($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P4': // proy045
            $dato=proy045($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P4p': // proy046
            $dato=proy046($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P5': // proy047
            $dato=proy047($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P5p': // proy048
            $dato=proy048($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P6': // proy049
            $dato=proy049($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Putnins P6p': // proy050
            $dato=proy050($di, $scrD->longitudorigen,$scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Quartic Autalic': // proy052
            $dato=proy052($di, $scrD->longitudorigen, $scrD->radioesfera, $scrD->falsonorte , $scrD->falsoeste, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Rectangular Polyconic': // proy112
            $dato=proy112($di, $scrD->paraleloestandar1, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Rectified Skew Orthomorphic': // 9812
            $dato=epsg9812($di, $scrD->azimuth, $scrD->angulorot, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Robinson': // proy024
            $dato=proy024($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Sanson Flamsteed': // proy021
            $dato=proy021($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Satellite Tracking': //    FALTA
        case 'Savard Egg': // proy084
            $dato=proy084($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Shield': // proy194
            $dato=proy194("S", $di, $scrD->longitudorigen, $scrD->paraleloestandar1, $scrD->falsonorte, $scrD->falsoeste, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Siemon IV': // proy135
            $dato=proy135($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Simple Cilyndrical': // 1028
            $dato=epsg1028($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Simple equal area homotopy Sinusoidal to Cilindrical equal area': // proy104
            $dato=proy104(false, $di, floatval($scrD->parametros), $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Simple equal area homotopy Cilindrical equal area to sinusoidal': // proy104
            $dato=proy104(true, $di, floatval($scrD->parametros), $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Simple Perspective Cylindrical': // proy005
            $dato=proy005($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Sinucyli': // proy096
            $param=explode(",",$scrD->parametros);
            $dato=proy096($di, intval($param[0]), floatval($param[1]), $scrD->paraleloestandar1, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Sinusoidal': // proy021
            $dato=proy021($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Sinusoidal Spherical': // proy022
            $dato=proy022($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Smyth': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Smyth Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Snyder minimum error flat pole': // proy097
            $dato=proy097($di, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Snyder minimum error pointed pole': // proy098
            $dato=proy098($di, $scrD->longitudorigen, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'SPACE OBLIQUE MERCATOR': //    FALTA
        case 'Stab Werner': // 9827
            $dato=epsg9827($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Stereographic 70': //    9809
            $dato=epsg9809($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Stereographic Equatorial': // 9809
            $dato=epsg9809($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Stereographic Equatorial Spherical': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Stereographic Oblique': // 9809
            $dato=epsg9809($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Stereographic Oblique Spherical': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Stereographic Polar Spherical': // proy147
            $dato=proy147($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala, 1, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Swiss Oblique Mercator': // proy076
            $dato=proy076($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->factorescala,  $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Times': // proy099
            $dato=proy099($di, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tissot equal area conic': // proy193
            $dato=proy193($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler G1': // proy192
            $param=floatval($scrD->parametros);
            $dato=proy192($di, $param, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler hyperelliptical': // proy092
            $param=explode(",",$scrD->parametros);
            $dato=proy092($di, $param[0], $scrD->factorescala, $param[1], $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler Transformed Sinusoidal': // FALTA
        case 'Tobler Mercator': // proy100
            $dato=proy100($di, $scrD->latitudorigen,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler alternative 1 to O M Miller Cylindrical': // proy090
            $dato=proy090($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler alternative 2 to O M Miller Cylindrical': // proy091
            $dato=proy091($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler world in a square': // 
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tobler world in a square Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Central Cylindrical': // proy006
            $dato=proy006($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Cylindrical Orthomorphic': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Lambert Cylindrical Equal Area': // proy007
            $dato=proy007($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Lambert Cylindrical Equal Area Spherical': // proy008
            $dato=proy008($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Mercator': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Mercator Spherical': // proy001
            $dato=proy001($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Mercator 27': // Proy077
            $param=explode(",",$scrD->parametros);
            $dato=proy077($di, $param[1], $param[2], $param[3], $param[4], $param[5], $param[6], $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Mercator Extended': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor + $scrD->elevacion, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Mercator South Oriented': // 9808
            $dato=epsg9808($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Mercator Zoned Grid System': // 9824
            $dato=epsg9824($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Perspective Cylindrical': // proy006
            $dato=proy006($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Transverse Plate Carree': // 9806
            $dato=epsg9806($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Trapezoidal': // proy145
            $dato=proy145($di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Trystan Edwards': // 9835
            $dato=epsg9835($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Trystan Edwards Spherical': // 9834
            $dato=epsg9834($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Tunisia Mining Grid': // 9816
            $dato=epsg9816($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Universal Polar Stereographic UPS': // proy146
            $dato=proy146($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Universal Transverse Mercator UTM': // 9807
            $dato=epsg9807($di, $scrD->factorescala, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Urmayev Flat Polar Sinusoidal': // proy059
            $dato=proy059($di, floatval($scrD->parametros), $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Urmayev I': // proy060
            $dato=proy060($di, 1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Urmayev II': // proy058
            $dato=proy058($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Urmayev III': // proy020
            $dato=proy020($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Urmayev V': // proy063
            $param=explode(",",$scrD->parametros);
            $dato=proy063($di, $param[0], $param[1], $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Van der Grinten I': // proy177
            $dato=proy177($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Van der Grinten II': // proy178
            $dato=proy178($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Van der Grinten III': // proy179
            $dato=proy179($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Van der Grinten IV': // proy180
            $dato=proy180($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Vertical Perspective': // 9838
            $param=explode(",",$scrD->parametros);
            $dato=epsg9838($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'], $dato['h']);
            break;
        case 'Vertical Perspective Ortographics case': // 9839
            $param=explode(",",$scrD->parametros);
            $dato=epsg9839($di, $param[0], $param[1], $scrD->latitudorigen, $scrD->longitudorigen, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'], $dato['h']);
            break;
        case 'Vitkovskiy I': // proy118
            $dato=proy118(4, $di, $scrD->paraleloestandar1, $scrD->paraleloestandar2, $scrD->factorescala, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner I': // proy060
            $dato=proy060($di, 0.866025403784439, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner II': // proy061
            $dato=proy061($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner III': // proy062
            $dato=proy062($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner IV': // proy042
            $dato=proy042($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner V': // proy083       REVISAR
            $dato=proy083($di, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner VI': // proy065
            $dato=proy065($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wagner VII': // proy157
            $dato=proy157($di, $scrD->longitudorigen,$scrD->falsoeste,$scrD->falsonorte,$scrD->radioesfera,$dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'War Office British': // proy112
            $dato=proy112($di, $scrD->paraleloestandar1, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Web Mercator': // 1024
            $dato=epsg1024($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Web Mercator Spherical': // proy004
            $dato=proy004($di, $scrD->falsoeste, $scrD->falsonorte, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Werenskiold I': // proy051
            $dato=proy051($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Werner': // 9827
            $dato=epsg9827($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wetch': // proy006
            $dato=proy006($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wiechel': // proy168         REVISAR
            $dato=proy168($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Winkel I': // proy053
            $dato=proy053($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Winkel II': // proy054
            $dato=proy054($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Winkel Tripel': // proy159
            $dato=proy159($di, $scrD->paraleloestandar1, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'World Miller Cylindrical': // proy017
            $dato=proy017($di, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte,$scrD->radioesfera, $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Wright': // 9804
            $dato=epsg9804($di, $scrD->factorescala, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Zenithal Equal Area': // 9820
            $dato=epsg9820($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Zenithal Equidistant': // proy152
            $dato=proy152($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
        case 'Zenithal Equivalent': // 9820
            $dato=epsg9820($di, $scrD->latitudorigen, $scrD->longitudorigen, $scrD->falsoeste, $scrD->falsonorte, $scrD->semimayor, fexentricidadF($scrD->aplanamiento), $dato['ela'],$dato['nlo'],$dato['h']);
            break;
    }
    return $dato;
}

function geodesgeocen($di,$scrD,$dato){
    if ($di){
        //geodesgeocen
        $e=fexentricidadAB($scrD->semimayor,$scrD->semimenor);
        $n=fradiocurvaturaverticalAEL($scrD->semimayor,$e,$dato['ela']);
        $x = ($n + $dato['h']) * cos($dato['ela']) * cos($dato['nlo']);
        $y = ($n + $dato['h']) * cos($dato['ela']) * sin($dato['nlo']);
        $z = ($n * (1 - pow($e,2))+$dato['h']) * Sin($dato['ela']);
        $dato['ela']=$x;
        $dato['nlo']=$y;
        $dato['z']=$z;
        $dato['h']=0.0;
    }else{
        //geocengeodes
        $e=fexentricidadAB($scrD->semimayor,$scrD->semimenor);
        /*
        $x=$dato['ela'];
        $y=$dato['nlo'];
        $z=$dato['z'];
        $ae2 = $scrD->semimayor * pow($e,2);
        $p = pow(pow($x,2)+pow($y,2),0.5);
        $lar = $z / $p / (1.0-pow($e,2));
        $i=1;
        while(true){
            $lax = $lar;
            $lar = $z / ($p-($ae2/pow(1+(1-pow($e,2)*pow($lar,2)),0.5)));
            $i++;
            if(abs($lar - $lax) < 0.00000001 || $i > 300){
                break;
            }
        }
        $la = atan($lar);
        $w = pow(1.0-pow($e,2)*pow(sin($la),2),0.5);
        $en= $scrD->semimayor / $w;
        if(abs($la) <= 0.7854) {
          $eht = $p / cos($la) - $en;
        }else{
          $eht = $z / sin($la) - $en + pow($e,2) * $en;
        }
        $lo = atan2($y,$x);
        $dato['ela']=$la;
        $dato['nlo']=$lo;
        $dato['h']=$eht;
        $dato['z']=0;
        */
        $eps=pow($e,2)/(1-pow($e,2));
        $b = $scrD->semimayor * (1 - $scrD->aplanamiento);
        $p = pow(pow($dato['ela'],2)+pow($dato['nlo'],2),0.5);
        $q = atan(($dato['z']*$scrD->semimayor) / ($p*$b));
        $la = atan(($dato['z']+$eps*$b*pow(sin($q),3))/($p-pow($e,2)*$scrD->semimayor*pow(cos($q),3)));
        $lo = atan2($dato['nlo'] , $dato['ela']);
        $dato['ela']=$la;
        $dato['nlo']=$lo;
        $dato['h']=($p/cos($la))-fradiocurvaturaverticalAEL($scrD->semimayor,$e,$la);
        $dato['z']=0;
        
    }
    return $dato;
}

function geocenproyec($di,$scrD,$dato){
    if ($di){
        //geocenproyec
        $dato=geodesgeocen(false,$scrD,$dato);
        $dato=geodesproyec(true,$scrD,$dato);
    }else{
        //proyecgeocen
        $dato=geodesproyec(false,$scrD,$dato);
        $dato=geodesgeocen(true,$scrD,$dato);
    }
    return $dato;
}