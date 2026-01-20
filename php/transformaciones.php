<?php

require_once 'nadcon.php';
require_once "trandatumObj.php";
require_once "funcionesPHP.php";
require_once "meshcode.php";

function geocentrictranslation($dato,$trandat){
    $x = $dato['ela'];
    $y = $dato['nlo'];
    $z = $dato['z'];
    $dx = $trandat->dx / $trandat->linuni;
    $dy = $trandat->dy / $trandat->linuni;
    $dz = $trandat->dz / $trandat->linuni;
    if ($trandat->inverso){
        $dato['ela']=$x - $dx;
        $dato['nlo']=$y - $dy;
        $dato['z']=$z - $dz;
    }else{
        $dato['ela']=$x + $dx;
        $dato['nlo']=$y + $dy;
        $dato['z']=$z + $dz;
    }
    return $dato;
}

function geocon($dato,$trandat){
    $lat = grados($dato['ela']);
    $lon = 360 + grados($dato['nlo']);
    $h = $dato['h'];
    $param = explode(",", $trandat->param1);
    $directorio_script = dirname(__FILE__);
    $archLat = $directorio_script."/../grids/GEOCON/".$param[2];
    $archLon = $directorio_script."/../grids/GEOCON/".$param[3];
    $archH = $directorio_script."/../grids/GEOCON/".$param[0];
    $Geo = GEOCONRead($archLat, $archLon, $archH);
    $Slat = InterpBiQuad($Geo['Lat'],$Geo['Lon'],$Geo['LatSft'],$lat,$lon);
    $Slon = InterpBiQuad($Geo['Lat'],$Geo['Lon'],$Geo['LonSft'],$lat,$lon);
    $Sh = InterpBiQuad($Geo['Lat'],$Geo['Lon'],$Geo['HSft'],$lat,$lon);
    if ($trandat->inverso){
        $dato['ela'] = radianes($lat - $Slat/3600/100000);
        $dato['nlo'] = radianes(-360 - $lon + $Slon/3600/100000);
        $dato['h'] = $h - $Sh/100;
    }else{
        $dato['ela'] = radianes($lat + $Slat/3600/100000);
        $dato['nlo'] = radianes(-360 + $lon + $Slon/3600/100000);
        $dato['h'] = $h + $Sh/100;
    }
    return $dato;
}

function nadcon($dato,$trandat){
    $lat = grados($dato['ela']);
    $lon = grados($dato['nlo']);
    $param = explode(",", $trandat->param1);
    $directorio_script = dirname(__FILE__);
    $archLat = $directorio_script."/../grids/NADCON/".$param[1];
    $archLon = $directorio_script."/../grids/NADCON/".$param[2];
    $Nad = NADCONRead($archLat, $archLon);
    $Slat = InterpBilin($Nad['Lat'],$Nad['Lon'], $Nad['LatSft'], $lat, $lon);
    $Slon = InterpBilin($Nad['Lat'],$Nad['Lon'], $Nad['LonSft'], $lat, $lon);
    If ($trandat->inverso){
        $dato['ela']=radianes($lat - $Slat/3600);
        $dato['nlo']=radianes($lon + $Slon/3600);
    }else{ 
        $dato['ela']=radianes($lat + $Slat/3600);
        $dato['nlo']=radianes($lon - $Slon/3600);
    }
    return $dato;
}

function nadcon5($dato,$trandat){
    $lat = grados($dato['ela']);
    $lon = 360 + grados($dato['nlo']);
    $param = explode(",", $trandat->param1);
    $directorio_script = dirname(__FILE__);
    $archLat = $directorio_script."/../grids/NADCON5/".$param[1];
    $archLon = $directorio_script."/../grids/NADCON5/".$param[2];
    $Geo = NADCON5Read($archLat, $archLon);
    $Slat = InterpBiQuad($Geo['Lat'],$Geo['Lon'],$Geo['LatSft'],$lat,$lon);
    $Slon = InterpBiQuad($Geo['Lat'],$Geo['Lon'],$Geo['LonSft'],$lat,$lon);
    If ($trandat->inverso){
        $dato['ela'] = radianes($lat - $Slat/3600/100000);
        $dato['nlo'] = radianes(-360 - $lon + $Slon/3600/100000);
    }else{
        $dato['ela'] = radianes($lat + $Slat/3600/100000);
        $dato['nlo'] = radianes(-360 + $lon + $Slon/3600/100000);
    }
    return $dato;    
}

function NTv2($dato, $trandat){
    $lat = grados($dato['ela']);
    $lon = grados($dato['nlo']);
    $param = explode(",", $trandat->param1);
    $directorio_script = substr(dirname(__FILE__),0,-3);
    $archivo = $directorio_script . "grids/NTv2/" . $param[1];
    $IN['Lat']=$lat;
    $IN['Lon']=$lon;
    
    $Geo= NTv2Read($IN, $archivo, 1, 0);
    
    $IN = ntv2trafo($IN, $Geo['Glat'], $Geo['Glon'], $Geo['Header'], 0);
    If ($trandat->inverso){
        $dato['ela'] = radianes($lat - $IN['Lat']/3600);
        $dato['nlo'] = radianes($lon - $IN['Lon']/3600);
    }else{
        $dato['ela'] = radianes($lat + $IN['Lat']/3600);
        $dato['nlo'] = radianes($lon + $IN['Lon']/3600);
    }
    return $dato;    
}

function molodensky($dato,$trandat,$scrO,$scrD){
    if ($scrD->sistema === '4979'){
        //directo - local a wgs84
        $dato = transformarmolodensky(true,$scrO->semimayor, fexentricidadAB($scrO->semimayor,$scrO->semimenor), $scrO->aplanamiento, $scrD->semimayor - $scrO->Semimayor, $scrD->aplanamiento - $scrO->aplanamiento,$trandat, $dato['ela'], $dato['nlo'],$dato['h']);
    }else if($scrO->sistema==='4979'){
        $dato = transformarmolodensky(false, $scrO->semimayor, fexentricidadAB($scrO->semimayor,$scrO->semimenor), $scrO->aplanamiento, $scrO->semimayor - $scrD->Semimayor, $scrO->aplanamiento - $scrD->aplanamiento,$trandat, $dato['ela'], $dato['nlo'],$dato['h']);
    } 
    return $dato;
}

function molodenskyRed($dato,$trandat,$scrO,$scrD){
    if ($scrD->sistema === '4979'){
        //directo - local a wgs84
        $dato = transformarmolodenskyRed(true,$scrO->semimayor, fexentricidadAB($scrO->semimayor,$scrO->semimenor), $scrO->aplanamiento, $scrD->semimayor - $scrO->Semimayor, $scrD->aplanamiento - $scrO->aplanamiento,$trandat, $dato['ela'], $dato['nlo'],$dato['h']);
    }else if($scrO->sistema==='4979'){
        $dato = transformarmolodenskyRed(false, $scrO->semimayor, fexentricidadAB($scrO->semimayor,$scrO->semimenor), $scrO->aplanamiento, $scrO->semimayor - $scrD->Semimayor, $scrO->aplanamiento - $scrD->aplanamiento,$trandat, $dato['ela'], $dato['nlo'],$dato['h']);
    } 
    return $dato;
}

function transformarmolodensky($di, $a, $e, $f, $da, $df, $trandat, $la, $lo, $h){
    $rv = fradiocurvaturaverticalAEL($a,$e,$la);
    $rm = fradiocurvaturameridianoAEL($a,$e,$la);
    $dx=$trandat->dx / $trandat->linuni;
    $dy=$trandat->dy / $trandat->linuni;
    $dz=$trandat->dz / $trandat->linuni;
    $t1 = $dx * sin($la) * cos($lo);
    $t2 = $dy * sin($la) * cos($lo);
    $t3 = $dz * cos($la);
    $t4 = (($rv * pow($e,2) * Sin($la) * Cos($la)) / $a) * $da;
    $t5 = Sin($la) * Cos($la) * (($rm / (1 - $f)) + ($rv * (1 - $f))) * $df;
    $dla = (1 / ($rm + $h)) * (-$t1 - $t2 + $t3 + $t4 + $t5);
    $dlo = (1 / (($rv + $h) * Cos($la))) * (-($dx * Sin($lo)) + ($dy * Cos($lo)));
    $dh = ($dx * Cos($la) * Cos($lo)) + ($dy * Cos($la) * Sin($lo)) + ($dz * Sin($la)) - (($a / $rv) * $da) + ($rm * (1 - $f) * pow(Sin($la) , 2) * $df);
    if ($di){
        $v['ela'] = $la + $dla;
        $v['nlo'] = $lo + $dlo;
        $v['h'] = $h + $dh;
    }else{
        $v['ela'] = $la - $dla;
        $v['nlo'] = $lo - $dlo;
        $v['h'] = $h - $dh;
    }
    return $v;
}

function transformarmolodenskyRed($di, $a, $e, $f, $da, $df, $trandat, $la, $lo, $h){
    $sin1 = sin(radianes(1/3600));
    $rv = fradiocurvaturaverticalAEL($a,$e,$la);
    $rm = fradiocurvaturameridianoAEL($a,$e,$la);
    $dx=$trandat->dx / $trandat->linuni;
    $dy=$trandat->dy / $trandat->linuni;
    $dz=$trandat->dz / $trandat->linuni;
    $t1 = $dx * sin($la) * cos($lo);
    $t2 = $dy * sin($la) * cos($lo);
    $t3 = $dz * cos($la);
    $t4 = (($a * $df) + ($f * $da)) * Sin(2 * $la);
    $t5 = $rm * $sin1;
    $t6 = -$t1 - $t2 + $t3 + $t4;
    $dla = ($t6 / $t5) / 3600;
    $dlo = ((-($dx * Sin($lo)) + ($dy * Cos($lo))) / ($rv * Cos($la) * $sin1)) / 3600;
    $dh = ($dx * Cos($la) * Cos($lo)) + ($dy * Cos($la) * Sin($lo)) + ($dz * Sin($la)) + ((($a * $df) + ($f * $da)) * Sin(2 * $la)) - $da;
    if ($di){
        $v['ela'] = $la + $dla;
        $v['nlo'] = $lo + $dlo;
        $v['h'] = $h + $dh;
    }else{
        $v['ela'] = $la - $dla;
        $v['nlo'] = $lo - $dlo;
        $v['h'] = $h - $dh;
    }
    return $v;    
}

function molodenskybadekas($dato, $trandat){
    $rx=radianes($trandat->rx / $trandat->anguni);
    $ry=radianes($trandat->ry / $trandat->anguni);
    $rz=radianes($trandat->rz / $trandat->anguni);
    $dx = $trandat->dx / $trandat->linuni;
    $dy = $trandat->dy / $trandat->linuni;
    $dz = $trandat->dz / $trandat->linuni;
    $xp = $trandat->xp / $trandat->linuni;
    $yp = $trandat->yp / $trandat->linuni;
    $zp = $trandat->zp / $trandat->linuni;
    $k = $trandat->k / $trandat->escuni;
    if ($trandat->inverso){
        $rx *= -1;
        $ry *= -1;
        $rz *= -1;
        $dx *= -1;
        $dy *= -1;
        $dz *= -1;
        $k *= -1;
    }
    $mr[0][0]=1;
    $mr[0][1]=-$rz;
    $mr[0][2]=$ry;
    $mr[1][0]=$rz;
    $mr[1][1]=1;
    $mr[1][2]=-$rx;
    $mr[2][0]=-$ry;
    $mr[2][1]=$rx;
    $mr[2][2]=1;
    $m = 1 + $k;
    $vo[0]=$dato['ela'] - $xp;
    $vo[1]=$dato['nlo'] - $yp;
    $vo[2]=$dato['z'] - $zp;
    $vd = promatrizvector($mr, $vo);
    $vd[0]=$vd[0]*$m + $xp + $dx;
    $vd[1]=$vd[1]*$m + $yp + $dy;
    $vd[2]=$vd[2]*$m + $zp + $dz;
    $dato['ela']=$vd[0];
    $dato['nlo']=$vd[1];
    $dato['z']=$vd[2];
    return $dato;
}

function helmert($tipo,$dato,$trandat){
    $rx=radianes($trandat->rx / $trandat->anguni);
    $ry=radianes($trandat->ry / $trandat->anguni);
    $rz=radianes($trandat->rz / $trandat->anguni);
    $dx = $trandat->dx / $trandat->linuni;
    $dy = $trandat->dy / $trandat->linuni;
    $dz = $trandat->dz / $trandat->linuni;
    $k = $trandat->k / $trandat->escuni;
    if ($tipo==="CFR"){    //Coordinate Frame Rotation
        $mr[0][0]=1;
        $mr[0][1]=$rz;
        $mr[0][2]=-$ry;
        $mr[1][0]=-$rz;
        $mr[1][1]=1;
        $mr[1][2]=$rx;
        $mr[2][0]=$ry;
        $mr[2][1]=-$rx;
        $mr[2][2]=1;
    }else{                 //Position Vector Rotation
        $mr[0][0]=1;
        $mr[0][1]=-$rz;
        $mr[0][2]=$ry;
        $mr[1][0]=$rz;
        $mr[1][1]=1;
        $mr[1][2]=-$rx;
        $mr[2][0]=-$ry;
        $mr[2][1]=$rx;
        $mr[2][2]=1;
    }
    $vo[0]=$dato['ela'];
    $vo[1]=$dato['nlo'];
    $vo[2]=$dato['z'];
    if ($trandat->inverso === 1){
        //VS = (1 – dS) * R^-1 * (VT – T)
        $vo[0]=$vo[0]-$dx;
        $vo[1]=$vo[1]-$dy;
        $vo[2]=$vo[2]-$dz;
        $mr = InvMatrizGJ($mr);
        $m = 1 - $k;
    }else{
        $m = 1 + $k;
    }
    $vd = promatrizvector($mr, $vo);
    $vd[0]=$vd[0]*$m;
    $vd[1]=$vd[1]*$m;
    $vd[2]=$vd[2]*$m;
    if ($trandat->inverso !== 1){
        $vd[0]=$vd[0]+$dx;
        $vd[1]=$vd[1]+$dy;
        $vd[2]=$vd[2]+$dz;
    }
    $dato['ela']=$vd[0];
    $dato['nlo']=$vd[1];
    $dato['z']=$vd[2];
    return $dato;
}

function promatrizvector($mr,$vx){
    $xx = array_fill(0,3,0);
    for ($i = 0; $i <= 2; $i++){
        $x=0;
        for ($j = 0; $j <= 2; $j++){
            $x = $x + ($mr[$i][$j] * $vx[$j]);
        }
        $xx[$i]=$x;
    } 
    return $xx;
}

function InvMatrizGJ($a){
    $MIde = IdeMatriz(2);
    $Mamp = AmpMatriz($a, $MIde);
    $error=false;
    $MInv = array_fill(0, 3, array_fill(0, 3, 0.0));
    for ($i = 0; $i <= 2; $i++){ //Recorre la diagonal principal
        if ($Mamp[$i][$i] === 0) {
            $error = true;
            break;
        }
        $X = $Mamp[$i][$i]; //Diagonal principal
        for ($Ij = 0; $Ij <= 5; $Ij++){ //Divide la fila del pivote por el pivote
            $Mamp[$i][$Ij] = $Mamp[$i][$Ij] / $X;
        }
        for ($Ii = 0; $Ii <= 2; $Ii++){ //Recorre la columna del pivote
            if ($Ii !== $i){  //Salta el pivote
                $X = (-1) * $Mamp[$Ii][$i]; //Inverso aditivo
                for ($Ij = 0; $Ij <= 5; $Ij++){ //Recorre la fila del elemento que se esta reduciendo
                    $Mamp[$Ii][$Ij] = ($X * $Mamp[$i][$Ij]) + $Mamp[$Ii] [$Ij];
                }
            }
        }
    }
    if (!$error) {
        for ($i = 0; $i <= 2; $i++){
            for ($j = 0; $j <= 2; $j++){
                $MInv[$i][$j] = $Mamp[$i][$j + 3];
            }
        }
    }
    return $MInv;
}

function IdeMatriz($n) {
    $a = array_fill(0, $n+1, array_fill(0, $n+1, 0));
    for ($i = 0; $i <= $n; $i++){
        for ($j = 0; $j <= $n; $j++){
            $a[$i][$j] = ($i === $j) ? 1 : 0;
        }
    }
    return $a;
}

function AmpMatriz($M1, $M2){
    $Mamp = array_fill(0, 3, array_fill(0, 6, 0));
    for ($i = 0; $i <= 2; $i++){
        for ($j = 0; $j <= 2; $j++){
            $Mamp[$i][$j] = $M1[$i][$j];
        }
    }
    for ($i = 0; $i <= 2; $i++){
        for ($j = 0; $j <= 2; $j++){
            $Mamp[$i][$j + 3] = $M2[$i][$j];
        }
    }
    return $Mamp;
}

function esBisiesto($ano) {
    if ($ano % 400 == 0) {
        return true;
    } elseif ($ano % 100 == 0) {
        return false;
    } elseif ($ano % 4 == 0) {
        return true;
    } else {
        return false;
    }
}

function diasTranscurridos($dia, $mes, $ano) {
    $dias_por_mes = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    if (esBisiesto($ano)) {
        $dias_por_mes[1] = 29;
    }
    $dias_totales = 0;
    if ($dia > 1 && $mes > 1){
        for ($i = 0; $i <= $mes - 1; $i++) {
            $dias_totales += $dias_por_mes[$i];
        }

        $dias_totales = $dias_totales + $dia - 0.5;
    }
    return $dias_totales;
}

function helmerttimedependant($tipo,$dato,$trandat,$transfechaO,$transfechaD){
    $t0 = floatval($trandat->param1);
    $fec=explode("-", $transfechaO);
    $ano=intval($fec[0]);
    $mes=intval($fec[1]);
    $dia=intval($fec[2]);
    $div = (esBisiesto($ano)) ? 366 : 365;
    $epoca = $ano + (diasTranscurridos($dia, $mes, $ano) / $div);
    //$div=365.25;
    $t = $epoca - $t0; 

    $rx=radianes($trandat->rx / $trandat->anguni);
    $ry=radianes($trandat->ry / $trandat->anguni);
    $rz=radianes($trandat->rz / $trandat->anguni);
    $dx = $trandat->dx / $trandat->linuni;
    $dy = $trandat->dy / $trandat->linuni;
    $dz = $trandat->dz / $trandat->linuni;
    $xp = $trandat->xp / $trandat->linuni;
    $yp = $trandat->yp / $trandat->linuni;
    $zp = $trandat->zp / $trandat->linuni;
    $k = $trandat->k / $trandat->escuni;
    $ds = $trandat->ds / $trandat->escuni;
    $drx = radianes($trandat->drx / $trandat->anguni);
    $dry = radianes($trandat->dry / $trandat->anguni);
    $drz = radianes($trandat->drz / $trandat->anguni);
    if ($trandat->inverso){
        $rx *= -1;
        $ry *= -1;
        $rz *= -1;
        $dx *= -1;
        $dy *= -1;
        $xp *= -1;
        $yp *= -1;
        $zp *= -1;
        $dz *= -1;
        $k *= -1;
        $ds *= -1;
        $drx *= -1;
        $dry *= -1;
        $drz *= -1;
    }
    $rx = $rx + $drx * $t;
    $ry = $ry + $dry * $t;
    $rz = $rz + $drz * $t;
    $dx = $dx + $xp * $t;
    $dy = $dy + $yp * $t;
    $dz = $dz + $zp * $t;
    $m = 1 + ($k + $ds * $t);
    if ($tipo==="CFR"){    //Coordinate Frame Rotation
        $mr[0][0]=1;
        $mr[0][1]=$rz;
        $mr[0][2]=-$ry;
        $mr[1][0]=-$rz;
        $mr[1][1]=1;
        $mr[1][2]=$rx;
        $mr[2][0]=$ry;
        $mr[2][1]=-$rx;
        $mr[2][2]=1;
    }else{                 //Position Vector Rotation
        $mr[0][0]=1;
        $mr[0][1]=-$rz;
        $mr[0][2]=$ry;
        $mr[1][0]=$rz;
        $mr[1][1]=1;
        $mr[1][2]=-$rx;
        $mr[2][0]=-$ry;
        $mr[2][1]=$rx;
        $mr[2][2]=1;
    }
    $vo[0]=$dato['ela'];
    $vo[1]=$dato['nlo'];
    $vo[2]=$dato['z'];
    $vd = promatrizvector($mr, $vo);
    $vd[0]=$vd[0]*$m + $dx;
    $vd[1]=$vd[1]*$m + $dy;
    $vd[2]=$vd[2]*$m + $dz;
    $dato['ela']=$vd[0];
    $dato['nlo']=$vd[1];
    $dato['z']=$vd[2];
    return $dato;
}

function pointmotion($dato,$epocaO,$epocaD,$veloc){
    $Xd = $dato['ela'] + ($veloc['vx'] * ($epocaD-$epocaO));
    $Yd = $dato['nlo'] + ($veloc['vy'] * ($epocaD-$epocaO));
    $Zd = $dato['z'] + ($veloc['vz'] * ($epocaD-$epocaO));
    $dato['ela']=$Xd;
    $dato['nlo']=$Yd;
    $dato['z']=$Zd;
    return $dato;
}

function helmerttimespecific($tipo,$dato,$trandat,$scrO,$transfechaO,$transfechaD){
    //$dato en geocentricas
    $scr2008 = new scrObj();
    $scr2008->tipo="geodesicas";
    $scr2008->sistema='7911';
    $scr2008->datum='1061';
    $scr2008->semimayor=6378137;
    $scr2008->semimenor=6356752.31414036;
    $scr2008->aplanamiento=0.00335281068118231;
    $scr2008->linunisemi=1;
    $scr2008->angunipri=1;
    $scr2008->escuni=1;
    $scr2008->anguni=1;
    $scr2008->escuni=1;
    //Calcular epocas de origen y destino
    $fec=explode("-", $transfechaO);
    $ano=intval($fec[0]);
    $mes=intval($fec[1]);
    $dia=intval($fec[2]);
    $div = (esBisiesto($ano)) ? 366 : 365;
    $epocaO = $ano + (diasTranscurridos($dia, $mes, $ano) / $div);
    $fec=explode("-", $transfechaD);
    $ano=intval($fec[0]);
    $mes=intval($fec[1]);
    $dia=intval($fec[2]);
    $div = (esBisiesto($ano)) ? 366 : 365;
    $epocaD = $ano + (diasTranscurridos($dia, $mes, $ano) / $div);
    $t0 = floatval($trandat->param1);
    //transformar a geodesicas
    $datog = geodesgeocen(false, $scrO, $dato);
    if ($scrO->datum !== '1061'){
        //transformar $scrO to ITRF2008
        $base = new PDO('mysql:host=localhost;dbname=transcoord', 'root', '');
        $cad="SELECT * FROM trandatum WHERE datumorigen = ".$scrO->datum." AND datumdestino='1061' OR datumorigen='1061' AND datumdestino=".$scrO->datum;
        $consulta=$base->query($cad);
        $fila=$consulta->fetch(PDO::FETCH_ASSOC);
        if($fila){
            $tran2008 = new trandatumObj;
            $tran2008->codigo=$fila['codigo'];
            $tran2008->trans=$fila['transformacion'];
            if($fila['datumorigen']==='1061'){
                $tran2008->inverso=1;
            }  
            $tran2008->dx=$fila['dx'];
            $tran2008->dy=$fila['dy'];
            $tran2008->dz=$fila['dz'];
            $tran2008->xp=$fila['xp'];
            $tran2008->yp=$fila['yp'];
            $tran2008->zp=$fila['zp'];
            if ($fila['linuni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila['linuni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $tran2008->linuni=$valor['units'];
            }else{
                $tran2008->linuni=1;
            }
            $tran2008->k=$fila['k'];
            $tran2008->ds=$fila['ds'];
            if ($fila['escuni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila['escuni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $tran2008->escuni=$valor['units'];
            }else{
                $tran2008->escuni=1;
            }
            $tran2008->rx=$fila['rx'];
            $tran2008->ry=$fila['ry'];
            $tran2008->rz=$fila['rz'];
            $tran2008->drx=$fila['drx'];
            $tran2008->dry=$fila['dry'];
            $tran2008->drz=$fila['drz'];
            if ($fila['anguni']!==''){
                $cons = $base->query("SELECT units FROM unidades WHERE codigo='".$fila['anguni']."'");
                $valor = $cons->fetch(PDO::FETCH_ASSOC);
                $tran2008->anguni=$valor['units'];
            }else{
                $tran2008->anguni=1;
            }
            $tran2008->param1=$fila['param1'];
            $tran2008->param2=$fila['param2'];
            $vr['ela']=$datog['ela'];
            $vr['nlo']=-$datog['nlo'];
            $vr['z']=$datog['z'];
            $vr['h']=$datog['h'];
            $v = transformardat($vr, $tran2008, $scrO, $scr2008, $transfechaO, $transfechaD);
        }
    }else{
        $v['ela']=$datog['ela'];
        $v['z']=$datog['z'];
        $v['h']=$datog['h'];
        if($datog['nlo']<0.0){ 
            $v['nlo']=$datog['nlo']+ 2*M_Pi;
        }else{
            $v['nlo']=$datog['nlo'];
        }
    }
    //Calculo de velocidades
    $region = obtenerregion($v['ela'],$v['nlo']);
    if($region>10 && $region <= 65){
        $v = geodesgeocen(true, $scr2008, $v);
        $ip = $region - 13;
        $vxyz = platvl($ip,$v['ela'],$v['nlo'],$v['z']);
    }else if($region >= 1 && $region <= 10){
        //GRDWEI
        $ret = grdwei(Grados($v['ela']),Grados($v['nlo']),$region);
        $peso = $ret['wei'];
        //GRDVEC
        $VEL = grdvec($region,$ret['I'],$ret['J']);
        $VN = $peso[0][0] * $VEL[0][0][0] + $peso[0][1] * $VEL[0][1][0]
             + $peso[1][0] * $VEL[1][0][0] + $peso[1][1] * $VEL[1][1][0];

        $VE = $peso[0][0] * $VEL[0][0][1] + $peso[0][1] * $VEL[0][1][1]
             + $peso[1][0] * $VEL[1][0][1] + $peso[1][1] * $VEL[1][1][1];

        $VU = $peso[0][0] * $VEL[0][0][2] + $peso[0][1] * $VEL[0][1][2]
             + $peso[1][0] * $VEL[1][0][2] + $peso[1][1] * $VEL[1][1][2];
        if ($region >= 7 && $region <= 10){
            $VU = 0.0;
        }
        $veloc['ve']=$VE;
        $veloc['vn']=$VN;
        $veloc['vu']=$VU;
        $vxyz = tovxyz($datog['ela'],-$datog['nlo'],$vneu);
    }
    If ($epocaO !== $t0){
        $dato=pointmotion($dato,$epocaO,$t0,$vxyz);
    }
    //transformacion de helmert 7 parametros
    $dato=helmert($Tipo,$dato,$trandat);
    If ($t0 !== $epocaD){
        $dato=pointmotion($dato,$t0,$epocaD,$vxyz);
    }
    return $dato;
}

function tovxyz($la,$lo,$vneu){
    $vx = -sin($la)*con($lo)*$vneu['vn'] - sin($lo)*$vneu['ve'] + cos($la)*cos($lo)*$vneu['vu'];
    $vy = -sin($la)*sin($lo)*$vneu['vn'] + cos($lo)*$vneu['ve'] + cos($la)*sin($lo)*$vneu['vu'];
    $vz = cos($la)*$vneu['vn'] + sin($la)*$vneu['vu'];
    return [
        'vx' => $vx,
        'vy' => $vy,
        'vz' => $vz
    ];
}

function grdwei($la,$lo,$ip){
    $grdlx = array_fill(0,10,0.0);
    $grdux = array_fill(0,10,0.0);
    $grdly = array_fill(0,10,0.0);
    $grduy = array_fill(0,10,0.0);
    $icntx = array_fill(0,10,0);
    $icnty = array_fill(0,10,0);    
    $wei = array_fill(0, 2, array_fill(0, 2, 0.0));
    $grdlx[1] = 238.20;
    $grdux[1] = 239.40;
    $grdly[1] = 35.80;
    $grduy[1] = 36.79;
    $icntx[1] = 129;
    $icnty[1] = 99;
    
    $stepx = ($grdux[$ip] - grdlx[$ip]) / $icntx[$ip];
    $stepy = ($grduy[$ip] - grdly[$ip]) / $icnty[$ip];
    $I = intval(($lo - $grdlx[$ip]) / $stepx);
    $J = intval(($la - $grdly[$ip]) / $stepy);
    $grlx = $grdlx[$ip] + ($I - 1) * $stepx;
    $grux = $grlx + $stepx;
    $grly = $grdly($ip) + ($J - 1) * $stepy;
    $gruy = grly + $stepy;
    $denom = ($grux - $grlx) * ($gruy - $grly);
    $wei[0][0] = ($grux - $lo) * ($gruy - $la) / $denom;
    $wei[1][0] = ($lo - $grlx) * ($gruy - $la) / $denom;
    $wei[0][1] = ($grux - $lo) * ($la - $grly) / $denom;
    $wei[1][1] = ($lo - $grlx) * ($lo - $grly) / $denom;
    return [
        'wei' => $wei,
        'I' => $I,
        'J' => $J
    ];
}

function grdvec($ip,$I,$J){
    $nbase = array_fill(0,10,0);
    $icntx = array_fill(0,10,0);
    $VEL = array_fill(0,2,array_fill(0,2,array_fill(0,3,0.0)));
    $icntx[1] = 129;
    $base = new PDO('mysql:host=localhost;dbname=transcoord', 'root', '');
    for ($II = 0; $II <= 1; $II++) {
        for ($IJ = 0; $IJ <= 1; $IVEC++) {
            for ($IVEC = 1; $IVEC <= 3; $IVEC++) {
                $index = $nbase($ip) + 3 * (($J + $IJ - 1) * ($icntx[$ip] + 1) +($I + $II - 1)) + $IVEC;
                //buscar en vgrid indice = $index
                $cad="SELECT * FROM vgrid WHERE indice >= ".$index;
                $consulta=$base->query($cad);
                $reg=$consulta->fetch(PDO::FETCH_ASSOC);
                $VEL[$II + 1][$IJ + 1][$IVEC] = $reg['valor'];
            }
        }
    }
    $base=null;
    return $VEL;
}

function obtenerregion($la,$lo){
    $npoint = array(1,5,9,13,17,21,25,31,35,39,43,47,50,53,1123,
            2305,2483,2558,3371,4116,5067,6209,6814,6982,7227,7384,
            7663,7758,8188,8404,8534,9012,9214,9262,9315,9380,9471,
            9542,9597,9655,9748,9812,9875,9898,9947,9987,10080,
            10121,10148,10192,10371,10451,10595,10726,10898,10971,
            11068,11134,11183,11206,11247,11342,11391,11491,11630,11745);
    //$lo = M_2_PI - $lo;
    $la=Grados($la);
    $lo=Grados($lo);
    if ($lo < 0.0){
        $lo = $lo + 360;
    }
    $i=0;
    while(true){
        if($i > 65){
            $j=0;
            break;
        }
        $ibegin = $npoint[$i];
        $numver = $npoint[$i+1] - $ibegin;
        $ntest = buscarpoligono($la,$lo,$ibegin,$numver);
        if($ntest > 0 || $ntest < 0){
            $j = $i;
            break;
        }
        $i++;
    }
    return $j;
}

function buscarpoligono($x0,$y0,$i,$n){
    //Cargar dos arreglos de datos $x[] y $y[] con $numver registros a partir de $igegin
    $base = new PDO('mysql:host=localhost;dbname=transcoord', 'root', '');
    $cad="SELECT * FROM regiones WHERE indice >= ".$i." ORDER BY indice LIMIT ".$n;
    $consulta=$base->query($cad);
    $reg=$consulta->fetchAll(PDO::FETCH_ASSOC);
    foreach ($reg as $row) {
        $x[] = $row['x'];
        $y[] = $row['y'];
    }
    $c=0;
    $base = null;
    for ($i = 0; $i < $n; $i++){
        if ($i === $n-1){
            $a=0;
            $b=$i;
        }else{
            $a=$i;
            $b=$i+1;
        }
        If ($x[$a] < $x[$b]){
            $xmin = $x[$a];
            $xmax = $x[$b];
        }else{
            $xmin = $x[$b];
            $xmax = $x[$a];
        }
        if ($y[$a] < $y[$b]){
            $ymin = $y[$a];
        }else{
            $ymin = $y[$b];
        }
        if ($x0 >= $xmin && $x0 < $xmax){
            if ($y0 < $ymin){
                $c++;
            }
        }
    }   
    return $c % 2;
}

function platvl($iplate,$x,$y,$z){
    $WX = array(
        0.17000E-9, -1.99300E-9, 0.23800E-9, -0.09700E-9,
        0.47997E-9, -1.20234E-9, 7.32069E-9, -0.41209E-9,
        -1.30900E-9, -0.68964E-9, 5.59475E-9, -10.38028E-9,
        5.59475E-9, 6.63589E-9, -1.61443E-9, 9.22141E-9,
        -0.52297E-9, -0.58662E-9, -0.34003E-9, 1.26854E-9,
        0.05864E-9, 13.71303E-9, -2.85343E-9, -21.10731E-9,
        -1.79893E-9, 9.52310E-9, 1.73361E-9, -63.15807E-9,
        68.15282E-9, -85.23370E-9, 14.27334E-9, 106.03040E-9,
        31.33555E-9, -779.82645E-9, -0.46179E-9, 36.24013E-9,
        42.92984E-9, -57.32448E-9, -1.96421E-9, -13.09213E-9,
        -0.27495E-9, -15.50125E-9, 2.08835E-9, -21.93297E-9,
        16.58716E-9, -8.64703E-9, -19.17916E-9, 97.26078E-9,
        -11.38292E-9, 137.84116E-9, -22.45705E-9, -1.01317E-9);
    $WY = array(
        -3.20900E-9, 5.02300E-9, -5.27500E-9, 0.50900E-9,
        -2.97676E-9, -1.57080E-9, 5.73050E-9, -2.57436E-9,
        -1.45929E-9, -2.18428E-9, -0.65935E-9, -14.90060E-9,
        -0.02424E-9, 11.76141E-9, -7.48552E-9, -4.96294E-9,
        -1.79239E-9, -3.84942E-9, -3.69407E-9, 2.71543E-9,
        -8.07657E-9, 7.54290E-9, 2.80815E-9, 35.16250E-9,
        10.23283E-9, -39.44962E-9, 1.28481E-9, 10.29152E-9,
        165.61029E-9, 2.61244E-9, 94.43957E-9, 304.53677E-9,
        3.26279E-9, 445.94761E-9, 12.81479E-9, -53.21492E-9,
        -4.47050E-9, -5.81369E-9, -1.51836E-9, 12.88081E-9,
        -3.05687E-9, 10.47202E-9, -23.03737E-9, -70.43203E-9,
        -11.88078E-9, 8.85561E-9, 22.26207E-9, -61.73877E-9,
        28.13885E-9, 10.44750E-9, 26.05666E-9, -2.26006E-9);
    $WZ = array(
        -0.48500E-9, -10.50100E-9, 3.21900E-9, -1.68200E-9,
        3.55368E-9, 3.27249E-9, 5.89049E-9, 3.73307E-9,
        -0.67874E-9, 4.19822E-9, 7.00071E-9, 9.13337E-9,
        7.04919E-9, -10.62984E-9, 7.86853E-9, -11.55438E-9,
        0.63488E-9, 4.28575E-9, 4.56571E-9, 3.07496E-9,
        -1.65936E-9, 13.29303E-9, -8.00888E-9, -0.28835E-9,
        -9.36606E-9, -3.31898E-9, -9.56706E-9, -24.27100E-9,
        83.81255E-9, -25.43833E-9, 4.51959E-9, 220.01253E-9,
        25.92570E-9, -57.95220E-9, 2.92132E-9, 3.16382E-9,
        0.08496E-9, -3.72208E-9, 0.40012E-9, -10.73837E-9,
        1.56236E-9, 14.79722E-9, 6.72874E-9, 27.07095E-9,
        -12.18588E-9, 27.07392E-9, -1.89243E-9, 13.80350E-9,
        -1.68457E-9, 68.45806E-9, -1.16558E-9, 5.04044E-9);
    if ($iplate >= 0 && $iplate <= 53){
        $vx = -$WZ[$iplate] * $y + $WY[$iplate] * $z;
        $vy = $WZ[$iplate] * $x - $WX[$iplate] * $z;
        $vz = -$WY[$iplate] * $x + $WX[$iplate] * $y;
        /*
        if ($iplate == 3){ //Mariana Plate refer to ITRF2000
            $v = vtransf($x,$y,$z,$vx,$vy,$vz,1);
            $vx=$v['vx'];
            $vy=$v['vy'];
            $vz=$v['vz'];
        }else if ($iplate > 3){ // Plates 4 to 51 refer to ITRF2014
            $v = vtransf($x,$y,$z,$vx,$vy,$vz,2);
            $vx=$v['vx'];
            $vy=$v['vy'];
            $vz=$v['vz'];
        }else{ //plates 0 a 2 refer to ITRF2012
            $vx=$vx+0.00041;
            $vy=$vy+0.00022;
            $vz=$vz+0.00041;
        }
         * 
         */
    }else{
        $vx=0.0;
        $vy=0.0;
        $vz=0.0;
    }    
    return [
        'vx'=>$vx,
        'vy'=>$vy,
        'vz'=>$vz
    ];
}

function vtransf($x,$y,$z,$vx,$vy,$vz,$O){
    if ($O === 1){ //ITRF2000 -> ITRF94
        $wx = 0.00001347;
        $wy = -0.00001514;
        $wz = -0.00001973;
        $ds = 0.61504E-9;
        $dtx = -0.00069;
        $dty = 0.00070;
        $dtz = -0.00046;
    }else{ //ITRF2014 -> ITRF94
        $wx = 0.00001347;
        $wy = -0.00001514;
        $wz = -0.00001973;
        $ds = 0.36891E-9;
        $dtx = -0.00079;
        $dty = 0.00060;
        $dtz = 0.00144;
    }
    $vx = $vx - $dtx + $ds*$x + $wz*$y - $wy*$z;
    $vy = $vy - $dty - $wz*$x + $ds*$y + $wx*$z;
    $vz = $vz - $dtz + $wy*$x - $wx*$y + $ds*$z;
    //ITRF94 -> ITRF2008
    $wx = -0.00001347;
    $wy = 0.00001514;
    $wz = 0.00001973;
    $ds = 0.10201E-9;
    $dtx = -0.00079;
    $dty = 0.00060;
    $dtz = 0.00134;
    $vx = $vx + $dtx + $ds*$x + $wz*$y - $wy*$z;
    $vy = $vy + $dty - $wz*$x + $ds*$y + $wx*$z;
    $vz = $vz + $dtz + $wy*$x - $wx*$y + $ds*$z;
    return [
        'vx'=>$vx,
        'vy'=>$vy,
        'vz'=>$vz
    ];
    
}

function madridED50($dato,$trandat){
    $la = Grados($dato['ela']);
    $lo = Grados($dato['nlo']);
    $h = $dato['h'];
    $C = explode(",", $trandat->param1);
    $dla = ($C[0] + ($C[1]*$la) + ($C[2]*$lo) + ($C[3]*$h))/3600;
    $dlo = ($C[5] + $C[4] + ($C[6]*$la) + ($C[7]*$lo) + ($C[8]*$h))/3600;
    $v['ela']=Radianes($la + $dla);
    $v['nlo']=Radianes($lo + $dlo);
    $v['z']=0;
    $v['h']=$h;
    return $v;
}

function tokyoJGD($dato, $trandat) {
    $PAR = array();
    $param = explode(",", $trandat->param1);
    $directorio_script = dirname(__FILE__);
    $archivo = $directorio_script . "/../Grids/" . $param[1]; 
    $lines = file($archivo);
    foreach ($lines as $line_num => $line) {
        $matches = array();
        if (preg_match("/(\d+)\s+(-?\d+\.\d+)\s+(-?\d+\.\d+)/", $line, $matches)) {
            $PAR[intval($matches[1])] = array(floatval($matches[2]), floatval($matches[3]));
        }
    }
    $lat = Grados($dato['ela']);
    $lon = Grados($dato['nlo']);
    if ($lat >= 20 || $lat <= 46 || $lon >= 120 || $lon <= 154) {
        $MC0 = lat_lon2mesh_code($lat, $lon);
        list($MCE, $MCN, $MCNE) = tonari_mesh_code($MC0);
        $imco=$MC0->mesh_code123();
        $imce=$MCE->mesh_code123();
        $imcn=$MCN->mesh_code123();
        $imcne=$MCNE->mesh_code123();
        if (isset($PAR[$imco]) && isset($PAR[$imce]) &&
            isset($PAR[$imcn]) && isset($PAR[$imcne])) {
            list($dB00, $dL00) = $PAR[$imco];
            list($dB10, $dL10) = $PAR[$imce];
            list($dB01, $dL01) = $PAR[$imcn];
            list($dB11, $dL11) = $PAR[$imcne];
            $dB = interpol($dB00, $dB10, $dB01, $dB11, $MC0->mod_longitude, $MC0->mod_latitude);
            $dL = interpol($dL00, $dL10, $dL01, $dL11, $MC0->mod_longitude, $MC0->mod_latitude);
            if ($trandat->inverso) {
                $dato['ela'] = Radianes($lat - $dB / 3600);
                $dato['nlo'] = Radianes($lon - $dL / 3600);
            }else{
                $dato['ela'] = Radianes($lat + $dB / 3600);
                $dato['nlo'] = Radianes($lon + $dL / 3600);
            }
        }    
    }
    return $dato;
}


function lat_lon2mesh_code($lat, $lon) {
    $lat1 = floor($lat * 1.5);
    $lon1 = floor($lon) - 100;
    $lat2 = floor(8.0 * (1.5 * $lat - $lat1));
    $lon2 = floor(8.0 * ($lon - ($lon1 + 100)));
    $lat3 = floor(10.0 * (12.0 * $lat - 8.0 * $lat1 - $lat2) + 0.00000000001);
    $lon3 = floor(10.0 * (8.0 * ($lon - ($lon1 + 100)) - $lon2) + 0.00000000001);

    if ($lat3 == 10) {
        $lat2 += 1;
        $lat3 = 0;
        if ($lat2 == 8) {
            $lat1 += 1;
            $lat2 = 0;
        }
    }
    if ($lon3 == 10) {
        $lon2 += 1;
        $lon3 = 0;
        if ($lon2 == 8) {
            $lon1 += 1;
            $lon2 = 0;
        }
    }

    $mlat = 120.0 * $lat - 80.0 * $lat1 - 10 * $lat2 - $lat3;
    $mlon = 80.0 * ($lon - ($lon1 + 100)) - 10 * $lon2 - $lon3;

    if (!($lat2 >= 0 && $lat2 <= 7) || !($lon2 >= 0 && $lon2 <= 7) ||
        !($lat3 >= 0 && $lat3 <= 9) || !($lon3 >= 0 && $lon3 <= 9)) {
        throw new Exception("Calculation error");
    }

    $mc1 = intval($lat1 * 100 + $lon1);
    $mc2 = intval($lat2 * 10 + $lon2);
    $mc3 = intval($lat3 * 10 + $lon3);
    return new MeshCode($mc1, $mc2, $mc3, $mlat, $mlon);
}

function tonari_mesh_code($mesh_code) {
    // 2 digit 1st mesh code
    $lat1 = intdiv($mesh_code->mesh_code1, 100);
    $lon1 = $mesh_code->mesh_code1 % 100;
    
    // 1 digit 2nd mesh code
    $lat2 = intdiv($mesh_code->mesh_code2, 10);
    $lon2 = $mesh_code->mesh_code2 % 10;
    
    // 1 digit 3rd mesh code
    $lat3 = intdiv($mesh_code->mesh_code3, 10);
    $lon3 = $mesh_code->mesh_code3 % 10;

    // calc east
    $lon1_tmp = intval($lon1);
    $lon2_tmp = intval($lon2);
    $lon3_tmp = intval($lon3);
    if ($lon3_tmp != 9) {
        $lon3_tmp += 1;
    } else {
        $lon3_tmp = 0;
        if ($lon2 != 7) {
            $lon2_tmp += 1;
        } else {
            $lon2_tmp = 0;
            $lon1_tmp += 1;
        }
    }
    $mc1 = $lat1 * 100 + $lon1_tmp;
    $mc2 = $lat2 * 10 + $lon2_tmp;
    $mc3 = $lat3 * 10 + $lon3_tmp;
    $mesh_code_east = new MeshCode($mc1, $mc2, $mc3);

    // calc north
    $lat1_tmp = intval($lat1);
    $lat2_tmp = intval($lat2);
    $lat3_tmp = intval($lat3);
    if ($lat3_tmp != 9) {
        $lat3_tmp += 1;
    } else {
        $lat3_tmp = 0;
        if ($lat2 != 7) {
            $lat2_tmp += 1;
        } else {
            $lat2_tmp = 0;
            $lat1_tmp += 1;
        }
    }
    $mc1 = $lat1_tmp * 100 + $lon1;
    $mc2 = $lat2_tmp * 10 + $lon2;
    $mc3 = $lat3_tmp * 10 + $lon3;
    $mesh_code_north = new MeshCode($mc1, $mc2, $mc3);

    // north east
    $mc1 = $lat1_tmp * 100 + $lon1_tmp;
    $mc2 = $lat2_tmp * 10 + $lon2_tmp;
    $mc3 = $lat3_tmp * 10 + $lon3_tmp;
    $mesh_code_north_east = new MeshCode($mc1, $mc2, $mc3);

    return array($mesh_code_east, $mesh_code_north, $mesh_code_north_east);
}

function interpol($u1, $u2, $u3, $u4, $X0to1, $Y0to1) {
    $a = $u1;
    $B = $u2 - $u1;
    $C = $u3 - $u1;
    $D = $u4 - $u2 - $u3 + $u1;
    return $a + $B * $X0to1 + $C * $Y0to1 + $D * $X0to1 * $Y0to1;
}
