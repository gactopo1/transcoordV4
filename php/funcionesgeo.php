<?php

require_once 'complejo.php';

function floorMod($a, $b){
    if ($a >= 0) {
        $ret = fmod($a, $b);
    }else{
        $ret = fmod($a, $b) + $b;
    }
}

function roundToDecimal($number, $decimals) {
    $factor = pow(10, $decimals);
    return round($number * $factor) / $factor;
}

function ipow($complejo,$n){
    //potencia de un complejo
    $a = $complejo->real; // Parte real
    $b = $complejo->imaginario; // Parte imaginaria
    $magnitud = sqrt($a * $a + $b * $b);
    $argumento = atan2($b, $a);
    $magnitud_potencia = pow($magnitud, $n);
    $argumento_potencia = $n * $argumento;
    $parte_real = $magnitud_potencia * cos($argumento_potencia);
    $parte_imaginaria = $magnitud_potencia * sin($argumento_potencia);

    return new complejo($parte_real,$parte_imaginaria);
}

function iproduct($c1,$c2){
    //producto de complejos
    $a = $c1->real; // Parte real del primer complejo
    $b = $c1->imaginario; // Parte imaginaria del primer complejo
    $c = $c2->real; // Parte real del segundo complejo
    $d = $c2->imaginario; // Parte imaginaria del segundo complejo

    // Calcular las partes real e imaginaria del producto
    $producto_real = $a * $c - $b * $d;
    $producto_imaginario = $a * $d + $b * $c;
    return new complejo($producto_real,$producto_imaginario);
}

function iproductesc($esc,$com){
    //producto de un escalar por un complejo
    return new complejo($com->real*$esc,$com->imaginario*$esc);
}

function isumaesc($esc,$com){
    //suma de un escalar con un complejo
    return new complejo($com->real+$esc,$com->imaginario);
}

function isuma($c1,$c2){
    //suma de complejos
    $sr = $c1->real + $c2->real;
    $si = $c1->imaginario + $c2->imaginario;
    return new complejo($sr,$si);
}

function iresta($c1,$c2){
    //resta de dos complejos
    return new complejo($c1->real-$c2->real,$c1->imaginario-$c2->imaginario);
}
/*
function idiv($c1,$c2){
    //division de complejos
    // Calcular el numerador de la división
    $numerador_real = ($c1->real * $c2->real) + ($c1->imaginario * $c2->imaginario);
    $numerador_imaginario = ($c1->imaginario * $c2->real) - ($c1->real * $c2->imaginario);
    // Calcular el denominador de la división
    $denominador = pow($c2->real,2) + pow($c1->imaginario,2);
    // Calcular la parte real e imaginaria del resultado
    $division_real = $numerador_real / $denominador;
    $division_imaginaria = $numerador_imaginario / $denominador;
    return new complejo($division_real,$division_imaginaria);
}
*/

function idiv($c1,$c2){
    // Calcular el denominador para la división
    $denominador = $c2->real * $c2->real + $c2->imaginario * $c2->imaginario;

    // Calcular las partes real e imaginaria del resultado
    $parteRealResultado = ($c1->real * $c2->real + $c1->imaginario * $c2->imaginario) / $denominador;
    $parteImaginariaResultado = ($c1->imaginario * $c2->real - $c1->real * $c2->imaginario) / $denominador;    
    return new complejo($parteRealResultado,$parteImaginariaResultado);
}

function idivesc($esc,$com){
    $div= new complejo($com->real/$esc,$com->imaginario/$esc);
    return $div;
}

function bulirsch($lim, $phi, $k0){
    //Caculo de Integral Eliptica de 1er Orden
    $Sp = sin($phi);
    $Ca = pow(10 , -3);
    $Cb = pow(10 , -9);
    $Ep = pow(10 , -6);
    $h = pow($Sp , 2);
    $k = pow(1 - $k0 , 0.5);
    if($h <= $Cb || $phi === 0){
        $resp = 0.0;
    }else if ($h >= 1 || abs($lim) === M_PI_2){
        if ($k <= $Ep){
            $resp = 9999999;
        }else{
            $m = 1;
            While (abs($h - $k) > ($Ca * $m)){
                $h = $m;
                $m = $k + $m;
                $k = pow($h * $k , 0.5);
                $m = $m / 2;
            }
            $resp = M_PI * $m *  ($Sp < 0 ? -1 : 1);
        }
    }else if (($h < 1 && $h > $Cb) || (abs($phi) < M_PI_2 && abs($phi) > 0)){
        if ($k <= $Ep){
            $resp = log((1 + $Sp) / (1 - $Sp)) / 2;
        }else{
            $y = pow((1 - $h) / $h , 0.5);
            $n = 0;
            $m = 1;
            while(true){
                $p = $m * $k;
                $g = $m;
                $m = $k + $m;
                $y = $y - ($p / $y);
                if (abs($y) <= 0){
                    $y = $Cb * pow(p , 0.5);
                }
                if (abs($g - $k) > $Ca * $g){
                    $k = 2 * pow($p , 0.5);
                    $n = $n + $n;
                }
                if ($y < 0){
                    $n = $n + 1;
                }
                if (abs($g - $k) > $Ca * $g){
                    break;
                }
            }
            if ($y < 0) {
                $n = $n + 1;
            }
            $resp = (atan($m / $y) + M_PI * $n) / $m * ($Sp < 0 ?  -1 : 1);
        }
    }
    return $resp;
}

function Oblicua($di, $lap, $lop, $rot, $ela, $nlo) {
    //$lap - latitud del polo   $lop - longitud del polo    $rot - rotacion de la proyeccion
    if ($di) {
        if ($lap === M_PI_2){
            $la1 = $ela;
        }else{
            $la1 = Asin(Sin($lap) * Sin($ela) + Cos($ela) * Cos($lap) * Cos($lop - $nlo));
        }
        if ($lap === M_PI_2){
            $lo1 = $nlo - $lop;
        }else if ($lap === M_PI_2){
            $lo1 = $lop - $nlo - M_PI;
        }else{
            $lo1 = Acos((Cos($lap) * Sin($ela) - Sin($lap) * Cos($ela) * Cos($lop - $nlo)) / Cos($la1)) - M_PI;
            if (!is_numeric($lo1)) {
                if ((Cos($lop - $nlo) >= 0 && $ela < $lap) || (Cos($lop - $nlo) < 0 && $ela < -$lap)) {
                    $lo1 = 0.0;
                }else{
                    $lo1 = -M_PI;
                }
            }else if (Sin($nlo - $lop) > 0) {
                $lo1 = -$lo1;
            }
        }
        $lo1 = $lo1 - $rot;
        if (Abs($lo1) > M_PI) {
            $lo1 = floorMod($lo1 + M_PI, 2 * M_PI) - M_PI;
        }
        $v['ela'] = $la1;
        $v['nlo'] = $lo1;
    }else{
        $lo1 = $nlo + $rot;
        if ($lap === M_PI_2) {
            $laf = $ela;
        }else{
            $laf = Asin(Sin($lap) * Sin($ela) - Cos($lap) * Cos($lo1) * Cos($ela));
        }
        $T1 = Sin($ela) / Cos($lap) / Cos($laf) - Tan($lap) * Tan($laf);
        if ($lap === M_PI_2) {
            $lof = $lo1 + $lop;
        }else if ($lap === -M_PI_2) {
            $lof = -$lo1 + $lop + M_PI;
        }else if (Abs($T1) > 1) {
            if (($lo1 > 0 && $ela < -$lap) || ($lo1 !== 0 && $ela < $lap)){
                $lof = $lop + M_PI;
            }else{
                $lof = $lop;
            }
        }else if (Sin($lo1) > 0) {
            $lof = $lop + Acos($T1);
        }else{
            $lof = $lop - Acos($T1);
        }
        if (Abs($lof) > M_PI){ 
            $lof = floorMod($lof + M_PI, 2 * M_PI);
        }
        $v['ela'] = $laf;
        $v['nlo'] = $lof;
    }
    return $v;
}

function fsemimenorAF($a,$f){
        // elip13 - semi eje menor del elipsoide dados a (semieje mayor) y f (aplanamiento)
        $b = $a-($a*$f);
        return $b;
    }

    function fsemimenorAE($a, $e){
        // elip14 - semi eje menor del elipsoide dados a (semieje mayor) y e (exentricidad)
        $b = $a - ($a * (1 - pow((1 - pow($e, 2)), 0.5)));
        return $b;
    }

    function fexentricidadAB($a,$b){
        // elip15 - exentricidad del elipsoide dados a (semieje mayor) y b (semieje menor)
        $e = pow((pow($a,2) - pow($b,2)) / pow($a,2),0.5);
        return $e;
    }   
        
    function fexentricidadF($f){
        // elip16 - exentricidad del elipsoide dado f (aplanamiento del elipsoide)
        $e = pow($f * (2 - $f),0.5);
        return $e;    
    }

    function fexentricidad2F($f){
        // elip17 - exentricidad del elipsoide al cuadrado dado f (aplanamiento del elipsoide)
        $e = (2 * $f) - pow($f,2);
        return $e;
    }

    function f2exentricidadAB($a,$b){
        // elip18 - segunda exentricidad del elipsoide dados a (semieje mayor) y b (semieje menor)
        $e = pow((pow($a,2) - pow($b,2)) / pow($b,2),0.5);
        return $e; 
    }
    
    function f2exentricidadE($e){
        // elip19 - segunda exentricidad del elipsoide dado e (exentricidad del elipsoide)
        $ee = pow(pow($e,2) / (1 - pow($e,2)),0.5);
        return $ee;
    }

    function f2exentricidad2E($e){
        // elip110 - segunda exentricidad del elipsoide al cuadrado dado e (exentricidad del elipsoide)
        $ee = pow(e,2) / (1 - pow($e,2));
        return $ee;
    }

    function faplanamientoE($e){
        // elip111 - aplanamiento del elipsoide dado e (exentricidad del elipsoide)
        $f = 1 - pow(1 - pow($e,2),0.5);
        return $f;
    }

    function faplanamientoAE($a,$b){
        // elip112 - aplanamiento del elipsoide dados a (semieje mayor) y b (semieje menor)
        $f = ($a - $b) / $a;
        return $f;
    }

    function fnAB($a,$b){
        //elip113
        $n = ($a - $b) / ($a + $b);
        return $n;
    }

    function fnF($f){
        $n = $f / (2 - $f);
        return $n;
    }

    function fradiopolarAB($a,$b){
        // elip116 - Radio polar de curvatura dados a (semieje mayor) y b (semieje menor)
        $c = pow($a,2) / $b;
        return $c;
    }

    function fradiopolarAF($a,$f){
        // elip117 - Radio polar de curvatura dados a (semieje mayor) y f (aplanamiento)
        $c = pow($a,2) / ($a - ($a * $f));
        return $c;
    }

    function fradiocurvaturaverticalAEL($a,$e,$la){
        // elip21 - Radio de curvatura en el primer vertical dados a , e y la latitud del punto
        $v = $a / (pow(1 - (pow($e,2) * pow(sin($la),2)),0.5));
        return $v;
    }

    function fradiocurvaturameridianoAEL($a,$e,$la){
        // elip22 - Radio de curvatura del meridiano de latitud la, dados a y e
        $m = ($a * (1 - pow($e, 2))) / pow((1 - (pow($e, 2) * pow(sin($la), 2))), 1.5);
        return $m;    
    }

    function fradioesferaautalicaAE($a,$e){
        // elip23 - Radio de la esfera de igual area (authalic sphere) dados a y e
        $r = $a * sqrt(((1 - ((1 - pow($e, 2)) / (2 * $e))) * (log((1 - $e) / (1 + $e)))) / 2);
        return $r;
    }

    function fradioesferaconformeAEL($a,$e,$la){
        // - elip24 - Radio de la esfera conforme dados a, e y la latitud del punto
        $rm=fradiocurvaturameridianoAEL($a, $e, $la);
        $rv=fradiocurvaturaverticalAEL($a, $e, $la);
        $r = pow($rm * $rv,0.5);
        return $r;
    }

    function fradiocurvaturaverticalABL($a,$b,$la){
        // elip25 - Radio de curvatura en el primer vertical dados a , b y la latitud del punto
        $v = pow($a,2) / pow((pow($a,2) * pow(cos($la),2)) + (pow($b,2) * pow(sin($la),2)),0.5);
        return $v;
    }

    function flatconformeEL($e,$la){
        // elip31 - Latitud conforme en funcion de la latitud dados e y la
        $lc = 2 * atan(tan(M_PI_4 + ($la / 2)) * pow(((1 - ($e * sin($la))) / (1 + ($e * sin($la)))),($e / 2))) - M_PI_2;
        return $lc;
    }

    function flatconformeELserie($e,$la){
        // elip32 - Latitud conforme en funcion de la latitud dados e y la (desarrollo en serie)
        $lc = $la - (((pow($e,2) / 2) + (5 * pow($e, 4) / 24) + (3 * pow($e, 6) / 32) + (281 * pow($e, 8) / 5760)) * sin(2 * $la)) + (((5 * pow($e, 4) / 48) + (7 * pow($e, 6) / 80) + (697 * pow($e, 8) / 11520)) * sin(4 * $la)) - (((13 * pow($e, 6) / 480) + (461 * pow($e, 8) / 13440)) * sin(6 * $la)) + ((1237 * pow($e, 8) / 161280) * sin(8 * $la));
        return $lc;
    }

    function fexentPrima($e){
        //elip324
        $e1 = (1 - pow((1 - pow($e , 2)) , 0.5)) / (1 + pow((1 - pow($e , 2)) , 0.5));
        return $e1;
    }
    
    function finvlatconformeELc($e,$lc){
        // elip34 - Latitud en funcion de la latitud conforme lc dado e
        $lai = $lc;
        $i = 1;
        $tolerancia = 0.0000001;
        Do {
            $la = 2 * atan(tan((M_PI / 4) + ($lc / 2)) * pow(((1 + ($e * sin($lai))) / (1 - ($e * sin($lai)))), ($e / 2))) - (M_PI / 2);
            if (abs($la - $lai) < $tolerancia || $i > 100) {
                break;
            }
            $lai = $la;
            $i++;
        } while (true);
        return $la;
    }

    function finvlatconformeELcserie($e,$lc){
        // elip35 - Latitud en funcion de la latitud conforme x dado e (desarrollo en serie)
        $la = $lc + (((pow($e, 2) / 2) + (5 * pow($e, 4) / 24) + (pow($e, 6) / 12) + (13 * pow($e, 8) / 360)) * sin(2 * $lc)) + (((7 * pow($e, 4) / 48) + (29 * pow($e, 6) / 240) + (811 * pow($e, 8) / 11520)) * sin(4 * $lc)) + (((7 * pow($e, 6) / 120) + (81 * pow($e, 8) / 1120)) * sin(6 * $lc)) + ((4279 * pow($e, 8) / 161280) * sin(8 * $lc));
        return $la;
    }

    function flatisometricaElat($e,$la){
        // elip37 - Latitud isométrica en funcion de la latitud dade e
        $li = log(tan((M_PI / 4) + ($la / 2)) * pow((1 - ($e * sin($la))) / (1 + ($e * sin($la))), ($e / 2)));
        return $li;
    }

    function flatisometricaLatconf($lc){
        // elip38 - Latitud isométrica en funcion de la latitud conforme
        $li = log(tan((M_PI / 4) + ($lc / 2)));
        return $li;
    }

    function finvlatisometricaLatconf($li){
        //elip39 - Latitud conforme en funcion de la latitud isométrica
        $lc = 2 * atan(exp(1) ^ $li) - (M_PI / 2);
        return $lc;
    }

    function flatitudEli($e, $li){
        //elip310 - Latitud en funcion de la latitud isometrica dado e
        $lai = $li;
        $i = 1;
        Do{
            $la = 2 * atan(pow(exp(1), $li) * pow(((1 + ($e * Sin($lai))) / (1 - ($e * Sin($lai)))) , ($e / 2))) - (M_PI / 2);
            If(abs($la - $lai) < 0.0000001 OR $i > 100) {
                break;        
            }
            $lai = $la;
            $i++;
        }while(true);
        return $la;
    }

    function flatautalicaElat($q,$qp) {
        //elip311 - Latitud sobre la esfera de igual area (authalic latitude)dados e y la
        $la = asin($q / $qp);
        return $la;
    }

    function fqEla($e, $la){
        //elip312 - 'q = (1-e²){sin la / (1-e² sin²la) - (1/(2e))ln[(1-e sin la)/(1+e sin la)]}
        $q = (1 - pow($e , 2)) * ((Sin($la) / (1 - (pow($e , 2) * pow(Sin($la) , 2)))) - ((1 / (2 * $e)) * log((1 - ($e * Sin($la))) / (1 + ($e * Sin($la))))));
        return $q;
    }

    function fradioesferaautalicaEAla($e, $a, $la){
        //elip313 - Radio de la esfera de igual area (authalic sphere) dados a, e y la
        If ($la < 0) {
            $polo = -90 * M_I / 180;
        }else{
            $polo = 90 * M_PI / 180;
        }
        $ra = $a * pow((fqEla($e, $polo) / 2) , 0.5);
        return $ra;
    }

    function flatautalicaElaserie($e,$la){
        //elip314 - Authalic Latitude, en funcion de la latitud dados e y la
        $lata = $la - ((pow($e , 2) / 3) + (31 * pow($e , 4) / 180) + (59 * pow($e , 6) / 560) * Sin(2 * $la)) + (((17 * pow($e , 4) / 360) + (61 * pow($e , 6) / 1260)) * Sin(4 * $la)) - ((383 * pow($e , 6) / 45360) * Sin(6 * $la));
        return $lata;
    }

    function flatElatautalica($e, $lh){
        //elip318 - Latitud en funcion de Authalic Latitude
        $la = $lh + (((pow($e , 2) / 3) + (31 * pow($e , 4) / 180) + (517 * pow($e , 6) / 5040)) * Sin(2 * $lh)) + (((23 * pow($e , 4) / 360) + (251 * pow($e , 6) / 3780)) * Sin(4 * $lh)) + ((761 * pow($e , 6) / 45360) * Sin(6 * $lh));
        return $la;
    }
    
    function farcmerEqLat($a, $e, $la){
        //elip321 - Arco de Meridiano, desde el ecuador al punto de latitud la
        $arc = $a * (((1 - (pow($e , 2) / 4) - (3 * pow($e , 4) / 64) - (5 * pow($e , 6) / 256)) * $la) - (((3 * pow($e , 2) / 8) + (3 * pow($e , 4) / 32) + (45 * pow($e , 6) / 1024)) * Sin(2 * $la)) + (((15 * pow($e , 4) / 256) + (45 * pow($e , 6) / 1024)) * Sin(4 * $la)) - ((35 * pow($e , 6) / 3072) * Sin(6 * $la)));
        return $arc;
    }
    
    function flatLatRec26($e1, $lr){
        //elip326 - Latitud en funcion de la Latitud rectificada
        $la = $lr + (((3 * $e1 / 2) - (27 * pow($e1 , 3) / 32)) * Sin(2 * $lr)) + (((21 * pow($e1 , 2) / 16) - (55 * pow($e1 , 4) / 32)) * Sin(4 * $lr)) + ((151 * pow($e1 , 3) / 96) * Sin(6 * $lr)) + ((1097 * pow($e1 , 4) / 512) * Sin(8 * $lr));
        return $la;
    }
    
    function flatLatRec($e, $lr) {
        //elip327 - Latitud en funcion de la Latitud rectificada
        $e1 = fexentPrima($e);
        $lat = $lr + (((3 * $e1 / 2) - (27 * pow($e1 , 3) / 32) + (269 * pow($e1 , 5) / 512) - (6607 * pow($e1 , 7) / 24576)) * Sin(2 * $lr)) + (((21 * pow($e1 , 2) / 16) - (55 * pow($e1 , 4) / 32) + (6759 * pow($e1 , 6) / 4096)) * Sin(4 * $lr)) + (((151 * pow($e1 , 3) / 96) - (417 * pow($e1 , 5) / 128) + (87963 * pow($e1 , 7) / 20480)) * Sin(6 * $lr)) + (((1097 * pow($e1 , 4) / 512) - (15543 * pow($e1 , 6) / 2560)) * Sin(8 * $lr)) + (((8011 * pow($e1 , 5) / 2560) - (69119 * pow($e1 , 7) / 6144)) * Sin(10 * $lr)) + ((293393 * pow($e1 , 6) / 61440) * Sin(12 * $lr)) + ((6845701 * pow($e1 , 14) / 860160) * Sin(14 * $lr));
        return $lat;
    }
    
    function farcmerAELa($a, $e, $la){
        //elip328 - Arco de Meridiano, desde el ecuador al punto de latitud la
        $t1 = (((1 - (pow($e , 2) / 4) - (3 * pow($e , 4) / 64) - (5 * pow($e , 6) / 256) - (175 * pow($e , 8) / 16384) - (441 * pow($e , 10) / 65536) - (4851 * pow($e , 12) / 1048576) - (14157 * pow($e , 14) / 4194304)) * $la) + ((-(3 * pow($e , 2) / 8) - (3 * pow($e , 4) / 32) - (45 * pow($e , 6) / 1024) - (105 * pow($e , 8) / 4096) - (2205 * pow($e , 10) / 131072) - (6237 * pow($e , 12) / 524288) - (297297 * pow($e , 14) / 33554432)) * Sin(2 * $la)) + (((15 * pow($e , 4) / 256) + (45 * pow($e , 6) / 1024) + (525 * pow($e , 8) / 16384) + (1575 * pow($e , 10) / 65536) + (155925 * pow($e , 12) / 8388608) + (495495 * pow($e , 14) / 33554432)) * Sin(4 * $la)));
        $t2 = ((-(35 * pow($e , 6) / 3072) - (175 * pow($e , 8) / 12288) - (3675 * pow($e , 10) / 262144) - (13475 * pow($e , 12) / 1048576) - (385385 * pow($e , 14) / 33554432)) * Sin(6 * $la)) + (((315 * pow($e , 8) / 131072) + (2205 * pow($e , 10) / 524288) + (43659 * pow($e , 12) / 8388608) + (189189 * pow($e , 14) / 33554432)) * Sin(8 * $la)) + ((-(693 * pow($e , 10) / 1310720) - (6237 * pow($e , 12) / 5242880) - (297297 * pow($e , 14) / 167772160)) * Sin(10 * $la)) + (((1001 * pow($e , 12) / 83)));
        $am = $a * ($t1 + $t2);
        return $am;
    }
    
    function flatrecAEM($a, $e, $m) {
        //elip719 - Latitud rectificada en funcion de M
        $lr = $m / ($a * (1 - (pow($e , 2) / 4) - (3 * pow($e , 4) / 64) - (5 * pow($e , 6) / 256)));
        return $lr;
    }
    
    function elipx1($b) {
        $res = Asin(Sin($b) * (pow(3 , 0.5) / 2));
        return $res;
    }
    
    function elipx2($t){
        $lh = Asin((2 * Sin($t)) / pow(3 , 0.5));
        return $lh;
    }
    
    function elipx3($parametro){
        $res = M_PI_2 - (2 * Atan($parametro));
        return $res;
    }
    
    function elipx4($e, $la) {
        $res = Tan(M_PI_4 + ($la / 2)) * pow(((1 - ($e * Sin($la))) / (1 + ($e * Sin($la)))),($e / 2));
        return $res;
    }
    
    function elipx4_1($e, $la){
        $res = Tan(M_PI_4 - ($la / 2)) / pow(((1 - ($e * Sin($la))) / (1 + ($e * Sin($la)))) , ($e / 2));
        if (Abs($res) < 0.000000000001) {
            $res = 0.0;
        }
        return $res;
    }
    
    function elipx5($e, $la){
        $k = Cos($la) / pow((1 - (pow($e , 2) * pow(Sin($la) , 2))) , 0.5);
        return $k;
    }    
    
    function elipx7($k0, $e){
        $la1 = asin(pow((pow($k0,2) - 1) / (pow($k0,2) * pow($e,2) - 1),0.5));
        return $la1;
    }
    
    function elipx8($e, $la){
        $alfa = (1 - pow($e , 2)) * ((Sin($la) / (1 - (pow($e , 2) * pow(Sin($la) , 2)))) - ((1 / (2 * $e)) * Log((1 - ($e * Sin($la))) / (1 + ($e * Sin($la))))));
        return $alfa;
    }
    
    function elipx9($a, $e, $la, $la0){
        //Latitud isométrica en funcion de la  y  la0
        $u = fradiocurvaturaverticalAEL($a, $e, $la);
        $u0 = fradiocurvaturaverticalAEL($a, $e, $la0);
        $li = Atan(((1 - pow($e , 2)) * Tan($la)) + (pow($e , 2) * $u0 * Sin($la0) / ($u * Cos($la))));
        return $li;
    }
    
    Function aiken($x, $y, $n, $k){
        //Interpolacion de Aiken-Neville
        $p=Array();
        for ($i = 0; $i <= $n - 1; $i++) {
            $p[$i][0] = $y[$i];
        }        
        For ($i = 1 ; $i <= $n - 1 ; $i++){
            For ($o = 1 ; $o <= $i ; $o++){
                $indi=$i-$o;
                $t1 = $k - $x[$indi];
                $t2 = $p[$i][$o - 1];
                $t3 = $k - $x[$i];
                $t4 = $p[$i - 1][$o - 1];
                $t5 = $x[$i] - $x[$indi];
                $p[$i][$o] = (($t1 * $t2) - ($t3 * $t4)) / $t5;
            }
        }
        return $p[$n-1][ $n-1];
    }
    
    function felliptic($f, $alfa, $k){
        return $alfa + (1 - $alfa) * pow(1 - pow($f , $k),(1 / $k));
    }

    function adsimp($a, $b, $fa, $fm, $fb, $v0, $dep, $tol, $alfa, $k){
        $h = $b - $a;
        $f1 = felliptic($a + $h * 0.25, $alfa, $k);
        $f2 = felliptic($b - $h * 0.25, $alfa, $k);
        $s1 = $h * ($fa + 4 * $f1 + $fm) / 12;
        $SR = $h * ($fm + 4 * $f2 + $fb) / 12;
        $s2 = $s1 + $SR;
        $err = ($s2 - $v0) / 15;
        if ($dep > 20){
            $ret = $s2 + $err;
        }else if( Abs($err) < $tol){
            $ret = $s2 + $err;
        }else{
            $m = $a + $h * 0.5;
            $v1 = adsimp($a, $m, $fa, $f1, $fm, $s1, $dep + 1, $tol * 0.5, $alfa, $k);
            $v2 = adsimp($a, $m, $fa, $f1, $fm, $s1, $dep + 1, $tol * 0.5, $alfa, $k);
            $ret = $v1 + $v2;
        }
        return $ret;
    }

    function integrate($a, $b, $alfa, $k, $tol){
        $fa = felliptic($a, $alfa, $k);
        $fm = felliptic(0.5 * ($a + $b), $alfa, $k);
        $fb = felliptic($b, $alfa, $k);
        $v0 = ($fa + 4 * $fm + $fb) * ($b - $a) / 6;
        return adsimp($a, $b, $fa, $fm, $fb, $v0, 1, $tol, $alfa, $k);
    }

    function fzeta($f, $alfa, $k){
        return integrate(0, $f, $alfa, $k, 0.0001);
    }

    function fy($x, $aprox){
        $rmin = 0;
        $rmax = 1000;
        $r = 500;
        while ($r > $rmin){
            if ($aprox[$r] > $x){
                $rmax = $r;
                $r--;
            }else{
                $rmin = $r;
            }
        }
        $u = $aprox[$r + 1] - $aprox[$r];
        if ($u !== 0.0){
            $u = ($x - $aprox[$r + 1]) / $u;
        }
        $ret=($r + 1 + $u) / 1000;
        return $ret;
    }