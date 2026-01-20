<?php

function NADBinary($fname) {
    // Subfunción para leer la rejilla NADCON
    
    $fid = fopen($fname, 'r');
    fread($fid, 64); // Leer los primeros 64 bytes (sin usar)
    $A = fread($fid, 12); // Leemos 3 enteros de 4 bytes
    $nCol = unpack('l', substr($A, 4, 4))[1]; // Extraemos el segundo entero
    $nRow = unpack('l', substr($A, 0, 4))[1]; // Extraemos el primer entero
    
    $A = fread($fid, 16); // Leemos 4 números de punto flotante de 4 bytes
    $Lon0 = unpack('f', substr($A, 0, 4))[1]; // Extraemos el primer número flotante
    $LonRes = unpack('f', substr($A, 4, 4))[1]; // Extraemos el segundo número flotante
    $Lat0 = unpack('f', substr($A, 8, 4))[1]; // Extraemos el tercer número flotante
    $LatRes = unpack('f', substr($A, 12, 4))[1]; // Extraemos el cuarto número flotante
    
    fseek($fid, 0, SEEK_END); // Apuntamos al final del archivo
    fseek($fid, -$nRow * $nCol * 4 - $nCol * 4, SEEK_CUR); // Movemos el puntero
    
    $L = array();
    $L['Sft'] = array();
    for ($i = 0; $i < $nCol; $i++) {
        fseek($fid, 4, SEEK_CUR); // Movemos 4 bytes adelante
        $t1 = fread($fid, $nRow * 4); // Leemos $nRow números de punto flotante de 4 bytes
        $t1 = unpack('f*', $t1); // Convertimos el resultado a un arreglo de punto flotante
        $L['Sft'][] = $t1; // Añadimos los datos a L['Sft']
    }
    fclose($fid);
    
    // Calcular los valores de Lat y Lon
    $L['Lat'] = range($Lat0, $Lat0 + ($nCol - 1) * $LatRes, $LatRes);
    $L['Lon'] = range($Lon0, $Lon0 + ($nRow - 1) * $LonRes, $LonRes);
    
    return $L;
}

function GEOBinary($fname) {
    // función para leer la cuadrícula GEOCON
    $fid = fopen($fname, 'rb');
    fread($fid, 4); // prefijo
    $C = fread($fid, 32);
    $C = unpack('d4', $C);
    $Lat0 = $C[1];
    $Lon0 = $C[2];
    $LatRes = $C[3];
    $LonRes = $C[4];
    $C = fread($fid, 12);
    $C = unpack('i3', $C);
    $nCol = $C[1];
    $nRow = $C[2];
    fread($fid, 4); // sufijo
    $Sft = array();
    for ($i = 0; $i < $nCol; $i++) {
        fseek($fid, 4, SEEK_CUR);
        $t1 = fread($fid, $nRow * 4);
        $t1 = unpack('f' . $nRow, $t1);
        $Sft[] = array_values($t1);
        fseek($fid, 4, SEEK_CUR);
    }
    fclose($fid);
    $L['Sft'] = $Sft;
    $L['Lat'] = range($Lat0, $Lat0 + ($nCol - 1) * $LatRes, $LatRes);
    $L['Lon'] = range($Lon0, $Lon0 + ($nRow - 1) * $LonRes, $LonRes);
    return $L;
}

function NADCONRead($latname, $lonname) {
    // Leer datos binarios de NADCON y almacenar la información en $NAD
    // http://www.ngs.noaa.gov/TOOLS/Nadcon/Nadcon.shtml
    // Input: nombre del archivo binario NADCON para Desplazamiento de Latitud, Longitud *.las y *.los
    $LA = NADBinary($latname);
    $LO = NADBinary($lonname);
    $NAD['LatSft'] = $LA['Sft'];
    $NAD['LonSft'] = $LO['Sft'];
    $NAD['Lat'] = $LA['Lat'];
    $NAD['Lon'] = $LA['Lon'];
    return $NAD;
}

function GEOCONRead($fnlat, $fnlon, $fnh){
    // Leer datos binarios GEOCOn y almacenar en GEO
    $LA = GEOBinary($fnlat);
    $LO = GEOBinary($fnlon);
    $H = GEOBinary($fnh);
    $GEO['Lat'] = $LA['Lat'];
    $GEO['Lon'] = $LA['Lon'];
    $GEO['LatSft'] = $LA['Sft'];
    $GEO['LonSft'] = $LO['Sft'];
    $GEO['HSft'] = $H['Sft'];
    return $GEO;
}

function NADCON5Read($fnlat, $fnlon){
    $LA = GEOBinary($fnlat);
    $LO = GEOBinary($fnlon);
    $GEO['Lat'] = $LA['Lat'];
    $GEO['Lon'] = $LA['Lon'];
    $GEO['LatSft'] = $LA['Sft'];
    $GEO['LonSft'] = $LO['Sft'];
    return $GEO;    
}

function NTv2Read($IN, $filename, $SignConvention = 1, $SingleGridAsCell = 0) {
    // Default settings
    $lat = $IN['Lat'] * 3600;
    $lon = $IN['Lon'] * 3600;

    if (!isset($SingleGridAsCell)) {
        $SingleGridAsCell = 0;
    }
    if (!isset($SignConvention)) {
        $SignConvention = 1;
    }
    if (!isset($filename)) {
        throw new Exception('Input file not specified.');
    }
    // Open and read NTv2 file
    $fid = fopen($filename, 'rb');
    if ($fid === false) {
        throw new Exception('Input file couldn\'t be opened.');
    }
    // Leer el encabezado  11 registros de 16 Bytes
    $s = fread($fid, 176);
    while(!feof($fid)){    
        $s = fread($fid,16);
        if ($s==''){
            break;
        }
        $nom = trim(unpack('a8',substr($s, 0, 8))[1]);
        if ($nom === 'SUB_NAME') {
            $SUB_NAME = unpack('a8',substr($s,8,8))[1];
        }
        if ($nom === 'S_LAT') {
            $S_LAT = unpack('d',substr($s,8,8))[1];
        }
        if ($nom === 'N_LAT') {
            $N_LAT = unpack('d',substr($s,8,8))[1];
        }
        if ($nom === 'E_LONG') {
            $E_LONG = unpack('d',substr($s,8,8))[1];
        }
        if ($nom === 'W_LONG') {
            $W_LONG = unpack('d',substr($s,8,8))[1];
        }
        if ($nom === 'LAT_INC') {
            $LAT_INC = unpack('d',substr($s,8,8))[1];
        }
        if ($nom === 'LONG_INC') {
            $LONG_INC = unpack('d',substr($s,8,8))[1];
        }
        if ($nom === 'GS_COUNT') {
            $GS_COUNT = unpack('i',substr($s,8,4))[1];
            if ($SignConvention == 1) {
                $E_LONG=-$E_LONG;
                $W_LONG=-$W_LONG;
            }
            if (($W_LONG <= $lon) && ($lon <= $E_LONG) && ($S_LAT <= $lat) && ($lat <= $N_LAT)) {
                //Cargar datos
                $header['SUB_NAME']=$SUB_NAME;
                $header['S_LAT']=$S_LAT;
                $header['N_LAT']=$N_LAT;
                $header['E_LONG']=$E_LONG;
                $header['W_LONG']=$W_LONG;
                $header['LAT_INC']=$LAT_INC;
                $header['LONG_INC']=$LONG_INC;
                $header['GS_COUNT']=$GS_COUNT;
                $mlat = [];
                foreach (range($N_LAT, $S_LAT, -$LAT_INC) as $value) {
                    $mlat[] = $value / 3600;
                }  
                $mlong = [];
                foreach (range($W_LONG, $E_LONG, $LONG_INC) as $value) {
                    $mlong[] = $value / 3600;
                }  
                $rows = count($mlat);
                $cols = count($mlong);
                $gridlat = array_fill(0, $rows, array_fill(0, $cols, 0));
                $gridlong = array_fill(0, $rows, array_fill(0, $cols, 0));
                //$aclat = array_fill(0, $rows, array_fill(0, $cols, 0));
                //$aclong = array_fill(0, $rows, array_fill(0, $cols, 0));
                //LLENAR LA MATRIZ    
                for ($indirow = $rows-1; $indirow >= 0; $indirow--) {
                    for ($indicol = $cols-1; $indicol >= 0; $indicol--) {
                        $s = fread($fid,16);
                        $n[0] = unpack('f',substr($s,0,4))[1];
                        $n[1] = unpack('f',substr($s,4,4))[1];
                        //$n[2] = unpack('f',substr($s,8,4))[1];
                        //$n[3] = unpack('f',substr($s,12,4))[1];
                        $gridlat[$indirow][$indicol] = $n[0];
                        if ($SignConvention == 0) {
                            $gridlong[$indirow][$indicol] = $n[1];
                        } else {
                            $gridlong[$indirow][$indicol] = -$n[1];
                        }
                        //$aclat[$indirow][$indicol] = $n[2];
                        //$aclong[$indirow][$indicol] = $n[3];
                    }
                }
                fseek($fid, 0, SEEK_END);
            }
        }
    }    
    fclose($fid);
    $Geo['Lon']=$mlong;
    $Geo['Lat']=$mlat;
    $Geo['Glat']=$gridlat;
    $Geo['Glon']=$gridlong;
    //$Geo['Aclat']=$aclat;
    //$Geo['Aclon']=$aclong;
    $Geo['Header']=$header;
    return $Geo;
}

function BiQuad($sub, $dx, $dy) {
    // Interpolación biquadrática $sub = Matriz 3x3 con los datos de los 9 puntos 
    // correspondientes a la vecindad del punto a interpolar
    // $dx desplazamiento en la direccion x
    // $dy desplazamiento en la direccion y
    $C00 = $sub[0][0];
    $C10 = $sub[0][1];
    $C20 = $sub[0][2];
    $C01 = $sub[1][0];
    $C11 = $sub[1][1];
    $C21 = $sub[1][2];
    $C02 = $sub[2][0];
    $C12 = $sub[2][1];
    $C22 = $sub[2][2];
    $qx = 0.5 * pow($dx, 2);
    $qy = 0.5 * pow($dy, 2);
    $dx = 0.5 * $dx;
    $dy = 0.5 * $dy;
    $Ca = $C10 + ($C20 - $C00) * $dx + ($C00 - 2 * $C10 + $C20) * $qx;
    $Cb = $C11 + ($C21 - $C01) * $dx + ($C01 - 2 * $C11 + $C21) * $qx;
    $Cc = $C12 + ($C22 - $C02) * $dx + ($C02 - 2 * $C12 + $C22) * $qx;
    $shift = $Cb + ($Cc - $Ca) * $dy + ($Ca - 2 * $Cb + $Cc) * $qy;
    return $shift;
}

function BiLin($sub, $dx, $dy) {
    // Interpolación biquadrática $sub = Matriz 2x2 con los datos de los 4 puntos 
    // correspondientes a la vecindad del punto a interpolar
    // $dx desplazamiento en la direccion x
    // $dy desplazamiento en la direccion y
    $C00 = $sub[0][0];
    $C01 = $sub[0][1];
    $C10 = $sub[1][0];
    $C11 = $sub[1][1];
    $a = $C00;
    $b = $C01 - $C00;
    $c = $C10 - $C00;
    $d = $C11 - $C01 - $C10 + $C00;
    $shift = $a + $b*$dx + $c*$dy + $d * $dx*$dy;
    return $shift;
}

function InterpBiQuad($GEOLat, $GEOLon, $D, $Lat, $Lon) {
    // Interpolación biquadrática
    $lon_min = $GEOLon[0];
    $lat_min = $GEOLat[0];
    $lon_del = $GEOLon[1] - $GEOLon[0];
    $lat_del = $GEOLat[1] - $GEOLat[0];
    $xIdx = round(($Lon - $lon_min) / $lon_del) + 1;
    $yIdx = round(($Lat - $lat_min) / $lat_del) + 1;
    $dx = ($Lon - $lon_del * ($xIdx - 1) - $lon_min) / $lon_del;
    $dy = ($Lat - $lat_del * ($yIdx - 1) - $lat_min) / $lat_del;
    $sub = array_slice($D, $yIdx - 1, 3);
    foreach ($sub as &$row) {
        $row = array_slice($row, $xIdx - 1, 3);
    }
    unset($row); // Elimina la referencia al último elemento
    $Shift = BiQuad($sub, $dx, $dy);
    return $Shift;
}

function InterpBiLin($GEOLat, $GEOLon, $D, $Lat, $Lon){
    // Interpolación bilineal
    $lon_min = $GEOLon[0];
    $lat_min = $GEOLat[0];
    $lon_del = $GEOLon[1] - $GEOLon[0];
    $lat_del = $GEOLat[1] - $GEOLat[0];
    $xIdx = round(($Lon - $lon_min) / $lon_del) + 1;
    $yIdx = round(($Lat - $lat_min) / $lat_del) + 1;
    $dx = ($Lon - $lon_del * ($xIdx - 1) - $lon_min) / $lon_del;
    $dy = ($Lat - $lat_del * ($yIdx - 1) - $lat_min) / $lat_del;
    $sub = array_slice($D, $yIdx - 1, 2);
    //$sub = array_slice($D, $xIdx - 1, 2);
    foreach ($sub as &$row) {
        $row = array_slice($row, $xIdx - 1, 2);
        //$row = array_slice($row, $yIdx - 1, 2);
    }
    unset($row); // Elimina la referencia al último elemento
    $Shift = BiLin($sub, $dx, $dy);
    return $Shift;
}

function ntv2trafo($IN, $gridlat, $gridlong, $header, $direction) {
    // Do input checking, set defaults and adjust vectors
    if (!isset($direction) || empty($direction)) {
        $direction = 0;
    }
    if (!isset($header)) {
        throw new Exception('Not all parameters have been specified.');
    }

    // Convert input coordinates to seconds
    $lat = $IN['Lat'] * 3600;
    $lon = $IN['Lon'] * 3600;

    // Calculate the coordinates transformation
    $lat_min = $header['S_LAT'];
    $lat_inc = $header['LAT_INC'];
    $lon_min = $header['W_LONG'];
    $lon_inc = $header['LONG_INC'];
    
    $xIdx = round(($lon - $lon_min) / $lon_inc) + 1;
    $yIdx = round(($lat - $lat_min) / $lat_inc) + 1;

    $t1 = $lon_inc * ($xIdx - 1);
    $t2 = $lat_inc * ($yIdx - 1);
    $dx = ($lon - $t1 - $lon_min) / $lon_inc;
    $dy = ($lat - $t2 - $lat_min) / $lat_inc;
    
    $subLat = array_slice($gridlat, $yIdx - 1, 2);
    foreach ($subLat as &$row) {
        $row = array_slice($row, $xIdx - 1, 2);
    }
    unset($row); // Elimina la referencia al último elemento
    $IN['Lat'] = BiLin($subLat, $dx, $dy);
    $subLon = array_slice($gridlong, $yIdx - 1, 2);
    foreach ($subLon as &$row) {
        $row = array_slice($row, $xIdx - 1, 2);
    }
    unset($row); // Elimina la referencia al último elemento
    $IN['Lon'] = BiLin($subLon, $dx, $dy);
    return $IN;
}