<?php

require_once 'funcionesgeo.php';
require_once 'complejo.php';

function proy182a($di, $pp, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    if ($di) {
        if (abs($ela) === M_PI_2){
            $v['ela'] = 0;
            $v['nlo'] = (1.85407 / $r) * ($ela < 0 ? -1 : 1);
            $v['h']=$h;
        }else{
            $r2 = pow(2 , 0.5);
            switch ($pp){
                Case 1: //Guyou
                    $cosa = (cos($ela) * sin($nlo - $lo0) - sin($ela)) / $r2;
                    $cosb = (cos($ela) * sin($nlo - $lo0) + sin($ela)) / $r2;
                    $sina = sin(acos($cosa));
                    $sinb = sin(acos($cosb));
                    $m = asin(pow(1 + $cosa * $cosb - $sina * $sinb , 0.5) * (($nlo - $lo0) < 0 ? -1 : 1));
                    $n = asin(pow(1 - $cosa * $cosb - $sina * $sinb , 0.5) * ($ela < 0 ? -1 : 1));
                    break;
                Case 2: //Pierce Quincuncial
                    $cosa = cos($ela) * (sin($nlo - $lo0) + cos($nlo - $lo0)) / $r2;
                    $cosb = cos($ela) * (sin($nlo - $lo0) - cos($nlo - $lo0)) / $r2;
                    $sina = sin(acos($cosa));
                    $sinb = sin(acos($cosb));
                    $m = asin(pow(1 + $cosa * $cosb - $sina * $sinb , 0.5) * (($nlo - $lo0) < 0 ? -1 : 1));
                    $n = asin(pow(1 - $cosa * $cosb - $sina * $sinb , 0.5) * (($nlo - $lo0) < 0 ? 1 : -1));
                    break;
                Case 3: //Adams of Hemisphere in a Square
                    $cosa = cos($ela) * sin($nlo - $lo0);
                    $cosb = cos(M_PI_2 - $ela);
                    $sina = sin(acos($cosa));
                    $sinb = sin(M_PI_2 - $ela);
                    $m = asin(pow(1 + $cosa * $cosb - $sina * $sinb , 0.5) * ((sin($ela) + $cosa) < 0 ? -1 : 1));
                    $n = asin(pow(1 - $cosa * $cosb - $sina * $sinb , 0.5) * ((sin($ela) - $cosa) < 0 ? -1 : 1));
                    break;                
                Case 4: //Adams of the World in a Square I
                    $lap = asin(tan($ela / 2));
                    $cosa = (cos($lap) * sin(($nlo - $lo0) / 2) - sin($lap)) / $r2;
                    $cosb = (cos($lap) * sin(($nlo - $lo0) / 2) + sin($lap)) / $r2;
                    $sina = sin(acos($cosa));
                    $sinb = sin(acos($cosb));
                    $m = asin(pow(1 + $cosa * $cosb - $sina * $sinb , 0.5) * (($nlo - $lo0) < 0 ? -1 : 1));
                    $n = asin(pow(1 - $cosa * $cosb - $sina * $sinb , 0.5) * ($ela < 0 ? -1 : 1));
                    break;                
                Case 5: //Adams of the World in a Square II
                    $lap = asin(tan($ela / 2));
                    $cosa = (cos($lap) * sin(($nlo - $lo0) / 2) - sin($lap)) / $r2;
                    $cosb = sin($lap);
                    $sina = sin(acos($cosa));
                    $sinb = sin(acos($cosb));
                    $m = asin(pow(1 + $cosa * $cosb - $sina * $sinb , 0.5) * ((sin($lap) + $cosa) < 0 ? -1 : 1));
                    $n = asin(pow(1 - $cosa * $cosb - $sina * $sinb , 0.5) * ((sin($lap) - $cosa) < 0 ? -1 : 1));
            }
            $m = (is_nan($m) ? 0 : $m);
            $n = (is_nan($n) ? 0 : $n);
            $v['ela'] = $r * bulirsch($m, $m, 0.5) + $fe;
            $v['nlo'] = $r * bulirsch($n, $n, 0.5) + $fn;
            $v['h']=$h;
        }
    }else{
        $v=proy182ainv($pp, $lo0, $fe, $fn, $r, $ela, $nlo,$h);
    }
    return $v;
}

function proy182ainv($pp, $lo0, $fe, $fn, $r, $ela, $nlo,$h){
    $y = $ela;
    $x = $nlo;
    $la = 0.0;
    $lo = 0.0;
    $err2 = 0.0;
    $dla = 0.0;
    $dlo = 0.0;
    $i = 0.0;
    $tx=0.0;
    $ty=0.0;
    $h=0.0;
    while(true){
        $p = proy182a(True, $pp, $lo0, $fe, $fn, $r, $la, $lo);
        $tx = $p['nlo'] - $x;
        $ty = $p['ela'] - $y;
        $h = pow($tx , 2) + pow($ty , 2);
        if ($h > $err2){
            $dla = $dla / 2;
            $dlo = $dlo / 2;
            $la = $la - $dla;
            $lo = $lo - $dlo;
        }
        $err2 = $h;
        $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
        $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
        $rla = proy182a(True, $pp, $lo0, $fe, $fn, $r, $la + $lae, $lo);
        $rlo = proy182a(True, $pp, $lo0, $fe, $fn, $r, $la, $lo + $loe);
        $dyla = ($rla['ela'] - $p['ela']) / $lae;
        $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
        $dylo = ($rlo['ela'] - $p['ela']) / $loe;
        $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
        $D = $dylo * $dxla - $dyla * $dxlo;
        if(abs($D)>0){
            $t = (abs($D) < 0.5 ? 0.5 : 1) / $D;
        }else{
            $t=0.0;
        }
        $dla = ($ty * $dxlo - $tx * $dylo) * $t;
        $dlo = ($tx * $dyla - $ty * $dxla) * $t;
        $la = $la + $dla;
        $lo = $lo + $dlo;
        if ((abs($dla) < 0.000000000001 && abs($dlo) < 0.000000000001) || $i > 300){
            break;
        }
        $i++;
    }
    $v['ela'] = $la;
    $v['nlo'] = $lo;
    $v['h']=$h;
    return $v;
}

function proy052($di, $lo0, $fn , $fe, $r, $ela, $nlo,$h){
    //QUARTIC AUTHALIC - Adams Orthembadic
    if($di) {
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * cos($ela) * pow(cos($ela / 2) , 2));
        $v['nlo'] = $fn + ($r * 2 * sin($ela / 2));
    }else{
        $v['ela'] = 2 * asin(($nlo - $fn) / (2 * $r));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * cos($lat) * pow(cos($lat / 2) , 2)));
    }
    $v['h']=$h;
    return $v;
}

function proy150($di, $la0, $lo0, $lab, $fn, $fe, $r, $ela, $nlo, $h){
    //Airy
    //la0 en grados  -   lab -> la1
    If (abs($la0) === M_PI_2){
        $aspec = 1;
    }else if (abs($la0) > 0 && abs($la0) < M_PI_2) {
        $aspec = 2;
    }else if ($la0 === 0) {
        $aspec = 3;
    }
    if ($di) {
        switch ($aspec){ 
            Case 1: //Polar
                $zz = 0.5 * M_PI - $ela;
                $cotz = 1 / tan($zz / 2);
                $secz = 1 / cos($zz / 2);
                $beta = 0.5 * M_PI - $lab;
                $cotb = 1 / tan($beta / 2);
                $secb = 1 / cos($beta / 2);
                if ($zz === 0) {
                    $p = 0;
                }else{
                    $p = 2 * $r * ($cotz * log($secz) + tan($zz / 2) * $cotb * $cotb * log($secb));
                }
                $v['ela'] = $fe + $p * sin($nlo - $lo0) * ($la0 < 0 ? -1 : 1);
                $v['nlo'] = $fn + (-$p * cos($nlo - $lo0) * ($la0 < 0 ? -1 : 1));
                break;
            Case 2: //Oblicua
                $beta = $lab;
                $cosz = sin($la0) * sin($ela) + cos($la0) * cos($ela) * cos($nlo - $lo0);
                if ($cosz === 1) {
                    $k = $r * (0.5 - log(cos($beta / 2)) / pow(tan($beta / 2) , 2));
                }else{
                    $k = -$r * (log((1 + $cosz) / 2) / (1 - $cosz) + 2 * (log(cos($beta / 2))) / (pow(tan($beta / 2) , 2) * (1 + $cosz)));
                }
                $v['ela'] = $fe + $r * $k * cos($ela) * sin($nlo - $lo0);
                $v['nlo'] = $fn + $r * $k * (cos($la0) * sin($ela) - sin($la0) * cos($ela) * cos($nlo - $lo0));
            Case 3: //Ecuatorial
                $beta = $lab;
                $cosz = cos($ela) * cos($nlo - $lo0);
                if ($cosz === 1) {
                    $k = $r * (0.5 - log(cos($beta / 2)) / pow(tan($beta / 2) , 2));
                }else{
                    $k = -$r * (log((1 + $cosz) / 2) / (1 - $cosz) + 2 * (log(cos($beta / 2))) / (pow(tan($beta / 2) , 2) * (1 + $cosz)));
                }
                $v['ela'] = $fe + $r * $k * cos($ela) * sin($nlo - $lo0);
                $v['nlo'] = $fn + $r * $k * sin($ela);
        }
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($y , 2) , 0.5);
        if (abs($la0) === M_PI_2) {
            $beta = 0.5 * M_PI - $lab;
        }else{
            $beta = $lab;
        }
        $zz = -$beta / 2;
        $b = 2 * log(cos($beta / 2)) / pow(tan($beta / 2) , 2);
        $i = 1;
        while(true){
            $zza = $zz;
            $dz = (2 / tan($zza / 2) * log(1 / cos($zza / 2)) - $b * tan($zza / 2) - $p) / (-log(1 / cos($zza / 2)) / pow(sin($zza / 2) , 2) + 1 - $b / pow(2 * cos($zza / 2) , 2));
            $zz = $zza - $dz;
            if (abs($zza - $zz) < 0.000000000001 && $i > 300) {
                break;
            }
            $i++;
        }
        $cosz = $cos($zz);
        if ($cosz === 1) {
            $k = $r * (0.5 - Log(Cos($beta / 2)) / pow(Tan($beta / 2) , 2));
        }else{
            $k = -$r * (Log((1 + $cosz) / 2) / (1 - $cosz) + 2 * (Log(Cos($beta / 2))) / (pow(Tan($beta / 2) , 2) * (1 + $cosz)));
        }
        switch ($aspec){ 
            Case 1: //Polar
                $v['ela'] = 0.5 * M_PI - $zz;
                $v['nlo'] = $lo0 + Acos($y / -$p);
            Case 2: //Oblicua
                $v['ela'] = 0.0;
                $v['nlo'] = 0.0;
            Case 3: //Ecuatorial
                $v['ela'] = asin($y / ($r * $k));
                $v['nlo'] = $lo0 + Asin($x / ($r * $k * Cos($v['ela'])));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy158($di, $lo0, $la0, $fn, $fe, $r, $ela, $nlo, $h){
    //Aitoff
    if ($di) {
        $cosc = Sin($la0) * Sin($ela) + Cos($la0) * Cos($ela) * Cos(0.5 * $nlo - $lo0);
        $c = Acos($cosc);
        if ($cosc === 1.0) {
            $k = 1;
            $v['ela'] = 0.0;
            $v['nlo'] = 0.0;
        }else{
            $k = $c / Sin($c);
            $v['ela'] = 2 * $r * $k * Cos($ela) * Sin(0.5 * $nlo - $lo0) + $fe;
            $v['nlo'] = $r * $k * Sin($ela) + $fn;
        }
    }else{
        $x = ($ela - $fe) / 2;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($y , 2) , 0.5);
        $c = $p / $r;
        $D = $p * Cos($la0) * Cos($c) - $nlo * Sin($la0) * Sin($c);
        $v['ela'] = Asin(Cos($c) * Sin($la0) + ($y * Sin($c) * Cos($la0) / $p));
        $v['nlo'] = 2 * ($lo0 + Atan($x * Sin($c) / $D));
    }
    $v['h']=$h;
    return $v;
}

function proy079($di, $c, $CM, $ela, $nlo, $h){
    //Alaska 27 - Zona 2 a 9  - cadena parametros: 0000,111111,222222   $C -> 111111  $CM - > 222222
    if ($di) {
        $las = Grados($ela) * 3600;
        $los = Grados($nlo) * 3600;
        $t1 = (1017862.15 * Cos($ela)) / pow((1 + 0.0068147849 * pow(Cos($ela) , 2)) , 0.5);
        $t2 = ($CM - $los) / pow(10 , 4);
        $t3 = (3.91740509 / pow(10 , 4)) * pow($t2 , 2) * (1 - 2 * pow(Cos($ela) , 2) - (0.681478 / pow(10 , 2)) * pow(Cos($ela) , 4));
        $t4 = (1 - 20 * pow(Cos($ela) , 2) + 23.6047 * pow(Cos($ela) , 4) + 0.4907 * pow(Cos($ela) , 6));
        $t5 = $las - 193900.05442 - (1052.893943 - 4.483386 * pow(Cos($ela) , 2) + (2.3559 / pow(10 , 2)) * pow(Cos($ela) , 4)) * pow((1 - pow(Cos($ela) , 2)) , 0.5) * Cos($ela);
        $t6 = ((24673.6748 * pow((1 - pow(Cos($ela) , 2)) , 0.5) * Cos($ela)) / pow((1 + 0.0068147849 * pow(Cos($ela) , 2)) , 0.5)) * pow($t2 , 2);
        $t7 = (1 + (1.958703 / pow(10 , 4)) * pow($t2 , 2) * (-1 + 6 * pow(Cos($ela) , 2) + (6.133306 / pow(10 , 2)) * pow(Cos($ela) , 4) + (1.8577 / pow(10 , 4)) * pow(Cos($ela) , 6)) + (1.5346 / pow(10 , 8)) * pow($t2 , 4) * (1 - 60 * pow(Cos($ela) , 2) + 117.75 * pow(Cos($ela) , 4) + 4.089 * pow(Cos($ela) , 6)));
        $v['ela'] = $c + $t1 * $t2 * (1 - $t3 + (4.60382 / pow(10 , 8)) * pow($t2 , 4) * $t4);
        $v['nlo'] = 101.269278503 * $t5 + $t6 * $t7;
    }else{
        $wm = 193900.05442 + 0.00987466302498 * $nlo;
        $wr = ($wm / 3600) * (M_PI / 180);
        $t1 = (1047.546691 + 6.193011 * pow(Cos($wr) , 2) + (5.0699 / pow(10 , 2)) * pow(Cos($wr) , 4));
        $t2 = pow((1 - pow(Cos($wr) , 2)) , 0.5) * Cos($wr);
        $lam = $wm + $t1 * $t2;
        $Lar = ($lam / 3600) * (M_PI / 180);
        $t3 = ($ela - $c) / pow(10 , 6);
        $t4 = 233.973645 * pow($t3 , 2) * pow((1 + 0.0068147849 * pow(Cos($Lar) , 2)) , 2) * pow((1 / pow(Cos($Lar) , 2) - 1) , 0.5);
        $t5 = (1.8905604 / pow(10 , 4)) * pow($t3 , 2) * (1.9591113 + (3 / pow(Cos($Lar) , 2)) + (8.1359 / pow(10 , 2)) * pow(Cos($Lar) , 2) + (2.79 / pow(10 , 4)) * pow(Cos($Lar) , 4));
        $t6 = 1.42969 / pow(10 , 8) * pow($t3 , 4) * (1 + 0.0068147849 * pow(Cos($Lar) , 2)) * (15.5 + 45 / pow(Cos($Lar) , 4) - 0.307 / pow(Cos($Lar) , 2) + 1.53 * pow(Cos($Lar) , 2));
        $t7 = 9824.513072 * $t3 * pow((1 + 0.0068147849 * pow(Cos($Lar) , 2)) , 0.5) / Cos($Lar);
        $t8 = (3.7811208 / pow(10 , 4)) * (1 + 0.0068147849 * pow(Cos($Lar) , 2)) * pow($t3 , 2) * (-1 + (2 / pow(Cos($Lar) , 2)) + 0.0068147849 * pow(Cos($Lar) , 2));
        $t9 = (4.2890624 / pow(10 , 8)) * pow((1 + 0.0068147849 * pow(Cos($Lar) , 2)) , 2) * pow($t3 , 4) * (1.054 + (24 / pow(Cos($Lar) , 4)) - (20 / pow(Cos($Lar) , 2)) - (1.36 / pow(10 , 2)) * pow(Cos($Lar) , 2));
        $las = $lam - $t4 * (1 - $t5 + $t6);
        $los = $CM - $t7 * (1 - $t8 + $t9);
        $v['ela'] = ($las / 3600) * (M_PI / 180);
        $v['nlo'] = ($los / 3600) * (M_PI / 180);
    }
    $v['h']=$h;
    return $v;
}

function proy078($di, $e, $lo0, $ela, $nlo, $h){
//Alaska 27 - Zona 1
    $a=6388906.01513;
    $b=1.00029977273;
    $c=0.00447599131;
    $d=6386352.67013;
    $f=0.327015517176;
    $g=0.945018968871;
    //$h=0.3460412203;
    //$i=1.0015773595;
    if ($di) {
        $nu = Log(Tan(M_PI_4 + ($ela / 2))) - ($e / 2) * Log((1 + $e * Sin($ela)) / (1 - $e * Sin($ela)));
        $bnu = $b * $nu + $c;
        $blo = $b * ($nlo - $lo0);
        $p = (exp($bnu) - exp(-$bnu)) / 2;
        $q = (exp($bnu) + exp(-$bnu)) / 2;
        $u = $d * Atan(($g * $p + $f * Sin($blo)) / Cos($blo));
        $uv = ($d / 2) * Log(($q + $f * $p - $g * Sin($blo)) / ($q - $f * $p + $g * Sin($blo)));
        $v['ela'] = 3.28083333333 * (-0.6 * $u + 0.8 * $uv + 5000000);
        $v['nlo'] = 3.28083333333 * (0.8 * $u + 0.6 * $uv - 5000000);
    }else{
        $u = -0.182880365761 * $ela + 0.243840487681 * $nlo + 7000000;
        $uv = 0.243840487681 * $ela + 0.182880365761 * $nlo - 1000000;
        $r = (exp($uv / $d) - exp(-$uv / $d)) / 2;
        $S = (exp($uv / $d) + exp(-$uv / $d)) / 2;
        $t1 = $S + $f * $r + $g * Sin($u / $d);
        $t2 = $S - $f * $r - $g * Sin($u / $d);
        $nu = (1 / (2 * $b)) * Log($t1 / $t2) - ($c / $b);
        $xr = 2 * Atan(exp($nu)) - M_PI_2;
        $Lar = $xr + (0.006761032571 + 0.000053172205 * pow(Cos($xr) , 2) + 0.000000573027 * pow(Cos($xr) , 4) + 0.000000007128 * pow(Cos($xr) , 6)) * Sin($xr) * Cos($xr);
        $las = 206264.806247 * $Lar;
        $t3 = ($f * Sin($u / $d)) - ($g * $r);
        $t4 = Cos($u / $d);
        $v['ela'] = ($las / 3600) * (M_PI / 180);
        $v['nlo'] = $lo0 + ((1 / $b) * Atan($t3 / $t4));
    }
    $v['h']=$h;
    return $v;
}

function epsg9822($di, $la1, $la2, $la0, $lo0, $fn, $fe, $a, $e, $ela, $nlo, $h){
    //Albers Equal Area
    $m1 = elipx5($e, $la1);
    $m2 = elipx5($e, $la2);
    $al0 = elipx8($e, $la0);
    $al1 = elipx8($e, $la1);
    $al2 = elipx8($e, $la2);
    $n = (pow($m1 , 2) - pow($m2 , 2)) / ($al2 - $al1);
    $c = pow($m1 , 2) + ($n * $al1);
    $p0 = ($a * pow($c - $n * $al0 , 0.5)) / $n;
    if ($di) {
        $al = elipx8($e, $ela);
        $ti = $n * ($nlo - $lo0);
        $p = ($a * pow($c - $n * $al , 0.5)) / $n;
        $v['ela'] = $fe + ($p * Sin($ti));
        $v['nlo'] = $fn + $p0 - $p * Cos($ti);
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow(($p0 - $y) , 2),0.5);
        $al = ($c - (pow($p , 2) * pow($n , 2) / pow($a , 2))) / $n;
        $be = Asin($al / (1 - (((1 - pow($e , 2)) / (2 * $e)) * Log((1 - $e) / (1 + $e)))));
        $ti = Atan($x / ($p0 - $y));
        $v['ela'] = flatElatautalica($e, $be);
        $v['nlo'] = $lo0 + ($ti / $n);
    }
    $v['h']=$h;    
    return $v;
}

function proy144($di, $la1, $la2, $la0, $lo0, $fn, $fe, $r, $ela, $nlo, $h){
    //Albers Equal Area Spherical
    $n = (Sin($la1) + Sin($la2)) / 2;
    $c = pow(Cos($la1) , 2) + 2 * $n * Sin($la1);
    $p0 = ($r * pow($c - 2 * $n * Sin($la0), 0.5) ) / $n;
    if ($di){
        $p = ($r * pow($c - 2 * $n * Sin($ela), 0.5) ) / $n;
        $ti = $n * ($nlo - $lo0);
        $v['ela'] = $fe + $p * Sin($ti);
        $v['nlo'] = $fn + $p0 - $p * Cos($ti);
    }else{
        $x = $ela - $fe;
        $y = $p0 - $nlo + $fn;
        $p = pow(pow($x , 2) + pow($y , 2) , 0.5);
        $ti = Atan($x / $y);
        $v['ela'] = Asin(($c - pow($p * $n / $r , 2) ) / (2 * $n));
        $v['nlo'] = $lo0 + ($ti / $n);
    }
    $v['h']=$h;
    return $v;
}

function epsg9818($di, $la0, $lo0, $fn, $fe, $a, $e, $ela, $nlo, $h){
    //American Polyconic
    $m0 = farcmerEqLat($a, $e, $la0);
    if ($di) {
        $l = ($nlo - $lo0) * Sin($ela);
        $v0 = fradiocurvaturaverticalAEL($a, $e, $ela);
        $m = farcmerEqLat($a, $e, $ela);
        if ($ela === 0) {
            $v['ela'] = $fe + $a * ($nlo - $lo0);
            $v['nlo'] = $fn - $m0;
        }else{
            $v['ela'] = $fe + ($v0 * (1 / Tan($ela)) * Sin($l));
            $v['nlo'] = $fn + $m - $m0 + ($v0 * (1 / Tan($ela)) * (1 - Cos($l)));
        }
    }else{
        if ($m0 === ($nlo - $fn)){
            $v['ela'] = 0.0;
            $v['nlo'] = $lo0 + (($ela - $fe) / $a);
        }else{
            $aa = ($m0 + $nlo - $lo0) / $a;
            $bb = pow($aa , 2) + (pow($ela - $fe , 2)  / pow($a , 2));
            $phi = $aa;
            $i = 1;
            while(true){
                $phia = $phi;
                $c = pow(1 - (pow($e , 2) * pow(Sin($phia) , 2)), 0.5)  * Tan($phia);
                $Ca = $c;
                $m = farcmerEqLat($a, $e, $phia);
                $ma = $m;
                $mp = 1 - (pow($e , 2) / 4) - (3 * pow($e , 4) / 64) - (5 * pow($e , 6) / 256) - (2 * ((3 * pow($e , 2) / 8) + (3 * pow($e , 4) / 32) + (45 * pow($e , 6) / 1024)) * Cos(2 * $Ca)) + (4 * ((15 * pow($e , 4) / 256) + (45 * pow($e , 6) / 1024)) * Cos(4 * $Ca)) - (6 * (35 * pow($e , 6) / 3072) * Cos(6 * $Ca));
                $mpa = $mp;
                $j = $ma / $a;
                $Ja = $j;
                $phi = $phia - ($aa * ($Ca * $Ja + 1) - $Ja - 0.5 * (pow($Ja , 2) + $bb) * $Ca) / (pow($e , 2) * Sin(2 * $phia) * (pow($Ja , 2) + $bb - 2 * $aa * $Ja) / (4 * $Ca) + ($aa - $Ja) * ($Ca * $mpa - 2 / Sin(2 * $phia)) - $mpa);
                if (Abs($phia - $phi) < 0.000000000001 || $i > 300){
                    break;
                }
                $i++;
            }
            $v['ela'] = $phi;
            $v['nlo'] = $lo0 + (Asin((($ela - $fe) * $c) / $a) / Sin($v['ela']));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy194($p, $di, $lo0, $la1, $fn, $fe, $r, $ela, $nlo, $h){
    //p = "S" - Shield   p = "A" - Amulet
    if ($p === "S"){
        if ($di) {
            if ($ela <= 0){ //Bonne
                $v = proy116($di, $la1, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }else{ //Albers Equal Area
                $v = proy144($di, $la1, $la1, 0, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }
        }else{
            if ($nlo < 0){  //Bonne
                $v = proy116($di, $la1, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }else{ //Albers Equal Area
                $v = proy144($di, $la1, $la1, 0, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }
        }
    }else{
        if ($di) {
            if ($ela <= $la1){ //Bonne
                $v = proy116($di, $la1, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }else{ //Albers Equal Area
                $v = proy144($di, $la1, $la1, $la1, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }
        }else{
            if ($nlo < 0){  //Bonne
                $v = proy116($di, $la1, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }else{ //Albers Equal Area
                $v = proy144($di, $la1, $la1, $la1, $lo0, $fn, $fe, $r, $ela, $nlo, $h);
            }
        }
    }
    $v['h']=$h;
    return $v;
}

function proy116($di, $la0, $lo0, $fn, $fe, $r, $ela, $nlo, $h){
    //Bonne spherical
    if (abs($la0) > M_PI_2){
        $p0 = 0;
    }else{
        $p0 = $r / Tan($la0);
    }
    if ($di){
        $p = $p0 + $la0 - $ela;
        if (Abs($p0) > 0) {
            $ti = (($nlo - $lo0) * Cos($ela)) / $p;
            $v['ela'] = $fe + $p * Sin($ti);
            $v['nlo'] = $fn + $p0 - $p * Cos($ti);
        }else{
            $v['ela'] = 0.0;
            $v['nlo'] = 0.0;
        }
    }else{
        $x = $ela - $fe;
        $y = $p0 - $nlo + $fn;
        $p = pow(pow($x , 2) + pow($y , 2), 0.5);
        $ti = Atan($x / $y);
        $v['ela'] = $p0 + $la0 - $p;
        $v['nlo'] = (($ti * $p) / Cos($v['ela'])) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy173($lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Apian Globular I
    $v['nlo'] = $r * $ela + $fn;
    if (Abs($nlo - $lo0) >= 0.0000000001) {
        $p2=pow(M_PI_2,2);
        $f = ($p2 / Abs($nlo - $lo0) + Abs($nlo - $lo0)) / 2;
        $v['ela'] = (float) (($nlo - $lo0) < 0 ? -1 : 1) * $r * (Abs($nlo - $lo0) - $f + pow(pow($f , 2) - ((pow($v['nlo'] , 2) / pow($r , 2))) , 0.5)) + $fe;
    }else{
        $v['ela'] = 0.0;
    }
    $v['h']=$h;
    return $v;
}

function proy174($lo0, $fe, $fn, $r, $ela, $nlo, $h){
//Apian Globular II
$v['nlo'] = $r * $ela + $fn;

$v['ela'] = (float) ((2 * ($nlo - $lo0)) / M_PI) * pow(pow(M_PI_2 , 2) - pow($ela , 2),  0.5) + $fe;

$v['h']=$h;
return $v;
}

function proy105($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
//Arden Close
if ($di) {
    $Y1 = Log(Tan(M_PI_4 + ($ela / 2)));
    $Y2 = Sin($ela);
    $v['ela'] = $fe + $r * ($nlo - $lo0);
    $v['nlo'] = $fn + $r * ($Y1 + $Y2) / 2;
}else{
    $y = $ela-$fe;
    $x = $nlo-$fn;
    $la = 0.0;
    $lo = 0.0;
    $err2 = 0.0;
    $dla = 0.0;
    $dlo = 0.0;
    $i = 0;
    while(true){
        $p = proy105(True,$lo0, $fe, $fn, $r, $la, $lo);
        $tx = $p['nlo'] - $x;
        $ty = $p['ela'] - $y;
        $h = pow($tx , 2) + pow($ty , 2);
        if ($h > $err2) {
            $dla = $dla / 2;
            $dlo = $dlo / 2;
            $la = $la - $dla;
            $lo = $lo - $dlo;
        }
        $err2 = $h;
        $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
        $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
        $rla = proy105(True, $lo0, $fe, $fn, $r, $la + $lae, $lo);
        $rlo = proy105(True, $lo0, $fe, $fn, $r, $la, $lo + $loe);
        $dyla = ($rla['ela'] - $p['ela']) / $lae;
        $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
        $dylo = ($rlo['ela'] - $p['ela']) / $loe;
        $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
        $D = $dylo * $dxla - $dyla * $dxlo;
        if(abs($D)>0){
            $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
        }else{
            $t=1.0;
        }
        $dla = ($ty * $dxlo - $tx * $dylo) * $t;
        $dlo = ($tx * $dyla - $ty * $dxla) * $t;
        $la = $la + $dla;
        $lo = $lo + $dlo;
        if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) Or $i > 300){
            break;
        }
        $i++;
    }
    $v['ela'] = $la;
    $v['nlo'] = $lo;
}
$v['h']=$h;
return $v;
}

function proy184($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Armadillo
    $la0 = Radianes(20);
    $k = (1 + Sin($la0) - Cos($la0)) / 2;
    if ($di) {
        $las = -Atan((Cos($nlo - $lo0) / 2) / Tan($la0));
        $v['ela'] = $r * (1 + Cos($ela)) * Sin(($nlo - $lo0) / 2) + $fe;
        if ($ela > $las) {
            $v['nlo'] = $r * ($k + Sin($ela) * Cos($la0) - (1 + Cos($ela)) * Sin($la0) * Cos(($nlo - $lo0) / 2)) + $fe;
        }else{
            $v['nlo'] = 0.0;
        }
    }else{
        $x = ($ela - $fe) / $r;
        $y = ($nlo - $fn) / $r;
        $la = 0.0;
        $lo = 0.0;
        $i = 0;
        while(true){
            $a = 1 + Cos($la);
            $fx = $a * Sin($lo) - $x;
            $fy = $k + Sin($la) * Cos($la0) - $a * Sin($la0) * Cos($lo) - $y;
            $dxlo = $a * 0.5 * Cos($lo);
            $dxla = -Sin($lo) * Sin($la);
            $dylo = -Sin($la0) * $a * 0.5 * Sin($lo);
            $dyla = Cos($la0) * Cos($la) + Sin($la0) * Cos($lo) * Sin($la);
            $den = $dxla * $dylo - $dyla * $dxlo;
            $dlo = ($fy * $dxla - $fx * $dyla) / $den / 2;
            $dla = ($fx * $dylo - $fy * $dxlo) / $den;
            $dla = (Abs($dla) > 2 ? 0.5 * $dla : $dla);
            $lo = $lo - $dlo;
            $la = $la - $dla;
            if ($dlo === 0 && $dla === 0 || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = 2 * $lo + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy140($di , $Asp, $ela, $nlo, $h) {
    //Aspect Adaptative       -        $Asp  ->   $scrD->paraleloestandar1
    if ($di) {
        $a = Array(9.684, -33.44, 43.13, -19.77, -0.569, -0.875, 7.002, -5.948, -0.509, 3.333, -6.705, 4.148);
        $b = Array(0.0186, -0.0215, -1.179, 1.837);
        $AspL = 0.7;
        $LatL = M_PI_4;
        $AspR = Max(Min($Asp, 1.0), 0.3);
        $p1 = M_PI_2;
        $p2 = pow($p1 , 2);
        if ($AspR > $AspL) {
            $AspR = $AspL;
            $K21x = $b[0] + $AspL * $b[1];
            $K22x = $b[2] + $AspL * $b[3];
            $n2 = $LatL * ($K21x + pow($LatL , 2) * $K22x);
            $AspD = $AspR - $AspL;
            $K21 = $K21x * M_PI * $AspD / $n2;
            $K22 = $K22x * M_PI * $AspD / $n2;
        }else{
            $K21 = 0.0;
            $K22 = 0.0;
        }
        $K11x = $a[0] + $AspR * ($a[1] + $AspR * ($a[2] + $AspR * $a[3]));
        $K12x = $a[4] + $AspR * ($a[5] + $AspR * ($a[6] + $AspR * $a[7]));
        $K13x = $a[8] + $AspR * ($a[9] + $AspR * ($a[10] + $AspR * $a[11]));
        $n = $p1 * ($K11x + $p2 * ($K12x + $p2 * $K13x));
        $K11 = $K11x * $AspR * M_PI / $n;
        $K12 = $K12x * $AspR * M_PI / $n;
        $K13 = $K13x * $AspR * M_PI / $n;
        $norte = $ela * ($K11 + pow($ela , 2) * ($K12 + pow($ela , 2) * $K13));
        if (($AspR > $AspL) && (Abs($ela) > $LatL)) {
            $LatD = Abs($ela) - $LatL * ($ela < 0 ? -1 : 1);
            $norte = $norte + $LatD * ($K21 + pow($LatD , 2) * $K22);
        }
        $v['ela'] = $nlo;
        $v['nlo'] = $norte;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy140(True, $Asp, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy140(True, $Asp, $la + $lae, $lo);
            $rlo = proy140(True, $Asp, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if(abs($D)>0){
                $t = (Abs(D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t = 1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy138($di, $parametros, $rot, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
//Atlantis - Fairgrieve -  $lap - 111 - $lop - 222  -  $rot - rotacion de la proyeccion
    $laplop = explode(",", $parametros);
    $laplop[0]=Radianes($laplop[0]);
    $laplop[1]=Radianes($laplop[1]);
    if ($di){
        //Cálculo de las coordenadas en funcion de (lap, lop, Rot)
        $v = Oblicua(True, $laplop[0], $laplop[1], $rot, $ela, $nlo, $h);
        $v = proy023(true, $lo0, $fe, $fn, $r, $v['ela'], $v['nlo'], $h);
    }else{
        $v = proy023(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
        $v = Oblicua(False, $laplop[0], $laplop[1], $rot, $v['ela'], $v['nlo'], $h);
    }
    $v['h']=$h;
    return $v;
}

function proy023($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
//MOLLWEISE
if ($di){
    $tip1 = $ela;
    $tip2 = $ela;
    $i = 1;
    while(true){
        $dtip = -($tip1 + Sin($tip1) - (M_PI * Sin($ela))) / (1 + Cos($tip1));
        $tip2 = $tip1 + $dtip;
        $i++;
        if ((Abs($tip2 - $tip1) < 0.000000000001) || $i === 500) {
            break;
        }
        $tip1 = $tip2;
    }
    $ti = $tip2 / 2;
    $este = $fe + ((pow(8 , 0.5) / M_PI) * $r * ($nlo - $lo0) * Cos($ti));
    $norte = $fn + (pow(2 , 0.5) * $r * Sin($ti));
    $v['ela'] = $este;
    $v['nlo'] = $norte;
}else{
    $ti = Asin(($nlo - $fn) / (pow(2 , 0.5) * $r));
    $lat = Asin(((2 * $ti) + Sin(2 * $ti)) / M_PI);
    $lon = $lo0 + ((($ela - $fe) * M_PI) / (pow(8 , 0.5) * $r * Cos($ti)));
    $v['ela'] = $lat;
    $v['nlo'] = $lon;
}
$v['h']=$h;
return $v;
}

function proy166($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
//August Epicycloidal
if ($di) {
    $yx = proy165(2, True, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
    $v['ela'] = $fe + 0.5 * $r * $yx['ela'] * (3 + 3 * pow($yx['nlo'] , 2) - pow($yx['ela'] , 2));
    $v['nlo'] = $fn + 0.5 * $r * $yx['nlo'] * (3 + pow($yx['nlo'] , 2) - 3 * pow($yx['ela'] , 2));
}else{
    $x = ($nlo - $fn) / $r;
    $y = ($ela - $fe) / $r;
    $sn = pow((0.5 * (1 + pow($x , 2) + pow($y , 2) - pow((pow((1 + pow($x , 2) + pow($y , 2)) , 2) - 4 * pow($y , 2)) , 0.5))) , 0.5);
    $n = Asin($sn) / 3;
    $Ep = acosh($y / $sn) / 3;
    $x = 2 * sinh($Ep) * Cos($n);
    $y = 2 * cosh($Ep) * Sin($n);
    $v = proy165(2, False, $lo0, $fe, $fn, $r, $y, $x);
}
$v['h']=$h;
return $v;
}

function proy165($n, $di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //n = 2 Lagrange , n = 1 Lagrange(ecuatorial stereographic)
    If ($n === 1 || $n === 2){
        if ($di) {
            if ($ela === M_PI_2){
                $v['ela'] = $fe;
                $v['nlo'] = $fn + $r * $r * ($ela < 0 ? -1 : 1);
            }else{
                $lam = $nlo - $lo0;
                $u = atanh(Sin($ela));
                $v['ela'] = $fe + $r * (sinh($u / $n) / (cosh($u / $n) + Cos($lam / $n)));
                $v['nlo'] = $fn + $r * (Sin($lam / $n) / (cosh($u / $n) + Cos($lam / $n)));
            }
        }else{
            $x = ($nlo - $fn) / $r;
            $y = ($ela - $fe) / $r;
            if ($y === 0) {
                $v['ela'] = M_PI_2;
                $v['nlo'] = 0.0;
            }else{
                $v['nlo'] = $lo0 + $n * Atan((2 * $x) / (1 - pow($x , 2) - pow($y , 2)));
                if ($n === 1){
                    $v['ela'] = Asin((2 * $y) / (1 + pow($x , 2) + pow($y , 2)));
                }else{
                    $v['ela'] = $n * Atan((2 * $y) / (1 + pow($x , 2) + pow($y , 2)));
                }
            }
        }
    }else{
        $v['ela'] = 0.0;
        $v['nlo'] = 0.0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9820($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Lambert Azimuthal Equal Area
    if (Abs($la0) === M_PI_2){
        $aspec = 1;
    }else{
        $aspec = 2;
    }
    $m0 = elipx5($e, $la0);
    $q0 = fqEla($e, $la0);
    $qp = fqEla($e, M_PI_2);
    $beta0 = Asin($q0 / $qp);
    $rq = $a * pow($qp / 2,  0.5);
    $D = ($a * $m0) / ($rq * Cos($beta0));
    if ($di){
        //$m = elipx5($e, $ela);
        $q = fqEla($e, $ela);
        if ($aspec === 1) {
            if ($la0 < 0){
                $p = $a * pow($qp + $q,  0.5);
                $v['nlo'] = $p * Cos($nlo - $lo0);
            }else{
                $p = $a * pow($qp - $q,  0.5);
                $v['nlo'] = -$p * Cos($nlo - $lo0);
            }
            $v['ela'] = $p * Sin($nlo - $lo0);
        }else{
            $beta = Asin($q / $qp);
            $b = $rq * pow((2 / (1 + (Sin($beta0) * Sin($beta)) + (Cos($beta0) * Cos($beta) * Cos($nlo - $lo0)))) , 0.5);
            $v['ela'] = $fe + ($b * $D * Cos($beta) * Sin($nlo - $lo0));
            $v['nlo'] = $fn + (($b / $D) * (Cos($beta0) * Sin($beta) - Sin($beta0) * Cos($beta) * Cos($nlo - $lo0)));
        }
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fe;
        if ($aspec === 1) {
            $p = pow(pow($x , 2) + pow($y , 2),  0.5);
            $q = ($qp - pow($p / $a,  2)) * ($la0 < 0 ? -1 : 1);
            $beta = Asin(1 - pow($p , 2) / (pow($a , 2) * (1 - ((1 - pow($e , 2)) / (2 * $e)) * Log((1 - $e) / (1 + $e))))) * ($la0 < 0 ? -1 : 1);
            $v['ela'] = flatElatautalica($e, $beta);
            if ($la0 < 0){
                $v['nlo'] = $lo0 + Atan2($y, $x);
            }else{
                $v['nlo'] = $lo0 + Atn2(-$y, $x);
            }
        }else{
            $p = pow(pow($x / $D,  2) + pow($D * $y, 2),  0.5);
            $ce = 2 * Asin($p / (2 * $rq));
            if ($p === 0){
                $q = $qp * Sin($beta0);
                $beta = Asin($q / $qp);
            }else{
                $beta = Asin(Cos($ce) * Sin($beta0) + ($D * $y * Sin($ce) * Cos($beta0) / $p));
            }
            $v['ela'] = flatElatautalica($e, $beta);
            if ($p === 0){
                $v['nlo'] = 0.0;
            }else{
                
                $t1 = $D * $p * Cos($beta0) * Cos($ce) - pow($D , 2) * $y * Sin($beta0) * Sin($ce);
                $t2=$x * Sin($ce);
                $at = atan2($t2,$t1);
                $v['nlo'] = $lo0 + $at;
            }
        }
    }
    $v['h']=$h;
    return $v;
}

function epsg9831($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Guam - Azimuthal equidistant oblique and equatorial aspect
    $m0 = farcmerEqLat($a, $e, $la0);
    If ($di) {
        $x = ($a * ($nlo - $lo0) * Cos($ela)) / pow((1 - (pow($e , 2) * pow(Sin($ela) , 2))) , 0.5);
        $m = farcmerEqLat($a, $e, $ela);
        $v['ela'] = $x + $fe;
        $v['nlo'] = $m - $m0 + (( pow($x , 2) * Tan($ela) * pow(1 - pow($e , 2) * pow(Sin($ela) , 2) , 0.5)) / (2 * $a)) + $fn;
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $e1 = fexentPrima($e);
        $mp = $m0 + $y - (pow($x , 2) * Tan($la0) * pow((1 - (pow($e , 2) * pow(Sin($la0) , 2))) , 0.5) / (2 * $a));
        $up = flatrecAEM($a, $e, $mp);
        $phip = flatLatRec($e1, $up);
        $m2p = $m0 + $y - (pow($x , 2) * Tan($phip) * pow((1 - pow($e , 2) * pow(Sin($phip) , 2)) , 0.5) / (2 * $a));
        $u2p = flatrecAEM($a, $e, $m2p);
        $phi2p = flatLatRec($e1, $u2p);
        $m3p = $m0 + $y - ( pow($x , 2) * Tan($phi2p) * pow(1 - pow($e , 2) * pow(Sin($phi2p) , 2) , 0.5) / (2 * $a));
        $u3p = flatrecAEM($a, $e, $m3p);
        $v['ela'] = flatLatRec($e1, $u3p);
        $v['nlo'] = $lo0 + ($x * pow((1 - pow($e , 2) * pow(Sin($v['ela']) , 2)) , 0.5) / ($a * Cos($v['ela'])));
    }
    $v['h']=$h;
    return $v;
}

function proy152($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Polar Azimuthal Equidistant  la0 = pi/2 o -pi/2
    $mp = farcmerEqLat($a, $e, $la0);
    If ($di) {
        $m = farcmerEqLat($a, $e, $ela);
        if ($la0 < 0) {
            $p = $mp + $m;
        }else{
            $p = $mp - $m;
        }
        $v['ela'] = $p * Sin($nlo - $lo0) + $fe;
        if ($la0 < 0) {
            $v['nlo'] = $p * Cos($nlo - $lo0) + $fn;
        }else{
            $v['nlo'] = -$p * Cos($nlo - $lo0) + $fn;
        }
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $e1 = fexentPrima($e);
        $p = pow(pow($x , 2) + pow($y , 2), 0.5);
        if ($la0 < 0){
            $m = $p - $mp;
        }else{
            $m = $mp - $p;
        }
        $u = flatrecAEM($a, $e, $m);
        $v['ela'] = flatLatRec26($e1, $u);
        if ($la0 < 0) {
            $v['nlo'] = $lo0 + Atan($x / $y) + ($y < 0 ? M_PI : 0.0);
        }else{
            $v['nlo'] = $lo0 + Atan($x / (-$y)) + ((-$y) < 0 ? M_PI : 0.0);
        }
    }
    $v['h']=$h;
    return $v;
}

function proy154($di, $la0, $lo0, $fe, $fn, $ela, $nlo, $h) {
    //Guam 27
    if ($di) {
        $lamS = Grados($nlo) * 3600;
        $phis = Grados($ela) * 3600;
        $t1 = $phis - 48263.2837578 - (1052.893943 - 4.483386 * pow(Cos($ela) , 2) + 0.023559 * pow(Cos($ela) , 4)) * Sin($ela) * Cos($ela);
        $v['ela'] = $fe + ((30.92241724 * ($lamS - 521095.50254) * Cos($ela)) / pow(1 - 0.006768658 * pow(Sin($ela) , 2) , 0.5));
        $t2 = pow(($v['ela'] - $fe) / pow(10 , 4), 2)  * ((Tan($ela) * pow(1 - 0.006768658 * pow(Sin($ela) , 2) , 0.5) ) / 0.127564128);
        $v['nlo'] = $fn + 30.87002482 * $t1 + $t2;
    }else{
        $v['ela']=0.0;
        $v['nlo']=0.0;
        $v['h']=$h;
        $w1s = 48263.2837702 + 0.0323938839 * ($nlo - $fn - 1.8777 * pow(($ela - $fe) / pow(10 , 4), 2));
        $w1r = Radianes($w1s / 3600);
        $phi1s = $w1s + (1047.546691 + 6.193011 * pow(Cos($w1r) , 2) + 0.050699 * pow(Cos($w1r) , 4)) * Sin($w1r) * Cos($w1r);
        $phi1r = Radianes($phi1s / 3600);
        $t1 = ((Tan($phi1r) * pow(1 - 0.006768658 * pow(Sin($phi1r) , 2) , 0.5)) / 0.127564128);
        $w2s = 48263.2837702 + 0.0323938839 * ($nlo - $fn - pow(($ela - $fe) / pow(10 , 4) , 2) * $t1);
        $w2r = Radianes($w2s / 3600);
        $phi2s = $w2s + (1047.546691 + 6.193011 * pow(Cos($w2r) , 2) + 0.050699 * pow(Cos($w2r) , 4)) * Sin($w2r) * Cos($w2r);
        $phi2r = Radianes($phi2s / 3600);
        $t2 = (Tan($phi2r) * (pow(1 - 0.006768658 * pow(Sin($phi2r) , 2) , 0.5)) / 0.127564128);
        $w3s = 48263.2837702 + 0.0323938839 * ($nlo - $fn - pow(($ela - $fe) / pow(10 , 4) , 2) * $t2);
        $w3r = Radianes($w3s / 3600);
        $v['ela'] = Radianes(($w3s + (1047.546691 + 6.193011 * pow(Cos($w3r) , 2) + 0.050699 * pow(Cos($w3r) , 4)) * Sin($w3r) * Cos($w3r)) / 3600);
        $v['nlo'] = Radianes((521095.50254 + ((($ela - $fe) * pow(1 - 0.006768658 * pow(Sin($phi2r) , 2) , 0.5)) / (30.92241724 * Cos($phi2r)))) / 3600);
    }
    $v['h']=$h;
    return $v;
}

function proy153($di, $la0, $lo0, $fe, $fn,  $r, $ela, $nlo, $h){
//Azhimutal equidistant spherical
if ($di) {
    $cosc = Sin($la0) * Sin($ela) + Cos($la0) * Cos($ela) * Cos($nlo - $lo0);
    $c = Acos($cosc);
    if ($cosc === 1) {
        $k = 1.0;
        $v['ela'] = 0.0;
        $v['nlo'] = 0.0;
    }else{
        $k = $c / Sin($c);
        $v['ela'] = $r * $k * Cos($ela) * Sin($nlo - $lo0) + $fe;
        $v['nlo'] = $r * $k * (Cos($la0) * Sin($ela) - Sin($la0) * Cos($ela) * Cos($nlo - $lo0)) + $fn;
    }
}else{
    $x = $ela - $fe;
    $y = $nlo - $fn;
    $p = pow(pow($x , 2) + pow($y , 2) , 0.5);
    $c = $p / $r;
    $D = $p * Cos($la0) * Cos($c) - $y * Sin($la0) * Sin($c);
    $v['ela'] = Asin((Cos($c) * Sin($la0)) + (($y * Sin($c) * Cos($la0)) / $p));
    $v['nlo'] = $lo0 + Atan($x * Sin($c) / $D) + ($D < 0 ? M_PI : 0.0);
}
$v['h']=$h;
return $v;
}

function proy170($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Bacon Globular
    if ($di) {
        $v['nlo'] = $r * M_PI_2 * Sin($ela) + $fn;
        if (Abs($nlo - $lo0) >= 0.0000000001) {
            $f = (pow(M_PI_2 , 2) / Abs($nlo - $lo0) + Abs($nlo - $lo0)) / 2;
            $v['ela'] = (($nlo - $lo0) < 0 ? -1 : 1) * $r * (Abs($nlo - $lo0) - $f + pow((pow($f , 2) - (pow($v['nlo'] , 2) / pow($r , 2))) , 0.5)) + $fe;
        }else{
            $v['ela'] = 0.0;
        }
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0;
        while(true){
            $p = proy170(True, $lo0, $fe, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy170(True, $lo0, $fe, $fn, $r, $la + $lae, $lo);
            $rlo = proy170(True, $lo0, $fe, $fn, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if (abs($D>0)){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            If ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy136($di, $ela, $nlo, $h) {
    //Baker Dinomic
    if ($di) {
        if (Abs($ela) < M_PI_4) {
            $v['ela'] = $nlo;
            $v['nlo'] = Log(Tan(M_PI_4 + ($ela / 2)));
        }else{
            $v['ela'] =$nlo * Cos(Abs($ela)) * (2 * pow(2 , 0.5) - (1 / Sin(Abs($ela))));
            $v['nlo'] = (2 * pow(2 , 0.5) * (Abs($ela) - M_PI_4) - Log(Tan(Abs($ela) / 2))) * ($ela < 0 ? -1 : 1);
        }
    }else{
        if (Abs($nlo) < Log(1 + pow(2 , 0.5))) {
            $v['ela'] = 2 * Atan(exp($nlo)) - M_PI_2;
            $v['nlo'] = $ela;
        }else{
            $phi = M_PI_4;
            $i = 1;
            while(true){
                $phia = $phi;
                $dphi = (pow(8 , 0.5) * ($phia - M_PI_4) - Log(Tan($phia / 2)) - Abs($nlo)) / ((pow(8 , 0.5) - pow(Cos($phia / 2) , 2)) / (2 * Tan($phia / 2)));
                $phi = $phia - $dphi;
                if (Abs($phia - $phi) < 0.000000000001 || $i > 300) {
                    break;
                }
                $i++;
            }
            $v['ela'] = $phi * ($nlo < 0 ? -1 : 1);
            $v['nlo'] = $ela / (Cos($phi) * (2 * pow(2 , 0.5) - (1 / Sin($phi))));
        }
    }
    $v['h']=$h;
    return $v;
}

function epsg9835($di, $las, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h) {
//LAMBERT CYLINDRICAL EQUAL AREA - Balthasart - Behrmann - Craster rectangular - Cylindrical Equal Area - Gall (Orthographic) - Gall-Peters - Hodo-Dyer - Peters - Smyth - Tobler's world in  a square - Trystan Edwards
$k0 = elipx5($e, $las);
if ($di) {
    $q = fqEla($e, $ela);
    $v['ela'] = $fe + ($a * $k0 * ($nlo - $lo0));
    $v['nlo'] = $fn + ($a * $q / (2 * $k0));
}else{
    $qp = fqEla($e, M_PI_2);
    $bb = Asin((2 * $nlo * $k0) / ($a * $qp));
    $qc = $qp * Sin($bb);
    $laci = Asin($qc / 2);
    $indi = 1;
    while(true){
        $lac = $laci + ((pow((1 - (pow($e , 2) * pow(Sin($laci) , 2))) , 2) / (2 * Cos($laci))) * (($qc / (1 - pow($e , 2))) - (Sin($laci) / (1 - (pow($e , 2) * pow(Sin($laci) , 2)))) + ((1 / (2 * $e)) * Log((1 - ($e * Sin($laci))) / (1 + ($e * Sin($laci)))))));
        if (Abs($lac - $laci) < 0.000000000001 || $indi === 500){
            break;
        }
        $laci = $lac;
        $indi++;
    }
    $v['ela'] = $lac;
    $v['nlo'] = $lo0 + ($ela / ($a * $k0));
}
$v['h']=$h;
return $v;
}

function epsg9834($di, $las, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
//LAMBERT CYLINDRICAL EQUAL AREA Spherical- Balthasart - Behrmann - Craster rectangular - Cylindrical Equal Area - Gall (Orthographic) - Gall-Peters - Hodo-Dyer - Peters - Smyth - Tobler's world in  a square - Trystan Edwards
if ($di){
    $v['ela'] = $fe + ($r * ($nlo - $lo0) * Cos($las));
    $v['nlo'] = $fn + ($r * Sin($ela) / Cos($las));
}else{
    $v['ela'] = Asin((($nlo - $fn) / $r) * Cos($las));
    $v['nlo'] = $lo0 + (($ela - $fe) / ($r * Cos($las)));
}
$v['h']=$h;
return $v;
}

function epsg9802($b, $di, $k, $la1, $la2, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Lambert Conic Conformal (2SP)
    //B - 2: Belgium 72   B - 3:  Michigan 
    $m1 = elipx5($e, $la1);
    $M2 = elipx5($e, $la2);
    $t1 = elipx4_1($e, $la1);
    $t2 = elipx4_1($e, $la2);
    $t0 = elipx4_1($e, $la0);
    $n = (Log($m1) - Log($M2)) / (Log($t1) - Log($t2));
    $f = $m1 / ($n * pow($t1 , $n));
    if ($b===3){
        $r0 = $a * $k * $f * pow($t0 , $n);
    }else{
        $r0 = $a * $f * pow($t0 , $n);
    }
    $alfa = Radianes(29.2985 / 3600);
    if ($di) {
        $t = elipx4_1($e, $ela);
        if($b===3){
            $r = $a * $k * $f * pow($t , $n);
        }else{
            $r = $a * $f * pow($t , $n);
        }    
        $ti = $n * ($nlo - $lo0);
        if ($b===2) {
            $v['ela'] = $fe + $r * Sin($ti - $alfa);
            $v['nlo'] = $fn + $r0 - $r * Cos($ti - $alfa);
        }else{
            $v['ela'] = $fe + $r * Sin($ti);
            $v['nlo'] = $fn + $r0 - $r * Cos($ti);
        }
    }else{
        $r = pow(pow(($ela - $fe) , 2) + pow(($r0 - ($nlo - $fn)) , 2), 0.5); 
        if($b===3){
            $t = pow($r / ($a * $k * $f), (1 / $n)); 
        }else{
            $t = pow($r / ($a * $f), (1 / $n)); 
        }
        $ti = Atan(($ela - $fe) / ($r0 - ($nlo - $fn)));
        //$phi = M_PI_2 - (2 * Atan($t));
        $phi=elipx3($t);
        $i = 1;
        while(true){
            $phia = $phi;
            $phi = elipx3($t * pow(((1 - ($e * Sin($phia))) / (1 + ($e * Sin($phia)))) , ($e / 2)));
            if (Abs($phia - $phi) < 0.000000000001 || $i > 500) {
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        if ($b===2) {
            $v['nlo'] = (($ti + $alfa) / $n) + $lo0;
        }else{
            $v['nlo'] = ($ti / $n) + $lo0;
        }
    }
    $v['h']=$h;
    return $v;
}

function proy185($di, $n, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Berghaus Star
    if ($di) {
        if ($ela >= 0) {
            $pp = $r * (M_PI_2 - $ela);
            $v['ela'] = $pp * Sin($nlo - $lo0) + $fe;
            $v['nlo'] = -$pp * Cos($nlo - $lo0) + $fn;
        }else{
            $lop = 2 * M_PI / $n;
            $dd = Sin($nlo - $lo0) - 2 * Sin($lop - $lo0);
            $cc = Cos($nlo - $lo0) - 2 * Cos($lop - $lo0);
            $tt = 5 - 4 * Cos($nlo - $lop);
            $v['nlo'] = ($r * (-M_PI * $dd * Sin($nlo - $lop) + $cc * pow($tt * pow(M_PI_2 - $ela , 2) - pow(M_PI_2 , 2) * pow(Sin($nlo - $lop) , 2), 0.5 ) ) / $tt) + $fn;        
            if ($cc === 0) {
                $v['ela'] = ($r * (M_PI_2 - $ela) + $fe) * (($lop - $lo0) < 0 ? -1 : 1);
            }else{
                $v['ela'] = (-(M_PI * $r * Sin($nlo - $lop) + $v['nlo'] * $dd) / $cc) + $fe;
            }
        }
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0;
        while(true){
            $p = proy185(True, $lo0, $n, $fe, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy185(True, $lo0, $n, $fe, $fn, $r, $la + $lae, $lo);
            $rlo = proy185(True, $lo0, $n, $fe, $fn, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if(abs($D)>0){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy186($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Bertin 1953
    if ($di) {
        if (($ela + $nlo) < -1.4) {
            $u = ($nlo - $ela + 1.6) * ($nlo + $ela + 1.4) / 8;
            $nlo = $nlo + $u;
            $ela = $ela - (0.8 * $u * Sin($ela + 0.5 * M_PI));
        }
        $p = proy155(True, $lo0, $fe, $fn, $r, $ela, $nlo,$h);
        $D = (1 - Cos($nlo * $ela)) / 12;
        $v['ela'] = ($p['nlo'] < 0 ? $p['ela'] * (1 + $D) : $p['ela']);
        if ($p['nlo'] > 0) {
            $v['nlo'] = $p['nlo'] * ($D / (1.5 * $p['ela'] * $p['nlo']));
        }else{
            $v['nlo'] = $p['nlo'];
        }
    }else{
        $v['ela'] = 0.0;
        $v['nlo'] = 0.0;
    }
    $v['h']=$h;
    return $v;
}

function proy155($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
//Hammer (Hammer-Aitoff)
if ($di) {
    $v['ela'] = (($r * 2 * pow(2 , 0.5) * Cos($ela) * Sin(0.5 * ($nlo - $lo0))) / pow(1 + Cos($ela) * Cos(0.5 * ($nlo - $lo0)),0.5)) + $fe;
    $v['nlo'] = ($r * pow(2 , 0.5) * Sin($ela) / pow(1 + Cos($ela) * Cos(0.5 * ($nlo - $lo0)),0.5)) + $fn;
}else{
    $x = ($ela - $fe) / $r;
    $y = ($nlo - $fn) / $r;
    $z = pow(1 - pow($x / 4,2) - pow($y / 2,2),0.5);
    $v['ela'] = Asin($z * $y);
    $v['nlo'] = $lo0 + 2 * Atan(($z * $x) / (2 * (2 * pow($z , 2) - 1)));
}
$v['h']=$h;
return $v;
}

function proy111($di, $r, $ela, $nlo, $h){
    //Bipolar Oblique Conic Conformal
    //Constantes de la proyeccion
    $lob = -0.348949767262507;
    $n = 0.630558448812747;
    $f0 = 1.83375966397205 * $r;
    $k0 = 2 / (1 + ($n * $f0 * pow(Tan(Radianes(26)) , $n)) / ($r * Sin(Radianes(52))));
    $f = 1.89724742567461 * $r;
    $AzAB = 0.816500436746864;
    $AzBA = 1.82261843856186;
    $t = 1.27246578267089;
    $pc = 1.20709121521569 * $r;
    $zzc = 0.908249725391265;
    $phic = 0.301498142259935;
    $loc = -1.27421960731633;
    $Azc = 0.799709278993271;
    //Calculos
    if ($di) {
        $az = Atan(Sin($lob - $nlo) / (Cos(Radianes(45)) * Tan($ela) - Sin(Radianes(45)) * Cos($lob - $nlo)));
        if ($az < $AzBA) {
            $zz = Acos(Sin(Radianes(45)) * Sin($ela) + Cos(Radianes(45)) * Cos($ela) * Cos($lob - $nlo));
            $ta = Abs($n * ($AzBA - $az));
        }else{
            $zz = Acos((Sin(Radianes(-20)) * Sin($ela)) + (Cos(Radianes(-20)) * Cos($ela) * Cos($nlo + Radianes(110))));
            $az = Atan(Sin($ela + Radianes(110)) / ((Cos(Radianes(-20)) * Tan($ela)) - (Sin(Radianes(-20)) * Cos($nlo + Radianes(110)))));
            $ta = Abs($n * ($AzAB - $az));
        }
        $p = $f * pow(Tan($zz / 2) , $n);
        $k = ($p * $n) / ($r * Sin($zz));
        $al = Acos((pow(Tan($zz / 2) , $n) + pow(Tan((Radianes(104) - $zz) / 2) , $n)) / $t);
        if ($ta < $al) {
            $pp = $p / Cos($al - $ta);
        }else{
            $pp = $p;
        }
        $x = $pp * Sin($ta);
        $y = $pp * Cos($ta) - $pc;
        $v['ela'] = -$x * Cos($Azc) - $y * Sin($Azc);
        $v['nlo'] = -$y * Cos($Azc) + $x * Sin($Azc);
    }else{
        $x = -$ela * Cos($Azc) + $nlo * Sin($Azc);
        $y = -$ela * Sin($Azc) - $nlo * Cos($Azc);
        if ($x >= 0) {
            $pp = pow(pow($x , 2) + pow($pc + $y,2),0.5);
            $az = Atan($x / ($pc + $y));
        }else{
            $pp = pow(pow($x , 2) + pow($pc - $y,2),0.5);
            $az = Atan($x / ($pc - $y));
        }
        $zz = 2 * Atan(pow($pp / $f , 1 / $n));
        $al = Acos((pow(Tan($zz / 2) , $n) + pow(Tan((Radianes(104) - $zz) / 2) , $n)) / $t);
        if (Abs($az) < $al) {
            $p = $pp * Cos($al - $az);
            $i = 1;
            while(true){
                $zza = $zz;
                $ala = $al;
                $pa = $p;
                $p = $pa * Cos($al - $az);
                $al = Acos((pow(Tan($zza / 2) , $n) + pow(Tan((Radianes(104) - $zza) / 2) , $n)) / $t);
                $zz = 2 * Atan(pow($pa / $f , 1 / $n));
                if (Abs($pa - $p) < 0.000000000001 || $i > 300) {
                    break;
                }
                $i++;
            }
        }else{
            $p = $pp;
        }
        if ($x >= 0) {
            $az = $AzBA - $az / $n;
            $v['ela'] = Asin(Sin(Radianes(45)) * Cos($zz) + Cos(Radianes(45)) * Sin($zz) * Cos($az));
            $v['nlo'] = $lob - Atan(Sin($az) / ((Cos(Radianes(45)) / Tan($zz)) - (Sin(Radianes(45)) * Cos($az))));
        }else{
            $az = $AzAB - $az / $n;
            $v['ela'] = Asin((Sin(Radianes(-20)) * Cos($zz)) + (Cos(Radianes(-20)) * Sin($zz) * Cos($az)));
            $v['nlo'] = Atan((Sin($az) / (Cos(Radianes(-20)) / Tan($zz))) - (Sin(Radianes(-20)) * Cos($az))) - Radianes(110);
        }
    }
    $v['h']=$h;
    return $v;
}

function proy055($di, $k, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Boggs Eumorphic
    if ($di) {
        $ti = $ela;
        $i = 1;
        while (true) {
            $Ati = $ti;
            $fti = (2 * $ti) + Sin(2 * $ti) - (M_PI * Sin($ela));
            $Dti = 2 + (2 * Cos(2 * $ti));
            $ti = $Ati - ($fti / $Dti);
            if ((Abs($Ati - $ti) < 0.000000000001) || ($i > 500)) {
                break;
            }
            $i++;
        }
        $v['ela'] = 2 * $r * $k * (($nlo - $lo0) / ((1 / Cos($ela)) + 1.11072073453959 * (1 / Cos($ti))));
        $v['nlo'] = $r * (($ela + 1.4142135623731 * Sin($ti)) / (2 * $k));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy055(True, $k, $lo0, $fe, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy055(True, $k, $lo0, $fe, $fn, $r, $la + $lae, $lo);
            $rlo = proy055(True, $k, $lo0, $fe, $fn, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy103($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Bomford modified Gall
    if ($di) {
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (0.74482 - (0.34588 * pow(Sin((M_PI_4 * Tan($ela / 2))) , 2))));
        $v['nlo'] = $fn + ($r * Tan($ela / 2));
    }else{
        $v['ela'] = Atan(($nlo - $fn) / $r) * 2;
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (0.74482 - 0.34588 * pow(Sin(M_PI_4 * Tan($v['ela'] / 2)),2))));
    }
    $v['h']=$h;
    return $v;
}

function epsg9827($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h) {
    //Bonne
    $m0 = elipx5($e, $la0);
    $mm0 = farcmerEqLat($a, $e, $la0);
    if ($di) {
        $m = elipx5($e, $ela);
        $MM = farcmerEqLat($a, $e, $ela);
        $p = (($a * $m0) / Sin($la0)) + $mm0 - $MM;
        $t = ($a * $m * ($nlo - $lo0)) / $p;
        $v['ela'] = $fe + $p * Sin($t);
        $v['nlo'] = $fn + ((($a * $m0) / Sin($la0)) - ($p * Cos($t)));
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow((pow($x , 2) + pow((($a * $m0 / Sin($la0)) - $y) , 2)) , 0.5) * ($la0 < 0 ? -1 : 1);
        $MM = ($a * $m0 / Sin($la0)) + $mm0 - $p;
        $u = flatrecAEM($a, $e, $MM);
        $e1 = fexentPrima($e);
        $v['ela'] = flatLatRec26($e1, $u);
        $m = elipx5($e, $v['ela']);
        if ($la0 > 0) {
            $v['nlo'] = $lo0 + $p * (Atan($x / ((($a * $m0) / Sin($la0)) - $y)) / ($a * $m));
        }else if ($la0 < 0) {
            $v['nlo'] = $lo0 + $p * (Atan(-$x / -((($a * $m0) / Sin($la0)) - $y)) / ($a * $m));
        }
    }
    $v['h']=$h;
    return $v;
}

function epsg9828($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Bonne South Orientated
    if ($di) {
        $v = epsg9827(True, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h);
        $v['ela'] = -$v['ela'];
        $v['nlo'] = -$v['nlo'];
    }else{
        $v = epsg9827(False, $la0, $lo0, $fe, $fn, $a, $e, -$ela, -$nlo);
    }
    $v['h']=$h;
    return $v;
}

function proy033($di, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //LOXIMUTHAL -  BORDONE OVAL Con la1=0
    if ($di){
        if ($ela === $la1) {
            $v['ela'] = $fe + ($r * ($nlo - $lo0) * Cos($la1));
        }else{
            $v['ela'] = $fe + (($r * ($nlo - $lo0) * ($ela - $la1)) / ((Log(Tan(M_PI_4 + ($ela / 2)))) - (Log(Tan(M_PI_4 + ($la1 / 2))))));
        }
        $v['nlo'] = $fn + ($r * ($ela - $la1));
    }else{
        $lat = (($nlo - $fn) / $r) + $la1;
        $t = Log(Tan(M_PI_4 + ($lat / 2))) - Log(Tan(M_PI_4 + ($la1 / 2)));
        if ($lat === $la1) {
            $lon = $lo0 + (($ela - $fe) / ($r * Cos($la1)));
        }else{
            $lon = $lo0 + ((($ela - $fe) * $t) / ($r * ($lat - $la1)));
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy114($di, $la1, $fe, $fn, $ela, $nlo, $h){
    //Bottomley
    if ($di) {
        $ro = M_PI_2 - $ela;
        if ($ro === 0) {
            $eta = 0.0;
        }else{
            $eta = ($nlo * Sin($la1) * Sin($ro)) / $ro;
        }
        $v['ela'] = $fe + (($ro * Sin($eta)) / Sin($la1));
        $v['nlo'] = $fn + (M_PI_2 - ($ro * Cos($eta)));
    }else{
        $x = ($ela - $fe) * Sin($la1);
        $y = M_PI_2 - ($nlo - $fn);
        $ro = pow(pow($x , 2) + pow($y , 2),0.5);
        $eta = Atan($x / $y);
        $v['ela'] = M_PI_2 - $ro;
        if ($ro === 0) {
            $v['nlo'] = $eta / Sin($la1);
        }else{
            $v['nlo'] = ($ro / Sin($ro)) * ($eta / Sin($la1));
        }
    }
    $v['h']=$h;    
    return $v;
}

function proy013($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Cylindrical Stereographic  Spherical
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * Cos($la0));
        $v['nlo'] = $fn + ($r * (1 + Cos($la0)) * Tan($ela / 2));
    }else{
        $v['ela'] = 2 * Atan(($nlo - $fn) / ($r * (1 + Cos($la0))));
        $v['nlo'] = ((($ela - $fe) / Cos($la0)) + ($r * $lo0)) / $r;
    }
    $V['z']=0.0;        
    return $v;
}

function proy128($di, $r, $ela, $nlo, $h) {
    //Canters Low-error pseudocylindrical General Optimization
    if ($di) {
        $C0 = 0.792;
        $c2 = -0.0978;
        $C4 = 0.0059;
        $C1p = 1.0304;
        $C3p = 0.0127;
        $C5p = -0.025;
        $v['ela'] = $r * $nlo * ($C0 + $c2 * pow($ela , 2) + $C4 * pow($ela , 4));
        $v['nlo'] = $r * ($C1p * $ela + $C3p * pow($ela , 3) + $C5p * pow($ela , 5));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy128(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy128(True, $r, $la + $lae, $lo);
            $rlo = proy128(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy121($di, $r, $ela, $nlo, $h){
    //Canters Minimum-error Polyconic (Non-constrained Optimization)
    if ($di) {
        $c2 = 1.0542;
        $c3 = -0.0173;
        $C4 = 0.0088;
        $C5 = -0.4146;
        $c6 = 0.0036;
        $c7 = -0.0449;
        $c8 = 0.001;
        $C9 = -0.0432;
        $c10 = 0.0055;
        $c11 = 0.0001;
        $C12 = 0.0144;
        $c13 = -0.0007;
        $C14 = -0.0499;
        $c15 = 0.0053;
        $c16 = 0.0007;
        $c17 = -0.0006;
        $C18 = -0.0042;
        $c19 = -0.002;
        $C20 = 0.0388;
        $c21 = 0.0017;
        $c2p = -0.0009;
        $C3p = 0.9744;
        $c4p = 0.2607;
        $C5p = -0.004;
        $C6p = 0.0712;
        $c7p = 0.0005;
        $C8p = -0.0708;
        $c9p = -0.0002;
        $C10p = -0.0694;
        $c11p = -0.0081;
        $c12p = 0.0001;
        $C13p = -0.0146;
        $c14p = 0.0004;
        $C15p = -0.0207;
        $c16p = -0.0001;
        $C17p = 0.0047;
        $c18p = 0.0003;
        $C19p = -0.0298;
        $c20p = 0.0014;
        $C21p = 0.0491;
        $f1 = $c2 * $nlo + $c3 * $ela + $C4 * pow($nlo , 2) + $C5 * $nlo * $ela + $c6 * pow($ela , 2) + $c7 * pow($nlo , 3) + $c8 * pow($nlo , 2) * $ela + $C9 * $nlo * pow($ela , 2) + $c10 * pow($ela , 3) + $c11 * pow($nlo , 4) + $C12 * pow($nlo , 3) * $ela + $c13 * pow($nlo , 2) * pow($ela , 2) + $C14 * $nlo * pow($ela , 3) + $c15 * pow($ela , 4) + $c16 * pow($nlo , 5) + $c17 * pow($nlo , 4) * $ela + $C18 * pow($nlo , 3) * pow($ela , 2) + $c19 * pow($nlo , 2) * pow($ela , 3) + $C20 * $nlo * pow($ela , 4) + $c21 * pow($ela , 5);
        $f2 = $c2p * $nlo + $C3p * $ela + $c4p * pow($nlo , 2) + $C5p * $nlo * $ela + $C6p * pow($ela , 2) + $c7p * pow($nlo , 3) + $C8p * pow($nlo , 2) * $ela + $c9p * $nlo * pow($ela , 2) + $C10p * pow($ela , 3) + $c11p * pow($nlo , 4) + $c12p * pow($nlo , 3) * $ela + $C13p * pow($nlo , 2) * pow($ela , 2) + $c14p * $nlo * pow($ela , 3) + $C15p * pow($ela , 4) + $c16p * pow($nlo , 5) + $C17p * pow($nlo , 4) * $ela + $c18p * pow($nlo , 3) * pow($ela , 2) + $C19p * pow($nlo , 2) * pow($ela , 3) + $c20p * $nlo * pow($ela , 4) + $C21p * pow($ela , 5);
        $v['ela'] = $r * $f1;
        $v['nlo'] = $r * $f2;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy121(True, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy121(True, $r, $la + $lae, $lo);
            $rlo = proy121(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy122($di, $r, $ela, $nlo, $h){
//Canters Minimum-error Polyconic (Straight equator & symmetry about the central meridian)
If ($di) {
    $c2 = 0.8735;
    $C5 = -0.0793;
    $C9 = -0.163;
    $C12 = -0.0111;
    $C14 = 0.0958;
    $C18 = -0.003;
    $C20 = 0.0034;
    $C3p = 1.0065;
    $C6p = 0.0236;
    $C8p = 0.0483;
    $C10p = -0.0583;
    $C13p = -0.0009;
    $C15p = 0.0159;
    $C17p = 0.0004;
    $C19p = -0.0104;
    $C21p = -0.0074;
    $f1 = $c2 * $nlo + $C5 * $nlo * $ela + $C9 * $nlo * pow($ela , 2) + $C12 * pow($nlo , 3) * $ela + $C14 * $nlo * pow($ela , 3) + $C18 * pow($nlo , 3) * pow($ela , 2) + $C20 * $nlo * pow($ela , 4);
    $f2 = $C3p * $ela + $C6p * pow($ela , 2) + $C8p * pow($nlo , 2) * $ela + $C10p * pow($ela , 3) + $C13p * pow($nlo , 2) * pow($ela , 2) + $C15p * pow($ela , 4) + $C17p * pow($nlo , 4) * $ela + $C19p * pow($nlo , 2) * pow($ela , 3) + $C21p * pow($ela , 5);
    $v['ela'] = $r * $f1;
    $v['nlo'] = $r * $f2;
}else{
    $y = $ela;
    $x = $nlo;
    $la = 0.0;
    $lo = 0.0;
    $err2 = 0.0;
    $dla = 0.0;
    $dlo = 0.0;
    $i = 0.0;
    while(true){
        $p = proy122(True, $r, $la, $lo);
        $tx = $p['nlo'] - $x;
        $ty = $p['ela'] - $y;
        $h = pow($tx , 2) + pow($ty , 2);
        if ($h > $err2) {
            $dla = $dla / 2;
            $dlo = $dlo / 2;
            $la = $la - $dla;
            $lo = $lo - $dlo;
        }
        $err2 = $h;
        $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
        $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
        $rla = proy122(True, $r, $la + $lae, $lo);
        $rlo = proy122(True, $r, $la, $lo + $loe);
        $dyla = ($rla['ela'] - $p['ela']) / $lae;
        $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
        $dylo = ($rlo['ela'] - $p['ela']) / $loe;
        $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
        $D = $dylo * $dxla - $dyla * $dxlo;
        if ($D){
            $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
        }else{
            $t=1.0;
        }
        $dla = ($ty * $dxlo - $tx * $dylo) * $t;
        $dlo = ($tx * $dyla - $ty * $dxla) * $t;
        $la = $la + $dla;
        $lo = $lo + $dlo;
        if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
            break;
        }
        $i++;
    }
    $v['ela'] = $la;
    $v['nlo'] = $lo;
}
$v['h']=$h;
return $v;
}

function proy124($di, $r, $ela, $nlo, $h){
    //Canters Minimum-error Polyconic (Twofold symmetry & Equally spaced parallels)
    if ($di) {
        $c2 = 0.8478;
        $C9 = -0.1702;
        $C18 = -0.0062;
        $C20 = 0.0036;
        $C3p = 0.9964;
        $C8p = 0.0313;
        $C17p = 0.0009;
        $C19p = -0.01;
        $f1 = $c2 * $nlo + $C9 * $nlo * pow($ela , 2) + $C18 * pow($nlo , 3) * pow($ela , 2) + $C20 * $nlo * pow($ela , 4);
        $f2 = $C3p * $ela + $C8p * pow($nlo , 2) * $ela + $C17p * pow($nlo , 4) * $ela + $C19p * pow($nlo , 2) * pow($ela , 3);
        $v['ela'] = $r * $f1;
        $v['nlo'] = $r * $f2;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy124(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy124(True, $r, $la + $lae, $lo);
            $rlo = proy124(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy123($di, $r, $ela, $nlo, $h) {
    //Canters Minimum-error Polyconic (Twofold symmetry)
    if ($di) {
        $c2 = 0.8202;
        $C9 = -0.1295;
        $C18 = -0.0091;
        $C20 = 0.0358;
        $C3p = 1.0101;
        $C8p = -0.0398;
        $C10p = -0.0165;
        $C17p = -0.0001;
        $C19p = -0.0118;
        $C21p = -0.0071;
        $f1 = $c2 * $nlo + $C9 * $nlo * pow($ela , 2) + $C18 * pow($nlo , 3) * pow($ela , 2) + $C20 * $nlo * pow($ela , 4);
        $f2 = $C3p * $ela + $C8p * pow($nlo , 2) * $ela + $C10p * pow($ela , 3) + $C17p * pow($nlo , 4) * $ela + $C19p * pow($nlo , 2) * pow($ela , 3) + $C21p * pow($ela , 5);
        $v['ela'] = $r * $f1;
        $v['nlo'] = $r * $f2;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy123(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy123(True, $r, $la + $lae, $lo);
            $rlo = proy123(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy125($di, $r, $ela, $nlo, $h) {
    //Canters Minimum-error Polyconic (Twofold symmetry, Equally spaced parallels & Correct ratio of axes)
    if ($di) {
        $c2 = 0.9964;
        $C9 = -0.1702;
        $C18 = -0.0062;
        $C20 = 0.0036;
        $C3p = 0.9964;
        $C8p = 0.0313;
        $C17p = 0.0009;
        $C19p = -0.01;
        $f1 = $c2 * $nlo + $C9 * $nlo * pow($ela , 2) + $C18 * pow($nlo , 3) * pow($ela , 2) + $C20 * $nlo * pow($ela , 4);
        $f2 = $C3p * $ela + $C8p * pow($nlo , 2) * $ela + $C17p * pow($nlo , 4) * $ela + $C19p * pow($nlo , 2) * pow($ela , 3);
        $v['ela'] = $r * $f1;
        $v['nlo'] = $r * $f2;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy125(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy125(True, $r, $la + $lae, $lo);
            $rlo = proy125(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy126($di, $r, $ela, $nlo, $h){
    //Canters Minimum-error Pseudocylindrical (Equally spaced parallels, & Pole Line)
    if ($di) {
        $c2 = 0.804;
        $C9 = -0.0954;
        $C20 = -0.0099;
        $C3p = 1.0156;
        $f1 = $c2 + $C9 * pow($ela , 2) + $C20 * pow($ela , 4);
        $v['ela'] = $r * $nlo * $f1;
        $v['nlo'] = $r * $C3p * $ela;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy126(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy126(True, $r, $la + $lae, $lo);
            $rlo = proy126(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy127($di, $r, $ela, $nlo, $h){
    //Canters Minimum-error Pseudocylindrical (Equally spaced parallels, & Correct ratio of axes)
    if ($di) {
        $c2 = 0.9445;
        $C9 = 0.1316;
        $C18 = -0.0145;
        $C20 = 0.0176;
        $C3p = 0.9445;
        $C8p = 0.0485;
        $C17p = 0.0063;
        $C19p = -0.0085;
        $f1 = $c2 * $nlo + $C9 * $nlo * pow($ela , 2) + $C18 * pow($nlo , 3) * pow($ela , 2) + $C20 * $nlo * pow($ela , 4);
        $f2 = $C3p * $ela + ($C8p * pow($nlo , 2) * $ela + $C17p * pow($nlo , 4) * $ela + $C19p * pow($nlo , 2) * pow($ela , 3)) * Cos($ela);
        $v['ela'] = $r * $f1 * Cos($ela);
        $v['nlo'] = $r * $f2;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy127(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy127(True, $r, $la + $lae, $lo);
            $rlo = proy127(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy129($di, $r, $ela, $nlo, $h){
    //Canters Low-error pseudocylindrical Pole length half the length of equator
    if ($di) {
        $C0 = 0.7879;
        $c2 = -0.0238;
        $C4 = -0.0551;
        $C1p = 1.037;
        $C3p = -0.0059;
        $C5p = -0.0147;
        $v['ela'] = $r * $nlo * ($C0 + $c2 * pow($ela , 2) + $C4 * pow($ela , 4));
        $v['nlo'] = $r * ($C1p * $ela + $C3p * pow($ela , 3) + $C5p * pow($ela , 5));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy129(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy129(True, $r, $la + $lae, $lo);
            $rlo = proy129(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy130($di, $r, $ela, $nlo, $h){
    //Canters Low-error pseudocylindrical Pole 1/2 the length of equator & correct axis ratio
    If ($di) {
        $C0 = 0.8378;
        $c2 = -0.1053;
        $C4 = -0.0011;
        $C1p = 1.015;
        $C3p = 0.0207;
        $C5p = -0.0375;
        $v['ela'] = $r * $nlo * ($C0 + $c2 * pow($ela , 2) + $C4 * pow($ela , 4));
        $v['nlo'] = $r * ($C1p * $ela + $C3p * pow($ela , 3) + $C5p * pow($ela , 5));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy130(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy130(True, $r, $la + $lae, $lo);
            $rlo = proy130(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy131($di, $r, $ela, $nlo, $h) {
    //Canters Low-error pseudocylindrical Pointed Pole  & correct axis ratio
    if ($di) {
        $C0 = 0.8333;
        $c2 = 0.3385;
        $C4 = 0.042;
        $C1p = 1.0114;
        $C3p = 0.0243;
        $C5p = -0.0391;
        $v['ela'] = $r * $nlo * ($C0 + $c2 * pow($ela , 2) + $C4 * pow($ela , 4)) * Cos($ela);
        $v['nlo'] = $r * ($C1p * $ela + $C3p * pow($ela , 3) + $C5p * pow($ela , 5));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy131(True, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy131(True, $r, $la + $lae, $lo);
            $rlo = proy131(True, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function epsg9806($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h) {
    //CASSINI-SOLDNER
    $m0 = farcmerEqLat($a, $e, $la0);
    if ($di){
        $n = fradiocurvaturaverticalAEL($a, $e, $ela);
        $t = pow(Tan($ela) , 2);
        $aa = ($nlo - $lo0) * Cos($ela);
        $c = (pow($e , 2) * pow(Cos($ela) , 2)) / (1 - pow($e , 2));
        $m = farcmerEqLat($a, $e, $ela);
        $v['ela'] = $fe + ($n*($aa-($t*pow($aa,3)/6)-(((8-$t+(8*$c))*($t*pow($aa,5)))/120)));
        $x=$m-$m0+($n*Tan($ela)*((pow($aa,2)/2)+(((5-$t+(6*$c))*pow($aa,4))/24)));
        $v['nlo'] = $fn + $x;
    }else{
        $e1 = fexentPrima($e);
        $m1 = $m0 + ($nlo - $fn);
        $u1 = flatrecAEM($a, $e, $m1);
        $lap = flatLatRec($e1, $u1);
        if (Abs($lap) === M_PI_2) {
            $lat = ($nlo < 0 ? -(90 * M_PI / 180) : 90 * M_PI / 180);
        }else{
            $n = fradiocurvaturaverticalAEL($a, $e, $lap);
            $t = pow(Tan($lap) , 2);
            $r = fradiocurvaturameridianoAEL($a, $e, $lap);
            $D = ($ela - $fe) / $n;
            $lat = $lap - (($n * Tan($lap) / $r) * ((pow($D , 2) / 2) - ((1 - (3 * $t)) * (pow($D , 4) / 24))));
            $lon = $lo0 + ((($D - ($t * pow($D , 3) / 3)) + ((1 + (3 * $t)) * $t * pow($D , 5) / 15)) / Cos($lap));
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy014($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //CASSINI SPHERICAL
    if ($di){
        $b = Cos($ela) * Sin($nlo - $lo0);
        $v['ela'] = $r * Asin($b);
        $v['nlo'] = $r * (Atan(Tan($ela) / Cos($nlo - $lo0)) - $la0);
    }else{
        $D = ($nlo / $r) + $la0;
        $v['ela'] = Asin(Sin($D) * Cos($ela / $r));
        $v['nlo'] = $lo0 + Atan(Tan($ela / $r) / Cos($D));
    }
    $v['h']=$h;
    return $v;
}

function proy005($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PERSPECTIVA CILINDRICA
    if ($di) {
        $v['ela'] = ($r * ($nlo - $lo0)) + $fe;
        if ($ela === M_PI_2 || $ela === -M_PI_2) {
            $v['nlo'] = 0.0;
        }else{
            $v['nlo'] = ($r * Tan($ela)) + $fn;
        }
    }else{
        $v['ela'] = Atan(($nlo - $fn) / $r);
        $v['nlo'] = ($ela - $fe) / $r + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy147($di, $la0, $lo0, $k0, $f, $fe, $fn, $r, $ela, $nlo, $h) {
    //Stereographic Spherical  -  f - factor: 1 stereographic, 1.35 Clarke 1, 1.65 Clarke 2, 1.367 James, 1.70711 La Hire, 1.6858 Lowry
    //la0 <> 0 y <> +- 90 : Oblique  -  la0 = 0 : Equatorial  -  la0 = +- 90 : Polar
    if ($di) {
        $k = (2 * $k0) / (1 + Sin($la0) * Sin($ela) + Cos($la0) * Cos($ela) * Cos($nlo - $lo0));
        $v['ela'] = $fe + $r * $f * $k * Cos($ela) * Sin($nlo - $lo0);
        $v['nlo'] = $fn + $r * $f * $k * (Cos($la0) * Sin($ela) - Sin($la0) * Cos($ela) * Cos($nlo - $lo0));
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $c = 2 * Atan($p / (2 * $r * $f * $k0));
        if ($p === 0) {
            $v['ela'] = $la0;
            $v['nlo'] = $lo0;
        }else{
            $v['ela'] = Asin(Cos($c) * Sin($la0) + ($y * Sin($c) * Cos($la0) / $p));
            $v['nlo'] = $lo0 + Atan(($x * Sin($c)) / ($p * Cos($la0) * Cos($c) - $y * Sin($la0) * Sin($c)));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy056($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //COLLIGNON
    if ($di) {
        $v['ela'] = $fe + ($r * (2 / pow(M_PI , 0.5)) * ($nlo - $lo0) * pow((1 - Sin($ela)) , 0.5));
        $t1 = pow(M_PI , 0.5);
        $t2 = 1 - pow(1 - Sin($ela) , 0.5);
        $v['nlo'] = $fn + ($r * $t1 * $t2);
    }else{
        $v['ela'] = Asin(1 - pow((1 - (($nlo - $fn) / ($r * pow(M_PI , 0.5)))) , 2));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (2 / pow(M_PI , 0.5)) * pow((1 - Sin($v['ela'])) , 0.5)));
    }
    $v['h']=$h;
    return $v;
}

function epsg1052($di, $h0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Colombian Urban
    $p0 = fradiocurvaturameridianoAEL($a, $e, $la0);
    $vv0 = fradiocurvaturaverticalAEL($a, $e, $la0);
    $bb = Tan($la0) / (2 * $p0 * $vv0);
    if ($di) {
        $p = fradiocurvaturameridianoAEL($a, $e, $ela);
        $pm = fradiocurvaturameridianoAEL($a, $e, ($ela + $la0) / 2);
        $vv = fradiocurvaturaverticalAEL($a, $e, $ela);
        $aa = 1 + ($h0 / $vv0);
        $gg = 1 + ($h0 / $pm);
        $v['ela'] = $fe + $aa * $vv * Cos($ela) * ($nlo - $lo0);
        $v['nlo'] = $fn + $gg * $p0 * (($ela - $la0) + ($bb * pow($nlo - $lo0,  2) * pow($vv , 2) * pow(Cos($ela) , 2)));
    }else{
        $cc = 1 + ($h0 / $a);
        $dd = $p0 * (1 + ($h0 / ($a * (1 - pow($e , 2)))));
        $v['ela'] = $la0 + (($nlo - $fn) / $dd) - ($bb * pow((($ela - $fe) / $cc) , 2));
        $vv = fradiocurvaturaverticalAEL($a, $e, $v['ela']);
        $v['nlo'] = $lo0 + (($ela - $fe) / ($cc * $vv * Cos($v['ela'])));
    }
    $v['h']=$h;
    return $v;
}

function proy141($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Compact Miller
    $K1 = 0.9902;
    $K2 = 0.1604;
    $K3 = -0.03054;
    $c1 = $K1;
    $c2 = 3 * $K2;
    $c3 = 5 * $K3;
    $nm = 0.600020766986265 * M_PI;
    if ($di){
        $v['ela'] = $fe + $r * ($nlo - $lo0);
        $v['nlo'] = $fn + $r * $ela * ($K1 + pow($ela , 2) * ($K2 + $K3 * pow($ela , 2)));
    }else{
        $e = ($ela - $fe) / $r;
        $n = ($nlo - $fn) / $r;
        if ($n > $nm) {
            $n = $nm;
        }else{
            if ($n < -$nm) {
                $n = -$nm;
            }
        }
        $phi = $n;
        $i = 1;
        while(true){
            $phia = $phi;
            $f = ($phia * ($K1 + pow($phia , 2) * ($K2 + $K3 * pow($phia , 2)))) - $n;
            $fp = $c1 + pow($phia , 2) * ($c2 + $c3 * pow($phia , 2));
            $phi = $phia - ($f / $fp);
            if (Abs($phia - $phi) < 0.000000000001 || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = $e + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy183($lo0, $ti, $fe, $fn, $r, $ela, $nlo, $h){
    //Conformal World in an Ellipse
    $ks = Sin($ti);
    $kc = Cos($ti);
    $u1 = 2 * (1 - $kc) * Cos($ela);
    $v1 = (1 + $kc) * (1 + Cos($ela) * Cos($nlo - $lo0));
    $a = pow($ks , 2) * (1 - Cos($ela) * Cos($nlo - $lo0));
    $b = $u1 - $v1;
    $c = $u1 + $v1;
    $r1 = $a - pow(pow($a , 2) - 4 * $kc * $b * $c , 0.5);
    $lop = -Asin($r1 / (2 * $c * $kc));
    $kp = Bulirsch(M_PI_2, $lop, pow($kc , 2));
    $lap = Asin(pow(1 - pow($r1 / (2 * $b),2),0.5) / $ks);
    $u2 = Bulirsch($lap, $lap, pow($ks , 2));
    $v2 = Bulirsch($lop, $lop, pow($kc , 2));
    $v2 = $kp - $v2;
    $u3 = exp(M_PI * $u2 / (4 * $kp));
    $v3 = M_PI * $v2 / (4 + $kp);
    $v['ela'] = ($r * ($u3 + (1 / $u3)) * (Sin($v3)) / 2) * ($nlo < 0 ? -1 : 1);
    $v['nlo'] = ($r * ($u3 - (1 / $u3)) * (Cos($v3)) / 2) * ($ela < 0 ? -1 : 1);
    return $v;
}

function epsg9801($w, $di, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h) {
    //Lambert Conic Conformal  -  W - -1: epsg9826 - West Oriented, 1: epsg9801
    $n = Sin($la0);
    $m0 = elipx5($e, $la0);
    $t0 = elipx4_1($e, $la0);
    $f = $m0 / ($n * pow($t0 , $n));
    $r0 = $a * $f * pow($t0 , $n) * $k0;
    if ($di) {
        $t = elipx4_1($e, $ela);
        $r = $a * $f * pow($t , $n) * $k0;
        $ti = $n * ($nlo - $lo0);
        $v['ela'] = ($fe + $r * Sin($ti)) * $w;
        $v['nlo'] = $fn + $r0 - $r * Cos($ti);
    }else{
        $ela = $ela * $w;
        $r = pow(pow(($ela - $fe) , 2) + pow(($r0 - ($nlo - $fn)) , 2) , 0.5);
        $t = pow($r / ($a * $k0 * $f),(1 / $n));
        $ti = Atan(($ela - $fe) / ($r0 - ($nlo - $fn)));
        $phi = elipx3($t);
        $i = 1;
        while(true){
            $phia = $phi;
            $phi = elipx3($t * pow(((1 - ($e * Sin($phia))) / (1 + ($e * Sin($phia)))) , ($e / 2)));
            if (Abs($phia - $phi) < 0.000000000001 || $i > 500){
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = ($ti / $n) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy085($di, $ela, $nlo, $h) {
    $cx=1.0;
    $cy=4.0/M_PI;
    $cp=M_PI;
    if ($di) {
        $ti = $ela;
        $i = 1;
        while(true){
            $Ati = $ti;
            $fti = 2 * $ti + Sin(2 * $ti) - $cp * Sin($ela);
            $Dti = 2 + (2 * Cos(2 * $ti));
            if (abs($Dti)>0){
                $ti = $Ati - ($fti / $Dti);
            }else{
                $ti=1.0;
            }
            if ((Abs($Ati - $ti) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = $cx * $nlo * Cos($ti);
        $v['nlo'] = $cy * Sin($ti);
    }else{
        $ti = Asin($nlo / $cy);
        $v['ela'] = Asin((2 * $ti + Sin(2 * $ti)) / $cp);
        $v['nlo'] = $ela / (Cos($ti) * $cx);
    }
    $v['h']=$h;
    return $v;
}

function proy167($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Craig - Mecca
    if ($di) {
        if ($nlo === 0){
            $v['ela'] = $r * (Sin($ela) * Cos($nlo - $lo0) - Tan($la0) * Cos($ela)) + $fe;
        }else{
            $v['ela'] = $r * ((($nlo - $lo0) / Sin($nlo - $lo0)) * (Sin($ela) * Cos($nlo - $lo0) - Tan($la0) * Cos($ela))) + $fe;
        }
        $v['nlo'] = $r * ($nlo - $lo0) + $fn;
    }else{
        $x = ($nlo - $fn) / $r;
        $y = ($ela - $fe) / $r;
        if (Tan($la0) != 0) {
            if ($x != 0) {
                $y = $y * Sin($x) / $x;
            }
            $v['ela'] = 2 * Atan((pow(pow(Cos($x) , 2) + pow(Tan($la0) , 2) - pow($y , 2),0.5) - Cos($x)) / (Tan($la0) - $y));
        }else{
            if ($x != 0) {
                $v['ela'] = Asin($y * Tan($x) / $x);
            }else{
                $v['ela'] = $y;
            }
        }
        $v['nlo'] = $lo0 + $x;
    }
    $v['h']=$h;
    return $v;
}

function proy045($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P4 - Craster Parabolic
    if ($di) {
        $v['ela'] = $fe + (($nlo - $lo0) * $r * pow(3 / M_PI,0.5) * ((2 * Cos(2 * $ela / 3)) - 1));
        $v['nlo'] = $fn + ($r * pow(3 * M_PI,0.5) * Sin($ela / 3));
    }else{
        $v['ela'] = 3 * Asin(($nlo - $fn) / ($r * pow(3 * M_PI,0.5)));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (pow(3 / M_PI,0.5) * ((2 * Cos(2 * $v['ela'] / 3)) - 1))));
    }
    $v['h']=$h;
    return $v;
}

function proy143($di, $la1, $la2, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
//Equidistant Conic Spherical
if ($la1 === $la2) {
    $n = Sin($la1);
}else{
    $n = (Cos($la1) - Cos($la2)) / ($la2 - $la1);
}
$c = (Cos($la1) / $n) + $la1;
$p0 = $r * ($c - $la0);
if ($di){
    $p = $r * ($c - $ela);
    $ti = $n * ($nlo - $lo0);
    $v['ela'] = $fe + $p * Sin($ti);
    $v['nlo'] = $fn + $p0 - $p * Cos($ti);
}else{
    $x = $ela - $fe;
    $y = $p0 - $nlo + $fn;
    $p = pow(pow($x , 2) + pow($y , 2),0.5) * ($n < 0 ? -1 : 1);
    $ti = Atan($x / $y);
    $v['ela'] = $c - ($p / $r);
    $v['nlo'] = $lo0 + ($ti / $n);
}
$v['h']=$h;
return $v;
}

function proy137($di, $k, $xr, $r, $ela, $nlo, $h){
    //Deakin Minimum-Error
    $n = (($k * M_PI) / 2) + 1;
    $m = pow((2 * $xr * ($k + 1)) / $n,0.5);
    if ($di) {
        $a = $ela;
        $i = 1;
        while(true){
            $aa = $a;
            $fa = $k * $aa + Sin($aa) - $n * Sin($ela);
            $fpa = $k + Cos($aa);
            $a = $aa - ($fa / $fpa);
            if (Abs($aa - $a) < 0.000000000001 || $i > 300){ 
                break;
            }
            $i++;
        }
        $v['ela'] = ($r * $nlo) / ($m * $n * ($k + Cos($a)));
        $v['nlo'] = $r * $m * $a;
    }else{
        $a = $nlo / ($r * $m);
        $v['ela'] = Asin(($k * $a + Sin($a)) / $n);
        $v['nlo'] = ($ela * ($m * $n * ($k + Cos($a)))) / $r;
    }
    $v['h']=$h;
    return $v;
}

function proy057($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //DENOYER SEMI-ELLIPTICAL
    if ($di) {
        $l = $nlo - $lo0;
        $v['ela'] = $fe + ($r * $l * Cos((0.95 - ($l / 12) + (pow($l , 3) / 600)) * ((0.9 * $ela) + (0.03 * pow($ela , 5)))));
        $v['nlo'] = $fn + ($r * $ela);
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy057(True, $lo0, $fe, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy057(True, $lo0, $fe, $fn, $r, $la + $lae, $lo);
            $rlo = proy057(True, $lo0, $fe, $fn, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function epsg1028($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Equidistant Cylindrical
    $v0 = fradiocurvaturaverticalAEL($a, $e, $la0);
    if ($di){
        $m = farcmerAELa($a, $e, $ela);
        $v['ela'] = $fe + ($v0 * Cos($la0) * ($nlo - $lo0));
        $v['nlo'] = $fn + $m;
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $u = $y / ($a * (1 - (pow($e , 2) / 4) - (3 * pow($e , 4) / 64) - (5 * pow($e , 6) / 256) - (175 * pow($e , 8) / 16384) - (441 * pow($e , 10) / 65536) - (4851 * pow($e , 12) / 1048576) - (14157 * pow($e , 14) / 4194304)));
        $v['ela'] = flatLatRec($e, $u);
        $v['nlo'] = $lo0 + ($x / ($v0 * Cos($la0)));
    }
    $v['h']=$h;
    return $v;
}

function epsg1029($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Equidistant Cylindrical Spherical
    if ($di) {
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * Cos($la0));
        $v['nlo'] = $fn + ($r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / $r;
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * Cos($la0)));
    }
    $v['h']=$h;
    return $v;
}

function proy025($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //ECKERT I
    if ($di) {
        $v['ela'] = $fe + (2 * $r * pow((2 * M_PI / 3) , 0.5) * ($nlo - $lo0) * (1 - (Abs($ela) / M_PI)));
        $v['nlo'] = $fn + (2 * $r * pow((2 * M_PI / 3) , 0.5) * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / (2 * $r * pow((2 / 3 * M_PI) , 0.5));
        $v['nlo'] = $lo0 + (($ela - $fe) / (2 * $r * pow((2 / 3 * M_PI) , 0.5) * (1 - Abs($v['ela']) / M_PI)));
    }
    $v['h']=$h;
    return $v;
}

function proy026($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //ECKERT II
    if ($di) {
        $v['ela'] = $fe + (2 * $r * ($nlo - $lo0) * pow(((4 - (3 * Sin(Abs($ela)))) / (6 * M_PI)) , 0.5));
        $v['nlo'] = $fn + ($r * pow((2 * M_PI / 3) , 0.5) * (2 - pow((4 - (3 * Sin(Abs($ela)))) , 0.5)))*($ela<0 ? -1 : 1);
    }else{
        $t = $r * pow((2 * M_PI / 3) , 0.5);
        $S = ((pow((((2 * $t) - Abs($nlo - $fn)) / $t) , 2) - 4) / -3)*($nlo<0 ? -1 : 1);
        $v['ela'] = Asin($S);
        $tp = pow((4 - (3 * Sin(Abs($v['ela'])))) / (6 * M_PI),0.5);
        $v['nlo'] = ((Abs($ela - $fe) / $tp) + (2 * $r * $lo0)) / (2 * $r)*($ela<0 ? -1 : 1);
    }
    $v['h']=$h;
    return $v;
}

function proy027($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //ECKERT III
    if ($di) {
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (2 / pow((M_PI * (4 + M_PI)) , 0.5)) * (1 + pow((1 - 4 * pow(($ela / M_PI) , 2)) , 0.5)));
        $v['nlo'] = $fn + ($r * $ela * (4 / pow((M_PI * (4 + M_PI)) , 0.5)));
    }else{
        $v['ela'] = ($nlo - $fn) / ($r * (4 / pow((M_PI * (4 + M_PI)) , 0.5)));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (2 / pow((M_PI * (4 + M_PI)) , 0.5)) * (1 + pow((1 - 4 * pow(($v['ela'] / M_PI) , 2)) , 0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy028($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //ECKERT IV
    if ($di){
        $t0 = $ela / 2;
        $i = 1;
        while(true){
            $dt = -($t0 + (Sin($t0) * Cos($t0)) + (2 * Sin($t0)) - ((2 + M_PI_2) * Sin($ela))) / (2 * Cos($t0) * (1 + Cos($t0)));
            $ti = $t0 + $dt;
            $i++;
            $dif=abs($t0-$ti);
            if ($dif < 0.000000000001 || $i > 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + ((2 / pow((M_PI * (4 + M_PI)) , 0.5)) * $r * ($nlo - $lo0) * (1 + Cos($ti)));
        $v['nlo'] = $fn + (2 * pow((M_PI / (4 + M_PI)) , 0.5) * $r * Sin($ti));
    }else{
        $ti = Asin(($nlo - $fn) * pow((4 + M_PI) , 0.5) / (2 * pow(M_PI , 0.5) * $r));
        $v['ela'] = Asin(($ti + (Sin($ti) * Cos($ti)) + (2 * Sin($ti))) / (2 + (M_PI / 2)));
        $v['nlo'] = $lo0 + ((pow((M_PI * (4 + M_PI)) , 0.5) * ($ela - $fe)) / (2 * $r * (1 + Cos($ti))));
    }
    $v['h']=$h;
    return $v;
}

function proy029($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //ECKERT V
    If ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (1 + Cos($ela)) / pow((2 + M_PI) , 0.5));
        $v['nlo'] = $fn + ((2 * $ela * $r) / pow((2 + M_PI) , 0.5));
    }else{
        $v['ela'] = (($nlo - $fn) * pow((2 + M_PI) , 0.5)) / (2 * $r);
        $v['nlo'] = $lo0 + ((($ela - $fe) * pow((2 + M_PI) , 0.5)) / ($r * (1 + Cos($v['ela']))));
    }
    $v['h']=$h;
    return $v;
}

function proy030($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //ECKERT VI
    if ($di){
        $t0 = $ela;
        $i = 1;
        $ti=0.0;
        while(true){
            $dt = -($ti + Sin($ti) - ((1 + M_PI_2) * Sin($ela))) / (1 + Cos($ti));
            $ti = $t0 + $dt;
            $i++;
            $dif=abs($t0-$ti);
            if ($dif < 0.000000000001 || $i > 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (1 + Cos($ti)) / pow((2 + M_PI) , 0.5));
        $v['nlo'] = $fn + ((2 * $r * $ti) / pow((2 + M_PI) , 0.5));
    }else{
        $ti = (pow((2 + M_PI) , 0.5) * ($nlo - $fn)) / (2 * $r);
        $v['ela'] = Asin(($ti + Sin($ti)) / (1 + M_PI_2));
        $v['nlo'] = $lo0 + ((pow((2 + M_PI) , 0.5) * ($ela - $fe)) / ($r * (1 + Cos($ti))));
    }
    $v['h']=$h;
    return $v;
}

function proy156($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Eckert-Greifendorff
    if ($di) {
        $v['ela'] = $fe + $r * 2 * pow(2 , 0.5) * Cos($ela) * Sin((0.25 * $nlo) - $lo0) / pow(1 + Cos($ela) * Cos((0.25 * $nlo) - $lo0),0.5);
        $v['nlo'] = $fn + $r * 0.5 * pow(2 , 0.5) * Sin($ela) / pow(1 + Cos($ela) * Cos((0.25 * $nlo) - $lo0),0.5);
    }else{
        $x = ($ela - $fe) / 2;
        $y = ($nlo - $fn) * 2;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $c = 2 * Asin($p / (2 * $r));
        $D = $p * Cos($c);
        $v['ela'] = Asin(($y * Sin($c)) / $p);
        $v['nlo'] = 4 * ($lo0 + Atn(($x * Sin($c)) / $D));
    }
    $v['h']=$h;
    return $v;
}

function proy175($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Eisenlohr
    if ($di) {
        $s1 = Sin(($nlo - $lo0) / 2);
        $c1 = Cos(($nlo - $lo0) / 2);
        $t1 = Sin($ela / 2) / (Cos($ela / 2) + pow(2 * Cos($ela),0.5) * $c1);
        $c = pow(2 / (1 + pow($t1 , 2)),0.5);
        $vv = pow((Cos($ela / 2) + pow((Cos($ela) / 2) , 2) * ($c1 + $s1)) / ((Cos($ela / 2) + pow((Cos($ela) / 2) , 2) * ($c1 - $s1))),0.5);
        $v['ela'] = (3 + pow(8 , 0.5)) * $r * (-2 * Log($vv) + $c * ($vv - (1 / $vv))) + $fe;
        $v['nlo'] = (3 + pow(8 , 0.5)) * $r * (-2 * Atan($t1) + $c * $t1 * ($vv + (1 / $vv))) + $fn;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy175(True, $lo0, $fe, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy175(True, $lo0, $fe, $fn, $r, $la + $lae, $lo);
            $rlo = proy175(True, $lo0, $fe, $fn, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy086($di, $ela, $nlo, $h){
    //Equal-area polynomial
    $a1 = 1.340264;
    $A2 = 0.081106;
    $A3 = 0.000893;
    $A4 = 0.003796;
    if ($di){
        $Tita = Asin(0.866025403784439 * Sin($ela));
        $v['ela'] = 1.15470053837925 * (($nlo * Cos($Tita)) / ($a1 + 3 * $A2 * pow($Tita , 2) + pow($Tita , 6) * (7 * $A3 + 9 * $A4 * pow($Tita , 2))));
        $v['nlo'] = $Tita * ($a1 + $A2 * pow($Tita , 2) + pow($Tita , 6) * ($A3 + $A4 * pow($Tita , 2)));
    }else{
        $Tita = 0;
        $i = 1;
        while(true){
            $TitaA = $Tita;
            $Tita = $nlo / ($a1 + $A2 * pow($TitaA , 2) + pow($TitaA , 6) * ($A3 + $A4 * pow($TitaA , 2)));
            If ((Abs($Tita - $TitaA) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = Asin((2 / pow(3 , 0.5)) * Sin($Tita));
        $v['nlo'] = ($ela * ($a1 + 3 * $A2 * pow($Tita , 2) + pow($Tita , 6) * (7 * $A3 + 9 * $A4 * pow($Tita , 2)))) / (1.15470053837925 * Cos($Tita));
    }
    $v['h']=$h;
    return $v;
}

function epsg1078($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
//Equal Earth
$qp = fqEla($e, M_PI_2);
$rq = $a * pow($qp / 2,0.5);
if ($di) {
    $q = fqEla($e, $ela);
    $b = flatautalicaElat($q, $qp);
    $Tita = elipx1($b);
    $v['ela'] = $fe + (($rq * 2 * ($nlo - $lo0) * Cos($Tita)) / (pow(3 , 0.5) * (1.340264 - (0.243318 * pow($Tita , 2)) + (pow($Tita , 6) * (0.006251 + (0.034164 * pow($Tita , 2)))))));
    $v['nlo'] = $fn + ($rq * $Tita * (1.340264 - (0.081106 * pow($Tita , 2)) + (pow($Tita , 6) * (0.000893 + (0.003796 * pow($Tita , 2))))));
}else{
    $Tita = ($nlo - $fn) / $rq;
    $i = 1;
    while(true){
        $Atita = $Tita;
        $Dtita = ($Tita * (1.340264 - (0.081106 * pow($Tita , 2)) + (pow($Tita , 6) * (0.000893 + (0.003796 * pow($Tita , 2))))) - ($nlo - $fn) / $rq) / (1.340264 - (0.243318 * pow($Tita , 2)) + (pow($Tita , 6) * (0.006251 + (0.034164 * pow($Tita , 2)))));
        $Tita = $Atita - $Dtita;
        if ((Abs($Atita - $Tita) < 0.000000000001) || ($i > 500)) {
            break;
        }
        $i++;
    }
    $b = elipx2($Tita);
    $v['ela'] = flatElatautalica($e, $b);
    $v['nlo'] = $lo0 + (pow(3 , 0.5) * ($ela - $fe) * (1.340264 - (0.243318 * pow($Tita , 2)) + (pow($Tita , 6) * (0.006251 + (0.034164 * pow($Tita , 2))))) / (2 * $rq * Cos($Tita)));
}
$v['h']=$h;
return $v;
}

function proy109($di, $la1, $la2, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h) {
    //Equidistant Conic
    $mm0 = farcmerEqLat($a, $e, $la0);
    $Mm1 = farcmerEqLat($a, $e, $la1);
    $Mm2 = farcmerEqLat($a, $e, $la2);
    $m1 = elipx5($e, $la1);
    $M2 = elipx5($e, $la2);
    $n = ($a * ($m1 - $M2)) / ($Mm2 - $Mm1);
    $g = ($m1 / $n) + ($Mm1 / $a);
    $p0 = $a * $g - $mm0;
    if ($di) {
        $m = elipx5($e, $ela);
        $MM = farcmerEqLat($a, $e, $ela);
        $p = $a * $g - $MM;
        $ti = $n * ($nlo - $lo0);
        $v['ela'] = $fe + $p * Sin($ti);
        $v['nlo'] = $fn + $p0 - $p * Cos($ti);
    }else{
        $e1 = fexentPrima($e);
        $p = pow(pow($ela , 2) + pow(($p0 - $nlo) , 2),0.5);
        $MM = $a * $g - $p;
        $u = flatrecAEM($a, $e, $MM);
        $ti = Atan($ela / ($p0 - $nlo));
        $v['ela'] = flatLatRec26($e1, $u);
        $v['nlo'] = $lo0 + ($ti / $n);
    }
    $v['h']=$h;
    return $v;
}

function proy134($di, $ela, $nlo, $h){
    //Erdi Krausz
    if ($di){
        if (Abs($ela) < (M_PI / 3)){
            $ti = Asin(0.8 * Sin($ela));
            $v['ela'] = 0.96042 * $nlo * Cos($ti);
            $v['nlo'] = 1.30152 * $ti;
        }else{
            $ti = $ela;
            $i = 1;
            while(true){
                $tia = $ti;
                $fti = 2 * $tia + Sin(2 * $tia) - M_PI * Sin($ela);
                $pti = 2 + 2 * Cos(2 * $tia);
                $ti = $tia - ($fti / $pti);
                if (Abs($tia - $ti) < 0.000000000001 || $i > 300) {
                    break;
                }
                $i++;
            }
            $v['ela'] = 1.07023 * $nlo * Cos($ti);
            $n = ($ti < 0 ? 0.28549 : -0.28549);
            $v['nlo'] = 1.68111 * Sin($ti) + $n;
        }
    }else{
        if (roundToDecimal(Abs($nlo), 15) >= 0.996164876558542) {
            $n = 0.28549 * ($nlo < 0 ? -1 : 1);
            $ti = Asin(($nlo + $n) / 1.68111);
            $v['ela'] = Asin((2 * $ti + Sin(2 * $ti)) / M_PI);
            $v['nlo'] = $ela / (1.07023 * Cos($ti));
        }else{
            $ti = $nlo / 1.30152;
            $v['ela'] = Asin(Sin($ti) / 0.8);
            $v['nlo'] = $ela / (0.96042 * Cos($ti));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy072($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //FAHEY
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * $r * Cos(Radianes(35)) * pow((1 - pow(Tan($ela / 2) , 2)) , 0.5));
        $v['nlo'] = $fn + ($r * (1 + Cos(Radianes(35))) * Tan($ela / 2));
    }else{
        $v['ela'] = 2 * Atan(($nlo - $fn) / ($r * (1 + Cos(Radianes(35)))));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * Cos(Radianes(35)) * pow((1 - pow(Tan($v['ela'] / 2) , 2)) , 0.5)));
    }
    $v['h']=$h;
    return $v;
}

function proy037($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //McBryde-Thomas Flat-Polar Quartic
    if ($di){
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = Sin($t0 / 2) + Sin($t0) - ((1 + (pow(2 , 0.5) / 2)) * Sin($ela));
            $dtp = (Cos($t0 / 2) / 2) + Cos($t0);
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i > 500) {
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + (($nlo - $lo0) * $r * (1 + ((2 * Cos($ti)) / Cos($ti / 2))) * pow(((3 * pow(2 , 0.5)) + 6) , -0.5));
        $v['nlo'] = $fn + ((2 * pow(3 , 0.5) * Sin($ti / 2)) * $r * pow((2 + pow(2 , 0.5)) , -0.5));
    }else{
        $ti = 2 * Asin((($nlo - $fn) * pow((2 + (pow(2 , 0.5))) , 0.5)) / (2 * $r * pow(3 , 0.5)));
        $v['ela'] = Asin((Sin($ti / 2) + Sin($ti)) / (1 + (pow(2 , 0.5) / 2)));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * ((1 + ((2 * Cos($ti)) / Cos($ti / 2))) * pow(((3 * pow(2 , 0.5)) + 6) , -0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy081($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Foucaut
    $rPi = pow(M_PI , 0.5);
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (2 / $rPi) * Cos($ela) / Cos($ela / 2));
        $v['nlo'] = $fn + ($rPi * $r * Sin($ela / 2));
    }else{
        $v['ela'] = Asin(($nlo - $fn) / ($rPi * $r)) * 2;
        $v['nlo'] = $lo0 + ((($ela - $fe) * Cos($v['ela'] / 2)) / ((2 / $rPi) * $r * Cos($v['ela'])));
    }
    $v['h']=$h;
    return $v;
}

function proy067($di, $n, $fe, $fn, $ela, $nlo, $h){
    //Foucaut Sinusoidal
    if ($di) {
        $v['ela'] = (($nlo * Cos($ela)) / ($n + ((1 - $n) * Cos($ela)))) + $fe;
        $v['nlo'] = (($n * $ela) + ((1 - $n) * Sin($ela))) + $fn;
    }else{
        if ($n === 0.0){
            $v['ela'] = Asin($nlo);
        }else{
            $la = $nlo;
            $i = 1;
            while(true){
                $ala = $la;
                $Fla = ($n * $la) + ((1 - $n) * Sin($la)) - $nlo;
                $dla = $n + ((1 - $n) * Cos($la));
                $la = $ala - ($Fla / $dla);
                if ((Abs($ala - $la) < 0.000000000001) || ($i > 500)) {
                    break;
                }
                $i++;
            }
        }
        $v['ela'] = $la;
        $v['nlo'] = ($ela * ($n + ((1 - $n) * Cos($la)))) / Cos($la);
    }
    $v['h']=$h;
    return $v;
}

function proy068($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Foucaut stereographic
    if ($di) {
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (2 / pow(M_PI , 0.5)) * Cos($ela) * pow(Cos($ela / 2) , 2));
        $v['nlo'] = $fn + ($r * pow(M_PI , 0.5) * Tan($ela / 2));
    }else{
        $v['ela'] = 2 * Atan(($nlo - $fn) / ($r * pow(M_PI , 0.5)));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (2 / pow(M_PI , 0.5)) * Cos($v['ela']) * pow(Cos($v['ela'] / 2) , 2)));
    }
    $v['h']=$h;
    return $v;
}

function proy172($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Fournier Globular I
    if ($di){
        if (($nlo - $lo0) === 0 || Abs($ela) === M_PI_2){ 
            $v['ela'] = 0;
            $v['nlo'] = $r * $ela + $fn;
        }else if ($ela === 0) {
            $v['ela'] = $r * ($nlo - $lo0) + $fe;
            $v['nlo'] = 0;
        }else if (Abs($nlo - $lo0) === M_PI_2) {
            $v['ela'] = $r * ($nlo - $lo0) * Cos($ela) + $fe;
            $v['nlo'] = $r * M_PI_2 * Sin($ela) + $fe;
        }else{
            $c = pow(M_PI , 2) / 4;
            $pp = Abs(M_PI * Sin($ela));
            $S = ($c - pow($ela , 2)) / ($pp - 2 * Abs($ela));
            $a = pow(($nlo - $lo0) , 2) / $c - 1;
            $v['nlo'] = (($nlo - $lo0) < 0 ? -1 : 1) * $r * (pow((pow($S , 2) - ($a * ($c - ($pp * $S) - pow(($nlo - $lo0) , 2)))) , 0.5) - $S) / $a;
            $v['ela'] = ($ela < 0 ? -1 : 1) * $r * ($nlo - $lo0) * pow(1 - pow($v['nlo'] , 2) / $c,0.5);
        }
    }else{
        $v['ela']=0.0;
        $v['nlo']=0.0;
    }
    $v['h']=$h;
    return $v;
}

function proy087($di, $ela, $nlo, $h) {
    //Fournier II
    $cx = 0.564189583547756;
    $cy = 0.88622692452758;
    if ($di) {
        $v['ela'] = $cx * $nlo * Cos($ela);
        $v['nlo'] = $cy * Sin($ela);
    }else{
        $v['ela'] = Asin($nlo / $cy);
        $v['nlo'] = $ela / ($cx * Cos($v['ela']));
    }
    $v['h']=$h;
    return $v;
}

function epsg9807($di, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //TRANSVERSA MERCATOR GENERAL
    $e2 = f2exentricidadE($e);
    //USGS formulas
    $am0 = farcmerEqLat($a, $e, $la0);
    if ($di){
        $aa = ($nlo - $lo0) * Cos($ela);
        $rv = fradiocurvaturaverticalAEL($a, $e, $ela);
        $t = pow(Tan($ela) , 2);
        $c = (pow($e , 2) * pow(Cos($ela) , 2)) / (1 - pow($e , 2));
        $am = farcmerEqLat($a, $e, $ela);
        $v['ela'] = $fe + ($k0 * $rv * ($aa + (((1 - $t + $c) * pow($aa , 3)) / 6) + (((5 - (18 * $t) + pow($t , 2) + (72 * $c) - (58 * pow($e2 , 2))) * pow($aa , 5)) / 120)));
        $ter1 = (((5 - $t + (9 * $c) + (4 * pow($c , 2))) * pow($aa , 4)) / 24);
        $ter2 = (((61 - (58 * $t) + pow($t , 2) + (600 * $c) - (330 * pow($e2 , 2))) * pow($aa , 6)) / 720);
        $v['nlo'] = $fn + ($k0 * ($am - $am0 + ($rv * Tan($ela) * ((pow($aa , 2) / 2) + $ter1 + $ter2))));
    }else{
        $e1 = fexentPrima($e);
        $am = $am0 + (($nlo - $fn) / $k0);
        $lr = flatrecAEM($a, $e, $am);
        $la1 = flatLatRec26($e1, $lr);
        $p = fradiocurvaturameridianoAEL($a, $e, $la1);
        $rv = fradiocurvaturaverticalAEL($a, $e, $la1);
        $t = pow(Tan($la1) , 2);
        $c = pow($e2 , 2) * pow(Cos($la1) , 2);
        $D = ($ela - $fe) / ($rv * $k0);
        $v['ela'] = $la1 - (($rv * Tan($la1) / $p) * ((pow($D , 2) / 2) - (((5 + (3 * $t) + (10 * $c) - (4 * pow($c , 2)) - (9 * pow($e2 , 2))) * pow($D , 4)) / 24) + (((61 + (90 * $t) + (298 * $c) + (45 * pow($t , 2)) - (252 * pow($e2 , 2)) - (3 * pow($c , 2))) * pow($D , 6)) / 720)));
        $v['nlo'] = $lo0 + (($D - ((1 + (2 * $t) + $c) * pow($D , 3) / 6) + (((5 - (2 * $c) + (28 * $t) - (3 * pow($c , 2)) + (8 * pow($e2 , 2)) + (24 * pow($t , 2))) * pow($D , 5)) / 120)) / Cos($la1));
    }
    $v['h']=$h;
    return $v;
}

function proy161($di, $hv, $h0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h) {
//General Perspective Vertical Case
$v1 = fradiocurvaturaverticalAEL($a, $e, $la0);
$i = 1;
$p = ($hv + $v1 + $h0) / $a;
$Lag=0.0;
while(true){
    $pa = $p;
    $p = (Cos($la0) / Cos($Lag)) * ($hv + $v1 + $h0) / $a;
    $Lag = $la0 - Asin($v1 * pow($e , 2) * Sin($la0) * Cos($la0) / ($p * $a));
    If (Abs($pa - $p) < 0.000000000001 || $i > 300){
        break;
    }
    $i++;
}
if ($di){
    $vv = fradiocurvaturaverticalAEL($a, $e, $ela);
    $c = (($vv + $h) / $a) * Cos($ela);
    $S = (($vv * (1 - pow($e , 2)) + $h) / $a) * Sin($ela);
    $k = $hv / ($p * Cos($la0 - $Lag) - $S * Sin($la0) - $c * Cos($la0) * Cos($nlo - $lo0));
    $v['ela'] = $fe + $k * $c * Sin($nlo - $lo0);
    $v['nlo'] = $fn + $k * ($p * Sin($la0 - $Lag) + $S * Cos($la0) - $c * Sin($la0) * Cos($nlo - $lo0));
}else{
    $NN = $nlo - $fn;
    $EE = $ela - $fe;
    $bb = $p * Cos($la0 - $Lag);
    $dd = $p * Sin($la0 - $Lag);
    $Ll = 1 - pow($e , 2) * pow(Cos($la0) , 2);
    $gg = 1 - pow($e , 2) * pow(Sin($la0) , 2);
    $Jj = 2 * pow($e , 2) * Sin($la0) * Cos($la0);
    $u = -2 * $bb * $Ll * $hv - 2 * $dd * $gg * $NN + $bb * $Jj * $NN + $dd * $hv * $Jj;
    $vv = $Ll * pow($hv , 2) + $gg * pow($NN , 2) - $hv * $Jj * $NN + (1 - pow($e , 2)) * pow(EE , 2);
    $fi = 1;
    $t = pow($p , 2) * (1 - pow($e , 2) * pow(Cos($Lag) , 2)) - (1 - pow($e , 2));
    $ki = pow(-$u + (pow($u , 2) - 4 * $t * $vv) , 0.5) / (2 * $t);
    $xi = $a * (($bb - ($hv / $ki)) * Cos($la0) - (($NN / $ki) - $dd) * Sin($la0));
    $yi = ($a * $EE) / $ki;
    $si = (($NN / $ki) - $dd) * Cos($la0) + ($bb - ($hv / $ki)) * Sin($la0);
    if ($h === 0){
        $v['ela'] = Atan($si / pow((1 - pow($e , 2)) * (1 - pow($e , 2) - pow($si , 2)),0.5));
        $v['nlo'] = $lo0 + Atan($yi / $xi);
    }else{
        $i = 1;
        $phi = Asin($si);
        while(true){
            $phia = $phi;
            $sia = $si;
            $phi = Asin(sia / (((1 - pow($e , 2)) / pow((1 - (pow($e , 2) * pow(Sin($phia) , 2))) , 0.5)) + ($h / $a)));
            $fi = pow(pow(1 / (1 - pow($e , 2) * pow(Sin($phia) , 2)) , 0.5) + ($h / $a),2) - pow($e , 2) * pow(Sin($phia) , 2) * ((1 / (1 - pow(e , 2) * pow(Sin(phia) , 2))) - (pow($h , 2) / (pow(a , 2) - pow(a , 2) * pow(e , 2))));
            $t = (pow(p , 2) * (1 - (pow(e , 2) * pow(Cos($Lag) , 2)))) - ($fi * (1 - pow(e , 2)));
            $ki = (-$u + pow((pow(u , 2) - 4 * $t * $vv) , 0.5)) / (2 * $t);
            $xi = $a * (($bb - ($hv / $ki)) * Cos($la0) - (($NN / $ki) - $dd) * Sin($la0));
            $yi = ($a * $EE) / $ki;
            $si = (($NN / $ki) - $dd) * Cos($la0) + ($bb - ($hv / $ki)) * Sin($la0);
            $loi = $lo0 + Atan($yi / $xi);
            if (Abs($phia - $phi) < 0.000000001 || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = $loi;
    }
}
$v['h']=$h;
return $v;
}

function proy162($di, $hv, $h0, $w, $az, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //General Perspective Tilted Case Using Camera Parameters
    if ($di){
        $v = proy161(True, $hv, $h0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h);
        $aa = ((($v['nlo'] * Cos($az) + $v['ela'] * Sin($az)) * Sin($w)) / $hv) + Cos($w);
        $vt['ela'] = (($v['ela'] * Cos($az) - $v['nlo'] * Sin($az)) * Cos($w)) / $aa;
        $vt['nlo'] = ($v['nlo'] * Cos($az) + $v['ela'] * Sin($az)) / $aa;
    }else{
        $MM = ($hv * $ela) / ($hv - ($nlo * Sin($w)));
        $QQ = ($hv * $nlo * Cos($w)) / ($hv - $nlo * Sin($w));
        $v['ela'] = $MM * Cos($az) + $QQ * Sin($az);
        $v['nlo'] = $QQ * Cos($az) - $MM * Sin($az);
        $vt = proy161(False, $hv, $h0, $la0, $lo0, $fe, $fn, $a, $e, $v['ela'], $v['nlo'], $h);
    }
    $v['h']=$h;
    return $vt;
}

function proy163($di, $hv, $h0, $w, $ti, $x0, $y0, $az, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //General Perspective Tilted Case with projective ecuations Parametros: 0-hv 1-h0 2-w 3-ti 4-x0 5-y0
    //Hv  - Altura del punto de vista 
    //h0  - Altura helipsoidal del centro de la proyeccion
    //w   - angulo de inclinacion del plano
    //az  - azimuth del plano
    //Ti  - angulo de rotacion de los ejes Xt,Yt
    //x0  - Offset sobre el eje Xt
    //y0  - Offset sobre el eja Yt
    $v1 = fradiocurvaturaverticalAEL($a, $e, $la0);
    $i = 1;
    $p = ($hv + $v1 + $h0) / $a;
    $Lag=0.0;
    while(true){
        $pa = $p;
        $p = (Cos($la0) / Cos($Lag)) * ($hv + $v1 + $h0) / $a;
        $Lag = $la0 - Asin($v1 * pow($e , 2) * Sin($la0) * Cos($la0) / ($p * $a));
        if (Abs($pa - $p) < 0.000000000001 || $i > 300){
            break;
        }
        $i++;
    }
    $UU = $p * (Sin($la0 - $Lag) * Cos($az) * Sin($w) + Cos($la0 - $Lag) * Cos($w));
    $FF = (Sin($la0) * Sin($lo0) * Cos($az) - Cos($lo0) * Sin($az)) / $UU;
    $vv = ((Sin($la0) * Sin($lo0) * Sin($az) + Cos($lo0) * Cos($az)) * Cos($w)) / $UU;
    $MM = ((Sin($la0) * Cos($lo0) * Sin($az) - Sin($lo0) * Cos($az)) * Cos($w)) / $UU;
    $NN = (Sin($la0) * Cos($lo0) * Cos($az) + Sin($lo0) * Sin($az)) / $UU;
    $WW = (-Sin($az) * Cos($w) * Cos($ti) - Cos($az) * Sin($ti)) / $UU;
    $tt = (-Sin($az) * Cos($w) * Sin($ti) + Cos($az) * Cos($ti)) / $UU;
    $K5 = -$NN * Sin($w) - Cos($la0) * Cos($lo0) * Cos($w) / $UU;
    $K6 = -$FF * Sin($w) - Cos($la0) * Sin($lo0) * Cos($w) / $UU;
    $K7 = (Cos($la0) * Cos($az) * Sin($w) - Sin($la0) * Cos($w)) / $UU;
    $K1 = $hv * ($MM * Cos($ti) + $NN * Sin($ti)) + $K5 * $x0;
    $K2 = $hv * ($vv * Cos($ti) + $FF * Sin($ti)) + $K6 * $x0;
    $K3 = $hv * $WW * Cos($la0) + $K7 * $x0;
    $K4 = $hv * $WW * $p * Sin($la0 - $Lag) + $x0;
    $K8 = $hv * ($MM * Sin($ti) - $NN * Cos($ti)) + $K5 * $y0;
    $K9 = $hv * ($vv * Sin($ti) - $FF * Cos($ti)) + $K6 * $y0;
    $K10 = $hv * $tt * Cos($la0) + $K7 * $y0;
    $K11 = $hv * $tt * $p * Sin($la0 - $Lag) + $y0;
    if ($di){
        $vv = fradiocurvaturaverticalAEL($a, $e, $ela);
        $c = (($vv + $h) / $a) * Cos($ela);
        $S = (($vv * (1 - pow($e , 2)) + $h) / $a) * Sin($ela);
        $XX = $c * Cos($nlo);
        $YY = $c * Sin($nlo);
        $ZZ = $S;
        $v['ela'] = ($K1 * $XX + $K2 * $YY + $K3 * $ZZ + $K4) / ($K5 * $XX + $K6 * $YY + $K7 * $ZZ + 1);
        $v['nlo'] = ($K8 * $XX + $K9 * $YY + $K10 * $ZZ + $K11) / ($K5 * $XX + $K6 * $YY + $K7 * $ZZ + 1);
    }else{
        $a1 = $ela * $K5 - $K1;
        $A2 = $ela * $K6 - $K2;
        $A3 = $ela * $K7 - $K3;
        $A4 = $K4 - $ela;
        $A5 = $nlo * $K5 - $K8;
        $A6 = $nlo * $K6 - $K9;
        $A7 = $nlo * $K7 - $K10;
        $A8 = $K11 - $nlo;
        $A9 = $a1 * $A8 - $A4 * $A5;
        $A10 = $a1 * $A7 - $A3 * $A5;
        $A11 = $A2 * $A5 - $a1 * $A6;
        $A12 = $A2 * $A7 - $A3 * $A6;
        $A13 = $A2 * $A8 - $A4 * $A6;
        $A14 = pow($A10 ^ 2) + (pow($A11 , 2) / (1 - pow($e , 2))) + pow(A12 , 2);
        $A15 = $A9 * $A10 + $A12 * $A13;
        $A16 = pow($A9 , 2) - pow($A11 , 2) + pow($A13 , 2);
        if ($la0 > 0) {
            $si = ($A15 / $A14) + pow(pow($A15 / $A14,2) - ($A16 / $A14),0.5);
        }else{
            $si = ($A15 / $A14) - pow(pow($A15 / $A14,2) - ($A16 / $A14),05);
        }
        $fi = 1;
        if ($h === 0){
            $v['nlo'] = Atan(($A9 - $A10 * $si) / ($A12 * $si - $A13));
            $v['ela'] = Atan($si / pow((1 - pow($e , 2)) * (1 - pow($e , 2) - pow($si , 2)),0.5));
        }else{
            $phi = Asin($si);
            $i = 1;
            while(true){
                $phia = $phi;
                $sia = $si;
                $phi = Asin($sia / (pow((1 - pow($e , 2)) / (1 - pow($e , 2) * pow(Sin($phia) , 2)),0.5) + ($h / $a)));
                $fi = pow(1 / pow((1 - (pow($e , 2) * pow(Sin($phi) , 2))) , 0.5) + ($h / $a),2) - pow($e , 2) * pow(Sin($phi) , 2) * (1 / (1 - pow($e , 2) * pow(Sin($phi) , 2)) - pow($h , 2) / (pow($a , 2) - pow($a , 2) * pow($e , 2)));
                $A16 = pow($A9 , 2) - $fi * pow($A11 , 2) + pow(A13 , 2);
                if ($la0 > 0) {
                    $si = ($A15 / $A14) + pow(pow($A15 / $A14,2) - ($A16 / $A14),0.5);
                }else{
                    $si = ($A15 / $A14) - pow(pow($A15 / $A14,2) - ($A16 / $A14),0.5);
                }
                $loi = Atan(($A9 - $A10 * $si) / ($A12 * $si - $A13));
                if (Abs($phia - $phi) < 0.000000001 || $i > 300){
                    break;
                }
                $i++;
            }
            $v['ela'] = $phi;
            $v['nlo'] = $loi;
        }
    }
    $v['h']=$h;
    return $v;
}

function proy119($tipo, $di, $ela, $nlo, $h){
    //tipo = 4 - Ginzburg  IV - TsNIIGAiK Modified Polyconic, 1939-1949)
    //tipo = 5 - Ginzburg V (TsNIIGAiK Modified Polyconic, 1950)
    //tipo = 6 - Ginzburg VI (BSE Modified Polyconic)
    //tipo = 9 - Ginzburg IX (TsNIIGAiK Modified Polyconic, 1966)
    $p4 = Array(2.8284, -1.6988, 0.75432, -0.18071, 1.76003, -0.38914, 0.042555, 0);
    $p5 = Array(2.583819, -0.835827, 0.170354, -0.038094, 1.543313, -0.411435, 0.082742, 0);
    $p6 = Array(5 / 6 * M_PI, -0.62636, -0.0344, 0, 1.3493, -0.05524, 0, 0.045, 0);
    $p9 = Array(2.6516, -0.76534, 0.19123, -0.047094, 1.36289, -0.13965, 0.031762, 0);
    $ret = false;
    switch ($tipo){
        Case 4: 
            $pp = $p4;
            break;
        Case 5:
            $pp = $p5;
            break;
        Case 6:
            $pp = $p6;
            break;
        Case 9:
            $pp = $p9;
            break;
        default:
            $v['ela'] = 0.0;
            $v['nlo'] = 0.0;
            $ret = true;
    }
    if (!$ret){
        if ($di){
            if ($ela !== 0.0){
                $xB = $pp[0] + pow($ela , 2) * ($pp[1] + pow($ela , 2) * ($pp[2] + pow($ela , 2) * $pp[3]));
                $yB = $ela * ($pp[4] - 1 + pow($ela , 2) * ($pp[5] - $pp[7] + pow($ela , 2) * $pp[6]));
                $m = (pow($xB , 2) + pow($yB , 2)) / (2 * $yB);
                $ti = $nlo * Asin($xB / $m) / M_PI;
                $v['ela'] = $m * Sin($ti);
                $v['nlo'] = $ela * (1 + pow($ela , 2) * $pp[7]) + $m * (1 - Cos($ti));
            }else{
                $v['ela'] = 0.0;
                $v['nlo'] = ($pp[0] * $nlo) / M_PI;
            }
        }else{
            $lo = ($ela * M_PI) / $pp[0];
            $la = $nlo;
            $i = 1;
            while(true){
                $laa = $la;
                $loa = $lo;
                $xB = $pp[0] + pow($laa , 2) * ($pp[1] + pow($laa , 2) * ($pp[2] + pow($laa , 2) * $pp[3]));
                $yB = $laa * ($pp[4] - 1 + pow($laa , 2) * ($pp[5] - $pp[7] + pow($laa , 2) * $pp[6]));
                $p = pow($xB , 2) + pow($yB , 2);
                $q = 2 * $yB;
                $m = $p / $q;
                $Dti = Asin($xB / $m) / M_PI;
                $ti = $loa * $Dti;
                $t1 = (2 * $pp[1] + pow($laa , 2) * (4 * $pp[2] + pow($laa , 2) * 6 * $pp[3])) * $laa;
                $t2 = $pp[4] + pow($laa , 2) * (3 * $pp[5] + pow($laa , 2) * 5 * $pp[6]);
                $t3 = 2 * ($xB * $t2 + $yB * ($t2 - 1));
                $t4 = 2 * ($t2 - 1);
                $t5 = ($t3 * $q - $p * $t4) / pow($q , 2);
                $t6 = (($loa / M_PI) * pow(1 / (1 - pow($xB , 2) / pow($m , 2)) , 0.5) * ($t1 * $m - $xB * $t5)) / pow($m , 2);
                $t7 = $t5 * Sin($ti) + $m * Cos($ti) * $t6;
                $t8 = $m * Cos($ti) * $Dti;
                $t9 = 1 + $t5 - ($t5 * Cos($ti) - $m * Sin($ti) * $t6);
                $t10 = $m * Sin($ti) * $Dti;
                $dd = $t7 * $t10 - $t9 * $t8;
                $fx = ($m * Sin($ti)) - $ela;
                $fy = $laa * (1 + pow($laa , 2) * $pp[7]) + $m - ($m * Cos($ti)) - $nlo;
                if ($dd === 0) {
                    break;
                }
                $dla = ($fx * $t10 - $fy * $t8) / $dd;
                $dlo = ($fy * $t7 - $fx * $t9) / $dd;
                $la = $laa - $dla;
                $lo = $loa - $dlo;
                if (Abs($laa - $la) < 0.000000000001 || $i > 300){
                    break;
                }
                $i++;
            }
            $v['ela'] = $la;
            $v['nlo'] = $lo;
        }
    }
    $v['h']=$h;
    return $v;
}

function proy082($di, $fe, $fn, $ela, $nlo, $h){
    //Ginsburg VIII or TsNIIGAiK
    if ($di) {
        $v['ela'] = $nlo * (1 - (0.162388 * pow($ela , 2))) * (0.87 - (0.000952426 * pow($nlo , 4))) + $fe;
        $v['nlo'] = $ela * (1 + (pow($ela , 2) / 12)) + $fn;
    }else{
        $norte = $nlo - $fn;
        $la = $norte;
        $i = 1;
        while(true){
            $la2 = pow($la , 2);
            $de = ($la * (1 + $la2 / 12) - $norte) / (1 + $la2 / 4);
            $la = $la - $de;
            $i++;
            if (Abs($de) <= 0.000001 || $i > 50) {
                break;
            }
        }
        $v['ela'] = $la;
        $i = 1;
        $este = ($ela - $fe) / (1 - 0.162388 * pow($v['ela'] , 2));
        $lo = $ela - $fe;
        while(true){
            $Lo4 = pow($lo , 4);
            $de = ($lo * (0.87 - 0.000952426 * $Lo4) - $este) / (0.87 - 0.00476213 * $Lo4);
            $lo = $lo - $de;
            $i++;
            if (Abs($de) <= 0.000001 || $i > 50){ 
                break;
            }
        }
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy148($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Gnomonic la0 <> 0 y <> +- 90  Oblique   la0 = 0 Equatorial   la0 = 90  Polo Norte  la0 = -90 Polo Sur
    if ($di) {
        $k = 1 / (Sin($la0) * Sin($ela) + Cos($la0) * Cos($ela) * Cos($nlo - $lo0));
        $v['ela'] = $fe + $r * $k * Cos($ela) * Sin($nlo - $lo0);
        $v['nlo'] = $fn + ($r * $k * ((Cos($la0) * Sin($ela)) - (Sin($la0) * Cos($ela) * Cos($nlo - $lo0)))) * ($la0 < 0 ? -1 : 1);
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $c = Atan($p / $r);
        if ($p === 0) {
            $v['ela'] = $la1;
            $v['nlo'] = $lo0;
        }else{
            $v['ela'] = Asin(Cos($c) * Sin(Abs($la0)) + ($y * Sin($c) * Cos(Abs($la0)) / $p)) * ($la0 < 0 ? -1 : 1);
            $v['nlo'] = $lo0 + Atan(($x * Sin($c)) / ($p * Cos(Abs($la0)) * Cos($c) - $y * Sin(Abs($la0)) * Sin($c)));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy022($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //SINUSOIDAL SPHERICAL
    If ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * Cos($ela));
        $v['nlo'] = $fn + ($r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / $r;
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * Cos($v['ela'])));
    }
    $v['h']=$h;
    return $v;
}

function proy036($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //McBryde-Thomas Flat-Polar Parabolic
    if ($di){
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = (1.125 * Sin($t0 / 3)) - pow(Sin($t0 / 3) , 3) - (0.4375 * Sin($ela));
            $dtp = (0.375 - pow(Sin($t0 / 3) , 2)) * Cos($t0 / 3);
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i === 500) {
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + ($r * pow((6 / 7) , 0.5) / (3 * ($nlo - $lo0) * (1 + ((2 * Cos($ti)) / (Cos($ti / 3))))));
        $v['nlo'] = $fn + ($r * 3 * pow((6 / 7) , 0.5) * Sin($ti / 3));
    }else{
        $t = $r * 3 * pow((6 / 7) , 0.5);
        $ti = 3 * Asin(($nlo - $fn) / $t);
        $v['ela'] = Asin(((1.125 * Sin($ti / 3)) - pow(Sin($ti / 3) , 3)) / 0.4375);
        $v['nlo'] = $lo0 + (($r * pow((6 / 7) , 0.5) / ($ela - $fe)) / (3 * (1 + ((2 * Cos($ti)) / Cos($ti / 3)))));
    }
    $v['h']=$h;
    return $v;
}


function proy031($di, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Goode Homolosine (40º44'), McBryde P3 (49º20'21.8"), McBride Q3 (52º9'), McBryde S2 (49º16')
    If ($di) {
        switch (roundToDecimal($la1, 5)){
            Case roundToDecimal(0.710930781979023, 5): //Goode Homolosine
                if (Abs($ela) > $la1){
                    $v = proy023(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                    $v['nlo'] = $v['nlo'] - 0.0528;
                }else{
                    $v = proy022(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
                break;
            Case roundToDecimal(0.861134787033018,5): //McBryde P3
                if (Abs($ela) > $la1){
                    $v = proy036(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                    $v['nlo'] = $v['nlo'] - 0.035509;
                }else{
                    $v = proy045(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
                break;
            Case roundToDecimal(0.910189204915043,5): //McBride Q3
                if (Abs($ela) > $la1){
                    $v = proy037(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                    $v['nlo'] = $v['nlo'] - 0.042686;
                }else{
                    $v = proy052(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
                break;
            Case roundToDecimal(0.859865544815874, 5):   //McBryde S2
                if (Abs($ela) > $la1) {
                    $v = proy030(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                    $v['nlo'] = $v['nlo'] - 0.084398;
                }else{
                    $v = proy022(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
        }
    }else{
        $y = ($nlo - $fn) / $r;
        $x = ($ela - $fe) / $r;
        switch (roundToDecimal($la1,5)){
            Case roundToDecimal(0.710930781979023,5):
                if (Abs($y) > $la1){
                    $nlo = $nlo + 0.0528;
                    $v = proy023(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }else{
                    $v = proy022(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
                break;
            Case roundToDecimal(0.861134787033018,5):
                if (Abs($y) > $la1){
                    $nlo = $nlo + 0.035509;
                    $v = proy036(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }else{
                    $v = proy045(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
                break;
            Case roundToDecimal(0.910189204915043,5):
                if (Abs($y) > $la1) {
                    $nlo = $nlo + 0.042686;
                    $v = proy037(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }else{
                    $v = proy052(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
                break;
            Case roundToDecimal(0.859865544815874,5):
                if (Abs($y) > $la1){
                    $nlo = $nlo + 0.084398;
                    $v = proy030(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }else{
                    $v = proy022(false, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
                }
        }
    }
    $v['h']=$h;
    return $v;
}

function proy157($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Wagner VII - Hammer Wagner
    $cx = 0.924832733722221;
    $cy = 1.38724910058333;
    $cp1 = 0.885501705902599;
    $cp2 = 0.880223487774412;
    if ($di){
        $x = $cp1 * Sin($cp2 * $ela);
        if (Abs($x) > 1) {
            if ($x < 0) {
                $lap = -M_PI_2;
            }else{
                $lap = M_PI_2;
            }
        }else{
            $lap = Asin($x);
        }
        $v['ela'] = $fe + $r * $cx * ($nlo - $lo0) * Cos($lap);
        $v['nlo'] = $fn + $r * $cy * $lap;
    }else{
        $y = ($nlo - $fn) / $r / $cy;
        $x = Sin($y) / $cp1;
        if (Abs($x) > 1) {
            if ($x < 0) {
                $xp = -M_PI_2;
            }else{
                $xp = M_PI_2;
            }
        }else{
            $xp = Asin($x);
        }
        $v['ela'] = $xp / $cp2;
        $v['nlo'] = $lo0 + ($ela - $fe) / $r / ($cx * Cos($y));
    }
    $v['h']=$h;
    return $v;
}

function proy032($tipo, $di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    // Hatano Asymmetrical / Simetrical 
    // $tipo=1 Asimetrica   -   $tipo = 2 Simetrica   
    if ($di){
        if ($tipo === 1){
            $cp = ($ela > 0 ? 2.67595 : 2.43763);
        }else{
            $cp = 2.67595;
        }
        if ($tipo === 1){
            $cy = ($ela > 0 ? 1.75859 : 1.93052);
        }else{
            $cy = 1.75859;
        }
        $t0 = 2 * $ela;
        $i = 1;
        while(true){
            $dt = (2 * $t0) + Sin(2 * $t0) - ($cp * Sin($ela));
            $dtp = 2 * (1 + Cos(2 * $t0));
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.0000001 || $i === 500) {
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + (0.85 * $r * ($nlo - $lo0) * Cos($ti));
        $v['nlo'] = $fn + ($r * $cy * Sin($ti));
    }else{
        if ($nlo === 0){
            $lat = 0;
            $lon = $lo0 + (($ela - $fe) / (0.85 * $r));
        }else{
            if ($tipo === 1) {
                $cp = ($nlo > 0 ? 2.67595 : 2.43763);
            }else{
                $cp = 2.67595;
            }
            if ($tipo === 1) {
               $cy = ($nlo > 0 ? 1.75859 : 1.93052);
            }else{
                $cy = 1.75859;
            }
            $ti = Asin(($nlo - $fn) / ($cy * $r));
            $lat = Asin((2 * $ti + Sin(2 * $ti)) / $cp);
            $lon = $lo0 + (($ela - $fe) / (0.85 * $r * Cos($ti)));
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy102($di, $picos, $k, $lo0, $ela, $nlo, $h) {
    //HEALPix
    //h - numero de picos
    //k - factor de escala
    $signo = ($ela > 0 ? 1 : -1);
    if ($di){
        $lax = Asin(($k - 1) / $k);
        if (Abs($ela) > $lax){  //polar
            $w = ($k % 2 === 0 || Abs($ela) > 0 ? 1 : 0);
            $loc = (M_PI / $picos) * (2 * intval(((($nlo + M_PI) *$picos) / (2 * M_PI)) + ((1 - $w) / 2)) + $w) - M_PI;
            $o = pow($k * (1 - Abs(Sin($ela))),0.5);
            $v['ela'] = (M_PI / $picos) * ((($k + 1) / 2) - $o) * $signo;
            $v['nlo'] = $loc + (($nlo - $loc) * $o);
        }else{ //ecuatorial
            $v['ela'] = (($k * M_PI) / (2 * $picos)) * Sin($ela);
            $v['nlo'] = $nlo;
        }
    }else{
        $ex = M_PI_2 * ($k - 1) / $picos;
        if (Abs($ela) > $ex) { //polar
            $o = (($k + 1) / 2) - (Abs($ela * $picos) / M_PI);
            $v['ela'] = Asin(1 - (pow($o , 2) / $k)) * $signo;
            $w = ($k % 2 === 0 || Abs($v['ela']) > 0 ? 1 : 0);
            $nc = (M_PI / $picos) * (2 * intval(((($nlo + M_PI) * $picos) / (2 * M_PI)) + ((1 - $w) / 2)) + $w) - M_PI;
            $v['nlo'] = $nc + ($nlo - $nc) / $o;
        }else{ //ecuatorial
            $v['ela'] = Asin(($ela * 2 * $picos) / ($k * M_PI));
            $v['nlo'] = $nlo;
        }
    }
    $v['h']=$h;
    return $v;
}

function proy101($di, $lo0, $r, $ela, $nlo, $h){
    //Hölzel
    if ($di){
        if ($ela > 1.39634){
            $v['ela'] = $r * ($nlo - $lo0) * (0.322673 + 0.369722 * pow(1 - pow((Abs($ela) - 0.40928) / 1.161517,2),0.5));
        }else{
            $v['ela'] = $r * ($nlo - $lo0) * (0.441013 * (1 + Cos($ela)));
        }
        $v['nlo'] = $ela;
    }else{
        if ($nlo > 1.39634){
            $v['nlo'] = $lo0 + ($ela / (0.322673 + 0.369722 * pow(1 - pow((Abs($nlo) - 0.40928) / 1.161517,2),0.5)));
        }else{
            $v['nlo'] = $lo0 + ($ela / (0.441013 * (1 + Cos($nlo))));
        }
        $v['ela'] = $nlo;
    }
    $v['h']=$h;
    return $v;
}

function epsg9815($di, $Azc, $Yc, $kc, $lac, $loc, $ec, $nc, $a, $e, $ela, $nlo, $h){
/*
'HOTINE Oblique Mercator Variant B
'Parametros: DI - 1=Directa ; 2=Inversa
'            lac - Latitud del centro de la proyeccion
'            loc - Longitud del centro de la proyeccion
'            azc - Azimut de la linea central
'            yc - Angulo entre las grillas sesgada y rectificada
'            kc - Factor de escala sobre la linea central
'            nc - Norte al centro de la proyeccion
'            ec - Este al centro de la proyeccion
'            a - Semieje mayor
'            f - Aplanamiento
'            ela - Este o Latitud
'            nlo - Norte o Longitud
*/
$bb = pow(1 + ((pow($e , 2) * pow(Cos($lac) , 4)) / (1 - pow($e , 2))),0.5);
$aa = $a * $bb * $kc * pow((1 - pow($e , 2)) , 0.5) / (1 - (pow($e , 2) * pow(Sin($lac) , 2)));
$D = $bb * pow((1 - pow($e , 2)) , 0.5) / (Cos($lac) * pow((1 - (pow($e , 2) * pow(Sin($lac) , 2))) , 0.5));
if ($D < 1){
    $d2 = 1;
}else{
    $d2 = pow($D , 2);
}
$y0 = Asin(Sin($Azc) / $D);
$t0 = elipx4_1($e, $lac);
$FF = $D + pow($d2 - 1,0.5) * ($lac < 0 ? -1 : 1);
$z = $FF * pow($t0 , $bb);
$g = ($FF - (1 / $FF)) / 2;
$lo0 = $loc - ((Asin($g * Tan($y0))) / $bb);
if ($Azc === M_PI_2) {
    $uc = $aa * ($loc - $lo0);
}else{
    $uc = ($aa / $bb) * Atan(pow(($d2 - 1) , 0.5) / Cos($Azc)) * ($lac < 0 ? -1 : 1);
}
if ($di) {
    $t = elipx4_1($e, $ela);
    $q = $z / pow($t , $bb);
    $S = ($q - (1 / $q)) / 2;
    $tt = ($q + (1 / $q)) / 2;
    $vvv = Sin($bb * ($nlo - $lo0));
    $UU = (-($vvv * Cos($y0)) + ($S * Sin($y0))) / $tt;  //revisar
    $vv = $aa * Log((1 - $UU) / (1 + $UU)) / (2 * $bb);
    if ($Azc === M_PI_2) {
        if ($nlo === $loc) {
            $u = 0;
        }else{
            $uc = Abs($uc);
            if ($lac < 0) {
                $uc = $uc * -1;
            }
            if ($loc - $nlo < 0) {
                $uc = $uc * -1;
            }
            $u = ($aa * Atan((($S * Cos($y0)) + ($vvv * Sin($y0))) / (Cos($bb * ($nlo - $lo0)))) / $bb) - $uc;
        }
    }else{
        $uc = Abs($uc);
        if ($lac < 0) {
            $uc = $uc * -1;
        }
        $u = ($aa * Atan((($S * Cos($y0)) + ($vvv * Sin($y0))) / (Cos($bb * ($nlo - $lo0)))) / $bb) - $uc;
    }
    $v['ela'] = ($vv * Cos($Yc)) + ($u * Sin($Yc)) + $ec;
    $v['nlo'] = ($u * Cos($Yc)) - ($vv * Sin($Yc)) + $nc;
}else{
    $vp = (($ela - $ec) * Cos($Yc) - (($nlo - $nc) * Sin($Yc)));
    $uc = Abs($uc);
    if ($lac < 0) {
        $uc = $uc * -1;
    }
    $up = (($nlo - $nc) * Cos($Yc)) + (($ela - $ec) * Sin($Yc)) + $uc;
    $qp = pow(exp(1) , (-($bb * $vp / $aa)));
    $Sp = ($qp - (1 / $qp)) / 2;
    $tp = ($qp + (1 / $qp)) / 2;
    $vvp = Sin($bb * $up / $aa);
    $uup = (($vvp * Cos($y0)) + ($Sp * Sin($y0))) / $tp;
    $ttp = pow($z / pow(((1 + $uup) / (1 - $uup)) , 0.5),(1 / $bb)); 
    $lc = elipx3($ttp);
    $v['ela'] = finvlatconformeELcserie($e, $lc);
    $v['nlo'] = $lo0 - (Atan((($Sp * Cos($y0)) - ($vvp * Sin($y0))) / (Cos($bb * $up / $aa))) / $bb);
}
$v['h']=$h;
return $v;
}

function epsg9812($di, $Azc, $Yc, $kc, $lac, $loc, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //HOTINE Oblique Mercator Variant A
    $bb = pow(1 + ((pow($e , 2) * pow(Cos($lac) , 4)) / (1 - pow($e , 2))),0.5);
    $aa = $a * $bb * $kc * pow((1 - pow($e , 2)) , 0.5) / (1 - (pow($e , 2) * pow(Sin($lac) , 2)));
    $D = $bb * pow((1 - pow($e , 2)) , 0.5) / (Cos($lac) * pow((1 - (pow($e , 2) * pow(Sin($lac) , 2))) , 0.5));
    $y0 = Asin(Sin($Azc) / $D);
    $t0 = elipx4_1($e, $lac);
    if ($D < 0){
        $d2 = 1;
    }else{
        $d2 = pow($D , 2);
    }
    $FF = Abs(($D + pow(($d2 - 1) , 0.5)));
    if ($lac < 0){
        $FF = $FF * -1;
    }
    $h = $FF * pow($t0 , $bb);
    $g = ($FF - (1 / $FF)) / 2;
    $lo0 = $loc - (Asin($g * Tan($y0)) / $bb);
    if ($di){
        $t = elipx4_1($e, $ela);
        $q = $h / pow($t , $bb);
        $S = ($q - (1 / $q)) / 2;
        $tt = ($q + (1 / $q)) / 2;
        $vvv = Sin($bb * ($nlo - $lo0));
        $uuu = (-($vvv * Cos($y0)) + ($S * Sin($y0))) / $tt;
        $vv = $aa * Log((1 - $uuu) / (1 + $uuu)) / (2 * $bb);
        $UU = $aa * Atan((($S * Cos($y0)) + ($vvv * Sin($y0))) / (Cos($bb * ($nlo - $lo0)))) / $bb;
        $v['ela'] = ($vv * Cos($Yc)) + ($UU * Sin($Yc)) + $fe;
        $v['nlo'] = ($UU * Cos($Yc)) - ($vv * Sin($Yc)) + $fn;
    }else{
        $vp = (($ela - $fe) * Cos($Yc) - (($nlo - $fn) * Sin($Yc)));
        $up = (($nlo - $fn) * Cos($Yc)) + (($ela - $fe) * Sin($Yc));
        $qp = exp(1) ^ (-($bb * $vp / $aa));
        $Sp = ($qp - (1 / $qp)) / 2;
        $tp = ($qp + (1 / $qp)) / 2;
        $vvp = Sin($bb * $up / $aa);
        $uup = (($vvp * Cos($y0)) + ($Sp * Sin($y0))) / $tp;
        $ttp = pow($h / pow(((1 + $uup) / (1 - $uup)) , 0.5),(1 / $bb));
        $lc = elipx3($ttp);
        $v['ela'] = finvlatconformeELcserie($e, $lc);
        $v['nlo'] = $lo0 - (Atan((($Sp * Cos($y0)) - ($vvp * Sin($y0))) / (Cos($bb * $up / $aa))) / $bb);
    }
    $v['h']=$h;
    return $v;
}

function radius($psi, $a, $b){
    $ret = pow(1 + $a * Cos(2 * $psi) + $b * Cos(4 * $psi),0.5);
    return $ret;
}

function mapping($t, $psimax, $a, $b){
    $psi = $t * $psimax;
    $ret = (2 * $psi + (1 + $a - $b / 2) * Sin(2 * $psi) + (($a + $b) / 2) * Sin(4 * $psi) + ($b / 2) * Sin(6 * $psi)) / $psimax;
    return $ret;
}

function invmapping($psi, $a, $b){
    $ret = Sin($psi) * radius($psi, $a, $b);
    return $ret;
}

function proy094($di, $a, $b, $psimax, $ratio, $ela, $nlo, $h){
    //Hufnagel family
    if ($psimax > 0){
        $m = $psimax * mapping(1, $psimax, $a, $b);
        $c = pow($ratio * Sin($psimax) * pow((1 + $a * Cos(2 * $psimax) + $b * Cos(4 * $psimax)) / (1 + $a + $b),0.5),0.5);
        $k = pow((4 * M_PI) / (2 * $psimax + (1 + $a - $b / 2) * Sin(2 * $psimax) + (($a + $b) / 2) * Sin(4 * $psimax) + ($b / 2) * Sin(6 * $psimax)),0.5);
        if ($di){
            $psi = $ela / M_PI;
            $sy = ($m * Sin($ela)) / $psimax;
            $i = 1;
            while(true){
                $f0 = mapping($psi, $psimax, $a, $b);
                $f1 = mapping($psi + 0.000001, $psimax, $a, $b);
                if ($f0 === $f1){
                    $f1 = $f0 + 0.000001;
                }
                $delta = (0.000001 * ($f0 - $sy)) / ($f0 - $f1);
                $psi = $psi + $delta;
                if ((Abs($delta) < 0.000001) || ($i > 100)){
                    break;
                }
                $i++;
            }
            $psi = $psimax * $psi;
            $Kr = $k * radius($psi, $a, $b);
            $v['ela'] = (($Kr * $c * $nlo) / M_PI) * Cos($psi);
            $v['nlo'] = ($Kr / $c) * Sin($psi);
        }else{
            $psi = 0.0;
            $sy = ($nlo * $c) / $k;
            $i = 1;
            while(true){
                $f0 = invmapping($psi, $a, $b);
                $f1 = invmapping($psi + 0.000001, $a, $b);
                if ($f0 === $f1){
                    $f1 = $f0 + 0.000001;
                }
                $delta = (0.000001 * ($f0 - $sy)) / ($f0 - $f1);
                $psi = $psi + $delta;
                if ((Abs($delta) < 0.000001) || ($i > 100)){
                    break;
                }
                $i++;
            }
            $v['ela'] = Asin(($psimax * mapping($psi / $psimax, $psimax, $a, $b)) / $m);
            $v['nlo'] = ($ela * M_PI) / (Cos($psi) * $k * $c * radius($psi, $a, $b));
        }
    }else{
        $k = pow($ratio / M_PI,0.5);
        if ($di){
            $v['nlo'] = Sin($ela) / $k;
            $v['ela'] = $nlo * $k;
        }else{
            $v['ela'] = Asin($ela * $k);
            $v['nlo'] = $nlo / $k;
        }
    }
    $v['h']=$h;
    return $v;
}

function epsg9833($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Hyperbolic Cassini-Soldner
    $m0 = farcmerEqLat($a, $e, $la0);
    if ($di) {
        $aa = ($nlo - $lo0) * Cos($ela);
        $t = pow(Tan($ela) , 2);
        $c = (pow($e , 2) * pow(Cos($ela) , 2)) / (1 - pow($e , 2));
        $n = fradiocurvaturaverticalAEL($a, $e, $ela);
        $p = fradiocurvaturameridianoAEL($a, $e, $ela);
        $m = farcmerEqLat($a, $e, $ela);
        $x = $m - $m0 + ($n * Tan($ela) * ((pow($aa , 2) / 2) + (((5 - $t + (6 * $c)) * pow($aa , 4)) / 24)));
        $v['ela'] = $fe + ($n * ($aa - ($t * pow($aa , 3) / 6) - (((8 - $t + (8 * $c)) * ($t * pow($aa , 5))) / 120)));
        $v['nlo'] = $fn + $x - (pow($x , 3) / (6 * $p * $n));
    }else{
        $lap = $la0 + (($nlo - $fn) / 315320);
        $n = fradiocurvaturaverticalAEL($a, $e, $lap);
        $p = fradiocurvaturameridianoAEL($a, $e, $lap);
        $qp = pow(($nlo - $fn) , 3) / (6 * $p * $n);
        $q = pow(($nlo - $fn + $qp) , 3) / (6 * $p * $n);
        $e1 = fexentPrima($e);
        $m = $m0 + ($nlo - $fn) + $q;
        $u = flatrecAEM($a, $e, $m);
        $t = pow(Tan($lap) , 2);
        $lap=flatLatRec26($e1,$u);
        $D = ($ela - $fe) / $n;
        $v['ela'] = $lap - (($n * Tan($lap) / $p) * ((pow($D , 2) / 2) - (((1 + (3 * $t)) * pow($D , 4)) / 24)));
        $v['nlo'] = $lo0 + (($D - ($t * pow($D , 3) / 3) + (((1 + (3 * $t)) * ($t * pow($D , 5))) / 15)) / Cos($lap));
    }
    $v['h']=$h;
    return $v;
}

function proy069($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //KAVRAISKY V
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * $r * (1.35439 / 1.50488) * Cos($ela) / Cos($ela / 1.35439));
        $v['nlo'] = $fn + (1.50488 * $r * Sin($ela / 1.35439));
    }else{
        $v['ela'] = Asin(($nlo - $fn) / (1.50488 * $r)) * 1.35439;
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (1.35439 / 1.50488) * Cos($v['ela']) / Cos($v['ela'] / 1.35439)));
    }
    $v['h']=$h;
    return $v;
}

function proy060($di, $n, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
// n = 3^0.5 / 2   Wagner I Kavraisky VI  -   n = 1  Urmayev I
$m = 2 * pow(3 , 1 / 4) / 3;
if ($di){
    $ti = Acos($n * Sin($ela));
    $v['ela'] = $fe + ($r * $m * ($nlo - $lo0) * Cos($ti));
    $v['nlo'] = $fn + ((3 * $r * $ti) / ($m * $n));
}else{
    $ti = (($nlo - $fn) * $m * $n) / (3 * $r);
    $v['ela'] = Asin(Cos($ti) / $n);
    $v['nlo'] = $lo0 + (($ela - $fe) / ($r * $m * Cos($ti)));
}
$v['h']=$h;
return $v;
}

function proy066($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //KAVRAISKY VII
    If ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * $r * pow(3 , 0.5) / 2 * pow((1 - 3 * pow(($ela / M_PI) , 2)) , 0.5));
        $v['nlo'] = $fn + ($r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / $r;
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (pow(3 , 0.5) / 2 * pow((1 - 3 * pow(($v['ela'] / M_PI) , 2)) , 0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy018($di, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Kharchenko-Shabanova
    if ($di){
        $v['ela'] = $r * Cos($la1) * ($nlo - $lo0);
        $v['nlo'] = $r * ((0.99 * $ela) + ((-0.0007879 / 3) * pow($ela , 3)) + ((-5.366 / 5) * pow($ela , 5)));
    }else{
        $v['ela'] = (1 / $r) * ((1.010101 * $nlo) + ((1 / pow($r , 2)) * 0.000273 * pow($nlo , 3)) + ((1 - pow($r , 4)) * 1.139907 * pow($nlo , 5)));
        $v['nlo'] = ($ela / ($r * Cos($la1))) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy019($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Pavlov Polynomial Cilindrical
    if ($di){
        $v['ela'] = $r * ($nlo - $lo0);
        $v['nlo'] = $r * ($ela + ((-0.15306 / 3) * pow($ela , 3)) + ((-0.02673 / 5) * pow($ela , 5)));
    }else{
        $v['ela'] = (1 / $r) * ($nlo + ((1 / pow($r , 2)) * 0.05102 * pow($nlo , 3)) + ((1 / pow($r , 4)) * 0.013155 * pow($nlo , 5)));
        $v['nlo'] = ($ela / $r) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9819($di, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Krovak
    $lof = $nlo - Radianes(-17.66666667);
    $bb = pow(1 + ((pow($e , 2) * pow(Cos($la0) , 4)) / (1 - pow($e , 2))),0.5);
    $aa = ($a * pow((1 - pow($e , 2)) , 0.5)) / (1 - (pow($e , 2) * pow(Sin($la0) , 2)));
    $y0 = Asin(Sin($la0) / $bb);
    $t0 = Tan(M_PI_4 + ($y0 / 2)) * pow(((1 + ($e * Sin($la0))) / (1 - ($e * Sin($la0)))) , ($e * $bb / 2)) / pow(Tan(M_PI_4 + ($la0 / 2)) , $bb);
    $n = Sin($la1);
    $r0 = $kp * $aa / Tan($la1);
    if ($di){
        $UU = 2 * (Atan(($t0 * pow((Tan(($ela / 2) + M_PI_4)) , $bb)) / pow(((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela)))) , ($e * $bb / 2))) - M_PI_4);
        $vv = $bb * ($lo0 - $lof);
        $tt = Asin((Cos($ac) * Sin($UU)) + (Sin($ac) * Cos($UU) * Cos($vv)));
        $dd = Asin((Cos($UU) * Sin($vv)) / Cos($tt));
        $ti = $n * $dd;
        $r = ($r0 * pow(Tan(M_PI_4 + ($la1 / 2)) , $n)) / pow(Tan(($tt / 2) + M_PI_4) , $n);
        $yp = $r * Sin($ti);
        $xp = $r * Cos($ti);
        $v['nlo'] = $fn + $xp;
        $v['ela'] = $fe + $yp;
    }else{
        $yp = $ela - $fe;
        $xp = $nlo - $fn;
        $r = pow(pow($xp , 2) + pow($yp , 2),0.5);
        $ti = Atan2($yp, $xp);
        $dd = $ti / Sin($la1);
        $tt = 2 * (Atan(pow(($r0 / $r) , (1 / $n)) * Tan(M_PI_4 + ($la1 / 2))) - M_PI_4);
        $UU = Asin((Cos($ac) * Sin($tt)) - (Sin($ac) * Cos($tt) * Cos($dd)));
        $vv = Asin((Cos($tt) * Sin($dd)) / Cos($UU));
        $i = 1;
        $phi = $UU;
        while(true){
            $phia = $phi;
            $phi = 2 * (Atan(pow($t0 , (-1 / $bb)) * pow(Tan(($UU / 2) + M_PI_4) , (1 / $bb)) * pow(((1 + ($e * Sin($phia))) / (1 - ($e * Sin($phia)))) , ($e / 2))) - M_PI_4);
            if (Abs($phia - $phi) < 0.000000000001 || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = $lo0 - ($vv / $bb) + Radianes(-17.66666667);
    }
    $v['h']=$h;
    return $v;
}

function epsg1042($di, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Krovak Modified
    $x0 = 1089000;
    $y0 = 654000;
    $c1 = 0.02946529277;
    $c2 = 0.02515965696;
    $c3 = 1.193845912E-07;
    $C4 = -4.668270147E-07;
    $C5 = 9.233980362E-12;
    $c6 = 1.523735715E-12;
    $c7 = 1.696780024E-18;
    $c8 = 4.408314235E-18;
    $C9 = -8.331083518E-24;
    $c10 = -3.689471323E-24;
    if ($di){
        $v = epsg9819(True, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h);
        $xp = $v['nlo'] - $fn;
        $yp = $v['ela'] - $fe;
        $xr = $xp - $x0;
        $Yr = $yp - $y0;
        $dx = $c1 + ($c3 * $xr) - ($C4 * $Yr) - (2 * $c6 * $xr * $Yr) + ($C5 * (pow($xr , 2) - pow($Yr , 2))) + ($c7 * $xr * (pow($xr , 2) - (3 * pow($Yr , 2)))) - ($c8 * $Yr * ((3 * pow($xr , 2)) - pow($Yr , 2))) + (4 * $C9 * $xr * $Yr * (pow($xr , 2) - pow($Yr , 2))) + ($c10 * (pow($xr , 4) + pow($Yr , 4) - (6 * pow($xr , 2) * pow($Yr , 2))));
        $dy = $c2 + ($c3 * $Yr) + ($C4 * $xr) + (2 * $C5 * $xr * $Yr) + ($c6 * (pow($xr , 2) - pow($Yr , 2))) + ($c7 * $xr * (pow($xr , 2) - (3 * pow($Yr , 2)))) + ($c8 * $Yr * ((3 * pow($xr , 2)) - pow($Yr , 2))) - (4 * $C9 * $xr * $Yr * (pow($xr , 2) - pow($Yr , 2))) + ($c10 * (pow($xr , 4) + pow($Yr , 2) - (6 * pow($xr , 2) * pow($Yr , 2))));
        $v['ela'] = $fe + $yp - $dy;
        $v['nlo'] = $fn + $xp - $dx;
    }else{
        $xr = $nlo - $fn - $x0;
        $Yr = $ela - $fe - $y0;
        $dx = $c1 + ($c3 * $xr) - ($C4 * $Yr) - (2 * $c6 * $xr * $Yr) + ($C5 * (pow($xr , 2) - pow($Yr , 2))) + ($c7 * $xr * (pow($xr , 2) - (3 * pow($Yr , 2)))) - ($c8 * $Yr * ((3 * pow($xr , 2)) - pow($Yr , 2))) + (4 * $C9 * $xr * $Yr * (pow($xr , 2) - pow($Yr , 2))) + ($c10 * (pow($xr , 4) + pow($Yr , 4) - (6 * pow($xr , 2) * pow($Yr , 2))));
        $dy = $c2 + ($c3 * $Yr) + ($C4 * $xr) + (2 * $C5 * $xr * $Yr) + ($c6 * (pow($xr , 2) - pow($Yr , 2))) + ($c7 * $xr * (pow($xr , 2) - (3 * pow($Yr , 2)))) + ($c8 * $Yr * ((3 * pow($xr , 2)) - pow($Yr , 2))) - (4 * $C9 * $xr * $Yr * (pow($xr , 2) - pow($Yr , 2))) + ($c10 * (pow($xr , 4) + pow($Yr , 2) - (6 * pow($xr , 2) * pow($Yr , 2))));
        $xp = $nlo + $dx;
        $yp = $ela + $dy;
        $v = epsg9819(False, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $yp, $xp);
    }
    $v['h']=$h;
    return $v;
}

function epsg1043($di, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Krovak Modified North Orientated
    if ($di){
        $v = epsg1042(true, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h);
        $v['ela'] = -$v['ela'];
        $v['nlo'] = -$v['nlo'];
    }else{
        $v = epsg1042(False,  $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, -$ela, -$nlo, $h);
    }
    $v['h']=$h;
    return $v;
}

function epsg1041($di, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Krovak North Orientated
    if ($di){
        $v = epsg9819(True, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h);
            $v['ela'] = -$v['ela'];
            $v['nlo'] = -$v['nlo'];
    }else{
        $v = epsg9819(False, $la1, $ac, $kp, $la0, $lo0, $fe, $fn, $a, $e, -$ela, -$nlo);
    }
    $v['h']=$h;
    return $v;
}

function epsg9813($di, $Azc, $kc, $lac, $loc, $ec, $nc, $a, $e, $ela, $nlo, $h){
//LABORDE Oblique Mercator
$bb = pow(1 + ((pow($e , 2) * pow(Cos($lac) , 4)) / (1 - pow($e , 2))),0.5);
$tc = elipx4($e, $lac);
$gr = (1 - Cos(2 * $Azc)) / 12;
$gi = (Sin(2 * $Azc)) / 12;
$g = new complejo($gr, $gi);
$r = $a * $kc * (pow((1 - pow($e , 2)) , 0.5) / (1 - (pow($e , 2) * pow(Sin($lac) , 2))));
$las = Asin(Sin($lac) / $bb);
$c = Log(Tan(M_PI_4 + ($las / 2))) - ($bb * Log($tc));
if ($di){
    $l = $bb * ($nlo - $loc);
    $t = elipx4($e, $ela);
    $q = $c + ($bb * Log($t));
    $p = elipx3(pow(exp(1) , $q)) * -1;
    $u = (Cos($p) * Cos($l) * Cos($las)) + (Sin($p) * Sin($las));
    $vv = (Cos($p) * Cos($l) * Sin($las)) - (Sin($p) * Cos($las));
    $w = Cos($p) * Sin($l);
    $D = pow((pow($u , 2) + pow($vv , 2)) , 0.5);
    if ($D === 0){
        $lp = 0;
        $pp = M_PI_2;
        if ($w < 0){
            $pp = $pp * -1;
        }
    }else{
        $lp = 2 * Atan($vv / ($u + $D));
        $pp = Atan($w / $D);
    }
    $hr = -$lp;
    $hi = Log(Tan(M_PI_4 + ($pp / 2)));
    $h = new complejo($hr, $hi);
    $h3 = ipow($h,3);
    $gh3 = iproduct($g, $h3);
    $hgh3 = isuma($h, $gh3);
    $imaj = $hgh3->imaginario;
    $real = $hgh3->real;
    $v['ela'] = $ec + ($r * $imaj);
    $v['nlo'] = $nc + ($r * $real);
}else{
    $h0r = ($nlo - $nc) / $r;
    $h0i = ($ela - $ec) / $r;
    $h0 = new complejo($h0r, $h0i);
    $c1=ipow($h0, 3);
    $c2=iproduct($g, $c1);
    $c3=isuma($h0, $c2);
    $h1 = idiv($h0, $c3);
    $indi = 1;
    while(true){
        $c1 = iproduct($g,ipow($h1,3));
        $c2 = iproduct($g,ipow($h1,2));
        $c3 = iproductesc(2,$c1);    
        $c4 = iproductesc(3,$c2);
        $c5 = isuma($h0, $c3);
        $c6 = isumaesc(1,$c4);
        $hk = idiv($c5, $c6);
        $c7 = iresta($h0, iresta($hk, iproduct($g, ipow($hk, 3))));
        $real = Abs($c7->real);
        if ($real < 0.000000000001 || $indi === 500){
            break;
        }
        $h1 = $hk;
        $indi++;
    }
    $lp = $hk->real * -1;
    $pp = elipx3(pow(exp(1) , $hk->imaginario)) * -1;
    $up = (Cos($pp) * Cos($lp) * Cos($las)) + (Cos($pp) * Sin($lp) * Sin($las));
    $vv = Sin($pp);
    $w = (Cos($pp) * Cos($lp) * Sin($las)) - (Cos($pp) * Sin($lp) * Cos($las));
    $D = pow(pow($up , 2) + pow($vv , 2),0.5);
    if ($D === 0){
        $l = 0;
        $p = M_PI_2;
        if ($w < 0){
            $p = $p * -1;
        }
    }else{
        $l = 2 * Atan($vv / ($up + $D));
        $p = Atan($w / $D);
    }
    $q = (Log(Tan(M_PI_4 + ($p / 2))) - $c) / $bb;
    $la1 = elipx3(pow(exp(1) , $q)) * -1;
    $indi = 1;
    while(true){
        $lak = (2 * Atan(pow(((1 + ($e * Sin($la1))) / (1 - ($e * Sin($la1)))) , ($e / 2)) * pow(exp(1) , $q))) - M_PI_2;
        if (Abs($lak - $la1) < 0.000000000001 || $indi === 500) {
            break;
        }
        $la1 = $lak;
        $indi++;
    }
    $v['ela'] = $lak;
    $v['nlo'] = $loc + ($l / $bb);
}
$v['h']=$h;
return $v;
}

function proy108($di, $L1, $L2, $L3, $L4, $L5, $L6, $L7, $L8, $L9, $L10, $ela, $nlo, $h){
    //Lambert 27
    If ($di){
        $lagms = GradGMS(Grados($ela));
        $lam = $lagms[0] * 60 + $lagms[1];
        $las = $lagms[2];
        $logms = GradGMS(Grados($nlo));
        $los = $logms[0] * 3600 + $logms[1] * 60 + $logms[2];
        $S = 101.2794065 * ($L7  - (60 * $lam) - $las + (1052.893882 - (4.483344 - 0.02352 * pow(Cos($ela) , 2)) * pow(Cos($ela) , 2)) * Sin($ela) * Cos($ela));
        $r = $L3 + ($S * $L5 * (1 + (pow($S / pow(10 , 8),2) * ($L8 - ($S / pow(10 , 8)) * $L9 + pow($S / pow(10 , 8),2) * $L10))));
        $ti = $L6 * ($L2 - $los);
        $Tir = Radianes($ti / 3600);
        $v['ela'] = $L1 + $r * Sin($Tir);
        $v['nlo'] = $L4 - $r + (2 * $r * pow(Sin($Tir / 2) , 2));
    }else{
        $ti = Atan(($ela - $L1) / ($L4 - $nlo));
        $tis = Grados($ti) * 3600;
        $los = $L2 - ($tis / $L6);
        $r = ($L4 - $nlo) / Cos($ti);
        $s1 = ($L4 - $L3 - $nlo + (2 * $r * pow(Sin($ti / 2) , 2))) / $L5;
        $s2 = $s1 / (1 + pow($s1 / pow(10 , 8),2) * $L8 - pow($s1 / pow(10 , 8),3) * $L9 + pow($s1 / pow(10 , 8),4) * $L10);
        $s3 = $s1 / (1 + pow($s2 / pow(10 , 8),2) * $L8 - pow($s2 / pow(10 , 8),3) * $L9 + pow($s2 / pow(10 , 8),4)* $L10);
        $S = $s1 / (1 + pow($s3 / pow(10 , 8),2) * $L8 - pow($s3 / pow(10 , 8),3) * $L9 + pow($s3 / pow(10 , 8),4) * $L10);
        $w = ($L7 - ($S * 0.009873675553))/3600;
        $wr = Radianes($w);
        $phi = ($w * 3600) + (1047.54671 + (6.19276 + 0.050912 * pow(Cos($wr) , 2)) * pow(Cos($wr) , 2)) * Sin($wr) * Cos($wr);
        $v['ela'] = Radianes($phi / 3600);
        $v['nlo'] = Radianes($los / 3600);
    }
    $v['h']=$h;
    return $v;
}

function proy151($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Lambert Azimuthal Equal Area Spherical
    if ($di){
        $k = pow(2 / (1 + Sin($la0) * Sin($ela) + Cos($la0) * Cos($ela) * Cos($nlo - $lo0)),0.5);
        $v['ela'] = $r * $k * Cos($ela) * Sin($nlo - $lo0) + $fe;
        $v['nlo'] = $r * $k * (Cos($la0) * Sin($ela) - Sin($la0) * Cos($ela) * Cos($nlo - $lo0)) + $fn;
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $c = 2 * Asin($p / (2 * $r));
        if ($p === 0){
            $v['ela'] = $la0;
            $v['nlo'] = $lo0;
        }else{
            $D = $p * Cos($la0) * Cos($c) - $y * Sin($la0) * Sin($c);
            $v['ela'] = Asin((Cos($c) * Sin($la0)) + (($y * Sin($c) * Cos($la0)) / $p));
            $v['nlo'] = $lo0 + Atan($x * Sin($c) / $D) + ($D < 0 ? M_PI : 0);
        }
    }
    $v['h']=$h;
    return $v;
}

function proy107($di, $k0, $la1, $la2, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Lambert Conic Conformal (2SP) - Lambert Tangent (Spherical)
    if ($la1 === $la2){
        $n = Sin($la1);
    }else{
        $n = Log(Cos($la1) / Cos($la2)) / Log(Tan(M_PI_4 + ($la2 / 2)) / Tan(M_PI_4 + ($la1 / 2)));
    }
    $f = Cos($la1) * pow(Tan(M_PI_4 + ($la1 / 2)) , $n) / $n;
    $p0 = ($r * $f * $k0) / pow(Tan(M_PI_4 + ($la0 / 2)),$n);
    if ($di){
        $p = ($r * $f * $k0) / pow(Tan(M_PI_4 + ($ela / 2)),$n);
        $ti = $n * ($nlo - $lo0);
        $v['ela'] = $fe + ($p * Sin($ti));
        $v['nlo'] = $fn + $p0 - ($p * Cos($ti));
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($p0 - $y,2),0.5);
        if ($n < 0) {
            $p = $p * -1;
            $y = $y * -1;
            $x = $x * -1;
        }
        $ti = Atan($x / ($p0 - $y));
        if ($p === 0){
            $v['ela'] = M_PI_2;
            if ($n < 0){
                $v['ela'] = $v['ela'] * -1;
            }
        }else{
            $v['ela'] = 2 * Atan(pow(($r * $f * $k0) / $p,(1 / $n))) - M_PI_2;
        }
        $v['nlo'] = ($ti / $n) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9817($di, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Lambert Conic Near Conformal
    $p0 = fradiocurvaturameridianoAEL($a, $e, $la0);
    $v0 = fradiocurvaturaverticalAEL($a, $e, $la0);
    $aa = 1 / (6 * $p0 * $v0);
    $r0 = ($k0 * $v0) / Tan($la0);
    $b = fsemimenorAE($a,$e);
    $n = fnAB($a, $b);
    $Ap = $a * (1 - $n + (5 * (pow($n , 2) - pow($n , 3)) / 4) + (81 * (pow($n , 4) - pow($n , 5)) / 64)) * M_PI / 180;
    $Bp = 3 * $a * ($n - pow($n , 2) + (7 * (pow($n , 3) - pow($n , 4)) / 8) + (55 * pow($n , 5) / 64)) / 2;
    $cp = 15 * $a * (pow($n , 2) - pow($n , 3) + (3 * (pow($n , 4) - pow($n , 5)) / 4)) / 16;
    $dp = 35 * $a * (pow($n , 3) - pow($n , 4) + (11 * pow($n , 5) / 16)) / 48;
    $Ep = 315 * $a * (pow($n , 4) - pow($n , 5)) / 512;
    $Lag = Grados($la0);
    $S0 = ($Ap * $Lag) - ($Bp * Sin(2 * $la0)) + ($cp * Sin(4 * $la0)) - ($dp * Sin(6 * $la0)) + ($Ep * Sin(8 * $la0));
    if ($di){
        $elag = Grados($ela);
        $S = ($Ap * $elag) - ($Bp * Sin(2 * $ela)) + ($cp * Sin(4 * $ela)) - ($dp * Sin(6 * $ela)) + ($Ep * Sin(8 * $ela));
        $m = $S - $S0;
        $MM = $k0 * ($m + $aa * pow($m , 3));
        $Ms = $MM / (($elag - $Lag) * 3600);
        $ti = ($nlo - $lo0) * Sin($la0);
        $r = $r0 - $MM;
        $v['ela'] = $fe + $r * Sin($ti);
        $v['nlo'] = $fn + $MM + $r * Sin($ti) * Tan($ti / 2);
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $ti = Atan($x / ($r0 - $y));
        $r = $x / Sin($ti);
        $MM = $r - $r0;
        if ($MM < 0){
            $MM = $MM * (-1);
        }
        $i = 1;
        $m = $MM;
        while(true){
            $ma = $m;
            $m = $ma - (($MM - ($k0 * $ma) - ($k0 * $aa * pow($ma , 3))) / (-$k0 - (3 * $k0 * $aa * pow($ma , 2))));
            if (Abs($ma - $m) < 0.000000000001 || $i > 300) {
                break;
            }
            $i++;
        }
        $phi = $la0 + $m / $Ap * (M_PI / 180);
        $i = 1;
        while(true){
            $phia = $phi;
            $phi = $phia + ($m + $S0 - (($Ap * $phia * (180 / M_PI)) - ($Bp * Sin(2 * $phia)) + ($cp * Sin(4 * $phia)) - ($dp * Sin(6 * $phia)) + ($Ep * Sin(8 * $phia)))) / $Ap * (M_PI / 180);
            if (Abs($phia - $phi) < 0.000000000001 || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = $lo0 + ($ti / Sin($la0));
    }
    $v['h']=$h;
    return $v;
}

function proy181($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
//Larrivèe
if ($di) {
    $v['ela'] = $r * (($nlo - $lo0) * (1 + pow((Cos($ela)) , 0.5)) / 2) + $fe;
    $v['nlo'] = $r * $ela / (Cos($ela / 2) * Cos(($nlo - $lo0) / 6)) + $fn;
}else{
    $y = $ela;
    $x = $nlo;
    $la = 0.0;
    $lo = 0.0;
    $err2 = 0.0;
    $dla = 0.0;
    $dlo = 0.0;
    $i = 0.0;
    while(true){
        $p = proy181(True, $lo0, $fe, $fn, $r, $la, $lo);
        $tx = $p['nlo'] - $x;
        $ty = $p['ela'] - $y;
        $h = pow($tx , 2) + pow($ty , 2);
        if ($h > $err2) {
            $dla = $dla / 2;
            $dlo = $dlo / 2;
            $la = $la - $dla;
            $lo = $lo - $dlo;
        }
        $err2 = $h;
        $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
        $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
        $rla = proy181(True, $lo0, $fe, $fn, $r, $la + $lae, $lo);
        $rlo = proy181(True, $lo0, $fe, $fn, $r, $la, $lo + $loe);
        $dyla = ($rla['ela'] - $p['ela']) / $lae;
        $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
        $dylo = ($rlo['ela'] - $p['ela']) / $loe;
        $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
        $D = $dylo * $dxla - $dyla * $dxlo;
        if ($D){
            $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
        }else{
            $t=1.0;
        }
        $dla = ($ty * $dxlo - $tx * $dylo) * $t;
        $dlo = ($tx * $dyla - $ty * $dxla) * $t;
        $la = $la + $dla;
        $lo = $lo + $dlo;
        if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
            break;
        }
        $i++;
    }
    $v['ela'] = $la;
    $v['nlo'] = $lo;
}
$v['h']=$h;
return $v;
}

function proy120($di, $a, $b, $c, $d, $e, $f, $g, $h, $i, $j, $ela, $nlo, $heli){
    //Laskowski Tri Optimal
    If ($di){
        $v['ela'] = $nlo * ($a + pow($ela , 2) * ($b + $c * pow($nlo , 2) + $d * pow($ela , 2)));
        $v['nlo'] = $ela * ($e + pow($nlo , 2) * ($f + $g * pow($ela , 2) + $h * pow($nlo , 2)) + pow($ela , 2) * ($i + $j * pow($ela , 2)));
    }else{
        $lat = $nlo / 2;
        $lon = M_PI * ($ela < 0 ? -1 : 1);
        $ii = 1;
        while(true){
            $fx = $lon * ($a + pow($lat , 2) * ($b + $c * pow($lon , 2) + $d * pow($lat , 2))) - $ela;
            $fy = $lat * ($e + pow($lon , 2) * ($f + $g * pow($lat , 2) + $h * pow($lon , 2)) + pow($lat , 2) * ($i + $j * pow($lat , 2))) - $nlo;
            $t1 = $a - pow($lat , 2) * (-$b + 3 * pow($lon , 2) * (-$c) + pow($lat , 2) * (-$d));
            $t2 = -$lon * $lat * (2 * (-$b) + 4 * (-$d) * pow($lat , 2) + 2 * (-$c) * pow($lon , 2));
            $t3 = $lon * $lat * (2 * $f + 4 * $h * pow($lon , 2) + 2 * $g * pow($lat , 2));
            $t4 = $e + pow($lon , 2) * ($f + $h * pow($lon , 2)) + pow($lat , 2) * (3 * ($i + $g * pow($lon , 2)) + 5 * $j * pow($lat , 2));
            $dd = $t2 * $t3 - $t4 * $t1;
            $dlat = ($fx * $t3 - $fy * $t1) / $dd;
            $dlon = ($fy * $t2 - $fx * $t4) / $dd;
            $lat = $lat - $dlat;
            $lon = $lon - $dlon;
            if ((Abs($dlat - $lat) < 0.00000000001 && Abs($dlon - $lon) < 0.000000000001) || $ii > 300){
                break;
            }
            $ii++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$heli;
    return $v;
}

function proy164($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Littrow
    if ($di){
        $v['ela'] = $r * Cos($nlo - $lo0) * Tan($ela) + $fe;
        $v['nlo'] = $r * (Sin($nlo - $lo0) / Cos($ela)) + $fn;
    }else{
        $x = ($nlo - $fn) / $r;
        $y = ($ela - $fe) / $r;
        if ($x === 0){
            $c = 1 / pow(pow($y , 2) + 1,0.5);
        }else{
            $c = pow(0.5 , 0.5) * pow((pow($x , 2) + pow($y , 2) + 1 - pow(pow(pow($x , 2) + pow($y , 2) + 1,2)  - 4 * pow($x , 2),0.5)) / pow($x , 2),0.5);
        }
        $v['ela'] = Acos($c) * ($y < 0 ? -1 : 1);
        $v['nlo'] = $lo0 + Asin($x * $c);
    }
    $v['h']=$h;
    return $v;
}

function proy133($di, $ela, $nlo, $h) {
    //Maurer
    if ($di){
        $v['ela'] = $nlo * ((M_PI - 2 * $ela) / M_PI);
        $v['nlo'] = $ela;
    }else{
        $v['ela'] = $nlo;
        $v['nlo'] = $ela / ((M_PI - 2 * $v['ela']) / M_PI);
    }
    $v['h']=$h;
    return $v;
}

function proy191($di, $a, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Mayr-Tobler
    if ($di){
        $b = 1 - $a;
        $v['ela'] = $r * ($nlo - $lo0) * pow(Cos($b * $ela) , $b) + $fe;
        $k = $ela / 10;
        $S = 0;
        for ($i = 0; $i <= 10; $i++) {
            $phi = $i * $k;
            $f = pow(Cos($phi) , $a);
            if ($i > 0 && $i < 10) {
                if ($i % 2 === 0){
                    $f = $f * 2;
                }else{
                    $f = $f * 4;
                }
            }
            $S = $S + $f;
        }
        $v['nlo'] = $r * ($k / 3) * $S + $fn;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy191(True, $a, $lo0, $fe, $fn, $r, $la, $lo);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy191(True, $a, $lo0, $fe, $fn, $r, $la + $lae, $lo);
            $rlo = proy191(True, $a, $lo0, $fe, $fn, $r, $la, $lo + $loe);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy038($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //McBryde-Thomas Flat-Polar Sinusoidal
    if ($di){
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = (0.45503 * Sin($t0 / 1.36509)) + Sin($t0) - (1.41546 * Sin($ela));
            $dtp = ((0.45503 / 1.36509) * Cos($t0 / 1.36509)) + Cos($t0);
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i === 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + (0.22248 * $r * ($nlo - $lo0) * (1 + ((3 * Cos($ti)) / Cos($ti / 1.36509))));
        $v['nlo'] = $fn + (1.44492 * $r * Sin($ti / 1.36509));
    }else{
        $ti = 1.36509 * Asin(($nlo - $fn) / (1.44492 * $r));
        $v['ela'] = Asin(((0.45503 * Sin($ti / 1.36509)) + Sin($ti)) / 1.41546);
        $v['nlo'] = $lo0 + (($ela - $fe) / (0.22248 * $r * (1 + ((3 * Cos($ti)) / Cos($ti / 1.36509)))));
    }
    $v['h']=$h;
    return $v;
}

function proy034($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //McBryde-Thomas I - Sine Series
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (1.36509 / 1.48875) * Cos($ela) / Cos($ela / 1.36509));
        $v['nlo'] = $fn + (1.48875 * $r * Sin($ela / 1.36509));
    }else{
        $v['ela'] = Asin(($nlo - $fn) / (1.48875 * $r)) * 1.36509;
        $v['nlo'] = $lo0 + ((($ela - $fe) * Cos($v['ela'] / 1.36509)) / ((1.36509 / 1.48875) * $r * Cos($v['ela'])));
    }
    $v['h']=$h;
    return $v;
}

function epsg9805($di, $la1, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    // MERCATOR 9805 - 9804 - 1044
    // la1 - Paralelo de referencia 1, el segundo paralelo es -la1
    if($k0===0){
        $k0 = elipx5($e, Abs($la1));
    }else{
        $la1 = elipx7($k0,$e);
    }
    $li0=flatisometricaElat($e,$la0);
    if ($di){
        $li = flatisometricaElat($e, $ela);
        $v['ela'] = $fe + ($a * $k0 * ($nlo - $lo0));
        $v['nlo'] = $fn + ($a * $k0 * $li) + ($a * $k0 * $li0);
    }else{
        $m = $a * $k0 * $li0;
        $nlo = $nlo + $m;
        $lc = elipx3(pow(exp(1) ,($fn - $nlo) / ($a * $k0)));
        $v['ela'] = finvlatconformeELcserie($e, $lc);
        $v['nlo'] = (($ela - $fe) / ($a * $k0)) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function epsg1026($di, $la0, $lo0, $fe, $fn, $r, $a, $e, $ela, $nlo, $h){
    //MERCATOR ESFERICA
    if ($a !== 0){
        if (!$r){
            $r = fradioesferaconformeAEL($a, $e, $la0);
        }
    }else{
        if (!$r){
            $r = 1;
        }
    }
    if ($di){
        $v['ela'] = $fe + ($r*($nlo-$lo0));
        $v['nlo'] = $fn + ($r * Log(Tan(M_PI_4 + ($ela / 2))));
    }else{
        $D = ($fn - $nlo) / $r;
        $v['ela'] = M_PI_2 - (2 * Atan(pow(exp(1) , $D)));
        $v['nlo'] = $lo0 + (($ela - $fe) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy021($di, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //SINUSOIDAL
    $m = farcmerEqLat($a, $e, $ela);
    if ($di){
        $v['ela'] = $fe + $a * ($nlo - $lo0) * Cos($ela) / pow(1 - pow($e , 2) * pow(Sin($ela) , 2) , 0.5);
        $v['nlo'] = $fn + $m;
    }else{
        $e1 = fexentPrima($e);
        $m = $nlo - $fn;
        $u = flatrecAEM($a, $e, $m);
        $v['ela'] = flatLatRec26($e1, $u);
        $v['nlo'] = $lo0 + (($ela - $fe) * pow((1 - (pow($e , 2) * pow(Sin($v['ela']) , 2))) , 0.5)) / ($a * Cos($v['ela']));
    }
    $v['h']=$h;
    return $v;
}

function epsg9832($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Modified Azhimutal equidistant
    //Micronesia Form Elipsoidal Oblique Azhimutal equidistant
    $u1 = fradiocurvaturaverticalAEL($a, $e, $la0);
    if ($di){
        $u = fradiocurvaturaverticalAEL($a, $e, $ela);
        $t = elipx9($a, $e, $ela, $la0);
        $az = Atan(Sin($nlo - $lo0) / (Cos($la0) * Tan($t) - Sin($la0) * Cos($nlo - $lo0)));
        if ($az === 0) {
            $S = Asin(Cos($la0) * Sin($t) - Sin($la0) * Cos($t)) * (Cos($az) < 0 ? -1 : 1);
        }else{
            $S = Asin(Sin($nlo - $lo0) * Cos($t) / Sin($az));
        }
        $g = $e * Sin($la0) / pow(1 - pow($e , 2),0.5);
        $h = $e * Cos($la0) * Cos($az) / pow(1 - pow($e , 2),0.5);
        $c = $u1 * $S * ((1 - ((pow($S , 2) * pow($h , 2) * (1 - pow($h , 2))) / 6)) + ((pow($S , 3) / 8) * $g * $h * (1 - (2 * pow($h , 2)))) + ((pow($S , 4) / 120) * ((pow($h , 2) * (4 - (7 * pow($h , 2)))) - (3 * pow($g , 2) * (1 - (7 * pow($h , 2)))))) - ((pow($S , 5) / 48) * $g * $h));
        $v['ela'] = $c * Sin($az) + $fe;
        $v['nlo'] = $c * Cos($az) + $fn;
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $c = pow(pow($x , 2) + pow($y , 2),0.5);
        $az = Atan($x / $y) + ($y < 0 ? M_PI : 0);
        $aa = -pow($e , 2) * pow(Cos($la0) , 2) * pow(Cos($az) , 2) / (1 - pow($e , 2));
        $bb = 3 * pow($e , 2) * (1 - $aa) * Sin($la0) * Cos($la0) * Cos($az) / (1 - pow($e , 2));
        $dd = $c / $u1;
        $EE = $dd - ($aa * (1 + $aa) * pow($dd , 3) / 6) - ($bb * (1 + (3 * $aa)) * pow($dd , 4) / 24);
        $FF = 1 - ($aa * pow($EE , 2) / 2) - ($bb * pow($EE , 3) / 6);
        $t = Asin(Sin($la0) * Cos($EE) + Cos($la0) * Sin($EE) * Cos($az));
        $v['ela'] = Atan((1 - pow($e , 2) * $FF * Sin($la0) / Sin($t)) * Tan($t) / (1 - pow($e , 2)));
        $v['nlo'] = $lo0 + Asin(Sin($az) * Sin($EE) / Cos($t));
    }
    $v['h']=$h;
    return $v;
}

function proy089($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Millers Perspective Compromise
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $fn + $r * (Sin($ela / 2) + Tan($ela / 2));
    }else{
        $lat = 0;
        while(true){
            $lata = $lat;
            $lat = 2 * Atan((($nlo - $fn) / $r) - Sin($lata / 2));
            if ((Abs($lata - $lat) < 0.000000000001) || ($i > 500)){
                break;
            }
            $lata = $lat;
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lo0 + (($ela - $fe) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy160($di, $cadA, $cadB, $la0, $lo0, $r, $ela, $nlo, $h){
    //Modified Stereographics Conformal - Modified azimuthal conformal
    $ai = explode(",", $cadA);
    $bi = explode(",", $cadB);
    $m = count($ai)-1;
    if ($di){
        $k = 2 / (1 + Sin($la0) * Sin($ela) + Cos($la0) * Cos($ela) * Cos($nlo - $lo0));
        $x = $k * Cos($ela) * Sin($nlo - $lo0);
        $y = $k * (Cos($la0) * Sin($ela) - Sin($la0) * Cos($ela) * Cos($nlo - $lo0));
        $xy = new complejo($x, $y);
        $js=new complejo(0,0);
        for ($i = 0; $i <= $m; $i++) {
            $ab = new complejo($ai[$i], $bi[$i]);
            $j = iproduct($ab, ipow($xy, $i+1));
            $js = isuma($js, $j);
        }
        $xy = iproductesc($r, $js);
        $v['ela'] = $xy->real;
        $v['nlo'] = $xy->imaginario;
    }else{
        $x = $ela / $r;
        $y = $nlo / $r;
        $xy = new complejo($x, $y);
        $ind = 1;
        while(true){
            $xa = $xy->real;
            $js = new complejo(0, 0);
            for ($i = 0; $i <= $m; $i++) {
                $ab = new complejo($ai[$i], $bi[$i]);
                $j = iproduct($ab, ipow($xy, $i+1));
                $js = isuma($js, $j);
            }
            $en = new complejo($ela, $nlo);
            $div=idivesc($r , $en);
            $f = iresta($js, $div);
            $fp = new complejo(0, 0);
            for ($i = 0; $i <= $m; $i++) {
                $ab = new complejo($ai[$i], $bi[$i]);
                $iab = iproductesc($i+1,$ab);
                $j = iproduct($iab, ipow($xy, $i));
                $fp = isuma($fp, $j);
            }
            $j = iproductesc(-1, $f);
            $xy = isuma($xy, idiv($j, $fp));
            if (abs($xa - $xy->real) < 0.000000000001 || $ind > 300){
                break;
            }
            $ind++;
        }
        $x = $xy->real;
        $y = $xy->imaginario;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $c = 2 * Atan($p / 2);
        $v['ela'] = Asin(Cos($c) * Sin($la0) + ($y * Sin($c) * Cos($la0) / $p));
        $v['nlo'] = $lo0 + Atan(($x * Sin($c)) / ($p * Cos($la0) * Cos($c) - $y * Sin($la0) * Sin($c)));
    }
    $v['h']=$h;
    return $v;
}

function proy118($tipo, $di, $la1, $la2, $k0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Murdoch  tipos 1,2 o 3  -  Vitkovskiy I  tipo 4
    $t1 = ($la2 + $la1) / 2;
    $t2 = ($la2 - $la1) / 2;
    switch ($tipo){
        Case 1:
            $pc = (Sin($t2) / ($t2 * Tan($t1))) + $t1;
            $p0 = $r * ($pc - $la1);
            $n = Sin($t1);
            break;
        Case 2:
            $CS = pow(Cos($t2),0.5);
            $pc = $CS / Tan($t1);
            $p0 = $r * ($pc - $la1);
            $n = $CS * Sin($t1);
            break;
        Case 3:
            $pc = ($t2 / (Tan($t1) * Tan($t2))) + $t1;
            $p0 = $r * ($pc - $la1);
            $n = (Sin($t1) * Sin($t2) * Tan($t2)) / pow($t2 , 2);
            break;
        Case 4:
            $CS = Tan($t2);
            $pc = ($t2 / ($CS * Tan($t1))) + $t1;
            $p0 = $r * ($pc - $la1);
            $n = $CS * Sin($t1) / $t2;
    }
    if ($di){
        switch ($tipo){
            Case 1:
                $p = $r * ($pc - $ela);
                break;
            Case 2:
                $p = $r * ($pc + Tan($t1 - $ela));
                break;
            Case 3:
                $p = $r * ($pc - $ela);
                break;
            Case 4:
                $p = $r * ($pc - $ela);
        }
        $ti = $n * ($nlo - $lo0);
        $v['ela'] = $fe + $k0 * $p * Sin($ti);
        $v['nlo'] = $fn + $k0 * ($p0 - $p * Cos($ti));
    }else{
        $x = $ela - $fe;
        $y = $p0 - $nlo + $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        if ($n < 0) {
            $x = -$x;
            $y = -$y;
            $p = -$p;
        }
        $ti = Atan($x / $y);
        switch ($tipo) {
            Case 1:
                $v['ela'] = $pc - ($p / $r);
                break;
            Case 2:
                $v['ela'] = $t1 - Atan(($p / $r) - $pc);
                break;
            Case 3:
                $v['ela'] = $pc - ($p / $r);
            Case 4:
                $v['ela'] = $pc - ($p / $r);
        }
        $v['nlo'] = ($ti / $n) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy017($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //MILLER CYLINDRICAL PROJECTION
    If ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $fn + (($r / 1.6) * Log((1 + Sin(0.8 * $ela)) / (1 - Sin(0.8 * $ela))));
    }else{
        $ex=0.8 * ($nlo - $fn) / $r;
        $t = pow(exp(1) , $ex );
        $v['ela'] = 2.5 * Atan($t) - (5 * M_PI / 8);
        $v['nlo'] = $lo0 + (($ela - $fe) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy113($di, $la1, $la2, $lo1, $lo2, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Modified Polyconic For The International Map Of The World
    if ($la1 !== 0 || $la2 !== 0){
        $r1 = fradiocurvaturaverticalAEL($a, $e, $la1) * (1 / Tan($la1));
        $r2 = fradiocurvaturaverticalAEL($a, $e, $la2) * (1 / Tan($la2));
        $f1 = ($lo1 - $lo0) * Sin($la1);
        $f2 = ($lo1 - $lo0) * Sin($la2);
        $X1 = $r1 * Sin($f1);
        $X2 = $r2 * Sin($f2);
        $Y1 = $r1 * (1 - Cos($f1));
        $t2 = $r2 * (1 - Cos($f2));
    }else{
        $X1 = $a * ($lo1 - $lo0);
        $X2 = $a * ($lo1 - $lo0);
        $Y1 = 0;
        $t2 = 0;
    }
    $m1 = farcmerEqLat($a, $e, $la1);
    $M2 = farcmerEqLat($a, $e, $la2);
    $Y2 = pow((pow(($M2 - $m1) , 2) - pow(($X2 - $X1) , 2)) , 0.5) + $Y1;
    $c2 = $Y2 - $t2;
    $p = (($M2 * $Y1) - ($m1 * $Y2)) / ($M2 - $m1);
    $q = ($Y2 - $Y1) / ($M2 - $m1);
    $pp = (($M2 * $X1) - ($m1 * $X2)) / ($M2 - $m1);
    $QQ = ($X2 - $X1) / ($M2 - $m1);
    //Calculos
    if ($di){
        $m = farcmerEqLat($a, $e, $ela);
        $r = fradiocurvaturaverticalAEL($a, $e, $ela) * (1 / Tan($ela));
        $xa = $pp + ($QQ * $m);
        $Ya = $p + ($q * $m);
        if ($ela > 0){
            $c = $Ya - $r + pow(pow($r , 2) - pow($xa , 2),0.5);
        }else if ($ela < 0){
            $c = $Ya - $r - pow(pow($r , 2) - pow($xa , 2),0.5);
        }else{
            $c = 0;
        }
        if ($la2 === 0){
            $xB = $a * ($nlo - $lo0);
            $yB = $c2;
        }else{
            $xB = $r2 * Sin(($nlo - $lo0) * Sin($la2));
            $yB = $c2 + $r2 * (1 - Cos(($nlo - $lo0) * Sin($la2)));
        }
        if ($la1 === 0){
            $Xc = $a * ($nlo - $lo0);
            $Yc = 0;
        }else{
            $Xc = $r1 * Sin(($nlo - $lo0) * Sin($la1));
            $Yc = $r1 * (1 - Cos(($nlo - $lo0) * Sin($la1)));
        }
        $D = ($xB - $Xc) / ($yB - $Yc);
        $b = $Xc + $D * ($c + $r - $Yc);
        if ($ela === 0){
            $v['ela'] = $c;
            $v['nlo'] = $a * ($nlo - $lo0);
        }else if ($ela > 0) {
            $v['ela'] = ($b - ($D * pow((pow($r , 2) * (1 + pow($D , 2)) - pow($b , 2)) , 0.5))) / (1 + pow($D , 2));
            $v['nlo'] = $c + $r - pow((pow($r , 2) - pow($v['ela'] , 2)) , 0.5);
        }else if ($ela < 0){
            $v['ela'] = ($b + ($D * pow((pow($r , 2) * (1 + pow($D , 2)) - pow($b , 2)) , 0.5))) / (1 + pow($D , 2));
            $v['nlo'] = $c + $r + pow((pow($r , 2) - pow($v['ela'] , 2)) , 0.5);
        }
    }else{
        $i = 1;
        $lat = $la2;
        $lon = $lo0 + ($ela / ($a * Cos($la2)));
        $mi = 0;
        $ri = 0;
        $xai = 0;
        $yai = 0;
        $xbi = 0;
        $ybi = 0;
        $xci = 0;
        $yci = 0;
        $di = 0;
        $Bi = 0;
        $xi = 0;
        $yi = 0;
        while(true){
            $lata = $lat;
            $lona = $lon;
            $mi = farcmerEqLat($a, $e, $lat);
            $ri = fradiocurvaturaverticalAEL($a, $e, $lat) * (1 / Tan($lat));
            $xai = $pp + ($QQ * $mi);
            $yai = $p + ($q * $mi);
            if ($lat > 0){
                $ci = $yai - $ri + pow((pow($ri , 2) - pow($xai , 2)) , 0.5);
            }else if ($lat < 0){
                $ci = $yai - $ri - pow((pow($ri , 2) - pow($xai , 2)) , 0.5);
            }else{
                $ci = 0;
            }
            if ($la2 === 0){
                $xbi = $a * ($lon - $lo0);
                $ybi = $c2;
            }else{
                $xbi = $r2 * Sin(($lon - $lo0) * Sin($la2));
                $ybi = $c2 + $r2 * (1 - Cos(($lon - $lo0) * Sin($la2)));
            }
            if ($la1 === 0){
                $xci = $a * ($lon - $lo0);
                $yci = 0;
            }else{
                $xci = $r1 * Sin(($lon - $lo0) * Sin($la1));
                $yci = $r1 * (1 - Cos(($lon - $lo0) * Sin($la1)));
            }
            $di = ($xbi - $xci) / ($ybi - $yci);
            $Bi = $xci + $di * ($ci + $ri - $yci);
            if ($lat === 0){
                $xi = $ci;
                $yi = $a * ($lon - $lo0);
            }else if ($lat > 0){
                $xi = ($Bi - ($di * pow((pow($ri , 2) * (1 + pow($di , 2)) - pow($Bi , 2)) , 0.5))) / (1 + pow($di , 2));
                $yi = $ci + $ri - pow((pow($ri , 2) - pow($xi , 2)) , 0.5);
            }else if ($lat < 0){
                $xi = ($Bi + ($di * pow((pow($ri , 2) * (1 + pow($di , 2)) - pow($Bi , 2)) , 0.5))) / (1 + pow($di , 2));
                $yi = $ci + $ri + pow((pow($ri , 2) - pow($xi , 2)) , 0.5);
            }
            $lat = (($lata - $la1) * ($nlo - $yci) / ($yi - $yci)) + $la1;
            $lon = ($ela * ($lona - $lo0) / $xi) + $lo0;
            If ((Abs($lata - $lat) < 0.000000000001 && Abs($lona - $lon) < 0.000000000001) || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy188($di, $tipo, $ela, $nlo, $h){
    //Modified Transverse Mercator ALASKA MAP
    if ($di){
        $Lag = Grados($ela);
        $Log = Grados($nlo);
        $tig = 0.8625111 * ($Log + 150);
        $ti = Radianes($tig);
        $pp = 4.1320502 - (0.4441727 * $Lag) + (0.0064816 * Sin(2 * $ela));
        switch ($tipo){
            Case "E":{
                $v['ela'] = $pp * Sin($ti);
                $v['nlo'] = 1.561664 - $pp * Cos($ti);
                break;
            }
            Case "B":{
                $v['ela'] = ($pp * Sin($ti)) * 2500;
                $v['nlo'] = (1.561664 - $pp * Cos($ti)) * 1584;
                break;
            }
            Case "A":{
                $v['ela'] = $pp * Sin($ti);
                $v['nlo'] = 1.561664 - $pp * Cos($ti);
                $a = Radianes(29.79);
                $x = $v['ela'] * Cos($a) - $v['nlo'] * Sin($a);
                $y = $v['nlo'] * Cos($a) + $v['ela'] * Sin($a);
                $v['ela'] = $y + 0.798982;
                $v['nlo'] = $x + 0.3476;
                break;
            }
        }
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0;
        $lo = 0;
        $err2 = 0;
        $dla = 0;
        $dlo = 0;
        $i = 0;
        while(true){
            $p = proy188(True, $tipo, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2){
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy188(True, $tipo, $la + $lae, $lo,$h);
            $rlo = proy188(True, $tipo, $la, $lo + $loe,$h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        switch ($tipo){
            Case "E":{
                $Lag = Grados($la);
                $pp = 4.1320502 - (0.4441727 * $Lag) + (0.0064816 * Sin(2 * $v['ela']));
                $ti = Asin($ela / $pp);
                $tig = Grados($ti);
                $v['nlo'] = Radianes(($tig / 0.8625111) - 150);
                break;
            }
            Case "B":{
                $Lag = Grados($la);
                $pp = 4.1320502 - (0.4441727 * $Lag) + (0.0064816 * Sin(2 * $v['ela']));
                $ti = Asin(($ela / 2500) / $pp);
                $tig = Grados($ti);
                $v['nlo'] = Radianes(($tig / 0.8625111) - 150);
                break;
            }
            Case "A":{
                $y = $nlo - 0.3476;
                $x = $ela - 0.798982;
                $a = Radianes(29.79);
                $la = 0;
                $lo = 0;
                $err2 = 0;
                $dla = 0;
                $dlo = 0;
                $i = 0;
                while(true){
                    $p['ela'] = $la * Cos($a) - $lo * Sin($a);
                    $p['nlo'] = $lo * Cos($a) + $la * Sin($a);
                    $tx = $p['nlo'] - $x;
                    $ty = $p['ela'] - $y;
                    $h = pow($tx , 2) + pow($ty , 2);
                    if ($h > $err2){
                        $dla = $dla / 2;
                        $dlo = $dlo / 2;
                        $la = $la - $dla;
                        $lo = $lo - $dlo;
                    }
                    $err2 = $h;
                    $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
                    $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
                    $rla['ela'] = ($la + $lae) * Cos($a) - $lo * Sin($a);
                    $rla['nlo'] = $lo * Cos($a) + ($la + $lae) * Sin($a);
                    $rlo['ela'] = $la * Cos($a) - ($lo + $loe) * Sin($a);
                    $rlo['nlo'] = ($lo + $loe) * Cos($a) + $la * Sin($a);
                    $dyla = ($rla['ela'] - $p['ela']) / $lae;
                    $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
                    $dylo = ($rlo['ela'] - $p['ela']) / $loe;
                    $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
                    $D = $dylo * $dxla - $dyla * $dxlo;
                    $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
                    $dla = ($ty * $dxlo - $tx * $dylo) * $t;
                    $dlo = ($tx * $dyla - $ty * $dxla) * $t;
                    $la = $la + $dla;
                    $lo = $lo + $dlo;
                    if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300){
                        break;
                    }
                    $i++;
                }
                $v = proy188(False, "E", $la, $lo, $h);
            }
        }    
    }
    $v['h']=$h;
    return $v;
}

function proy093($di, $fe, $fn, $r, $ela, $nlo, $h){
    //Natural Earth
    $A1 = 0.8707;
    $A2 = -0.131979;
    $A3 = -0.013791;
    $A4 = 0.003971;
    $A5 = -0.001529;
    $B1 = 1.007226;
    $B2 = 0.015085;
    $B3 = -0.044475;
    $B4 = 0.028874;
    $B5 = -0.005916;
    if ($di){
        $v['ela'] = $fe + $r * $nlo * ($A1 + $A2 * pow($ela , 2) + $A3 * pow($ela , 4) + $A4 * pow($ela , 10) + $A5 * pow($ela , 12));
        $v['nlo'] = $fn + $r * ($B1 * $ela + $B2 * pow($ela , 3) + $B3 * pow($ela , 7) + $B4 * pow($ela , 9) + $B5 * pow($ela , 11));
    }else{
        $lat = 0;
        $i=1;
        while(true){
            $lata = $lat;
            $lat = (($nlo - $fn / $r) - ($B2 * pow($lata , 3) + $B3 * pow($lata , 7) + $B4 * pow($lata , 9) + $B5 * pow($lata , 11))) / $B1;
            if ((Abs($lat - $lata) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = ($ela - $fe) / ($r * ($A1 + $A2 * pow($lat , 2) + $A3 * pow($lat , 4) + $A4 * pow($lat , 10) + $A5 * pow($lat , 12)));
    }
    $v['h']=$h;
    return $v;
}

function proy139($di, $fe, $fn, $r, $ela, $nlo, $h){
    //Natural Earth II
    $a = Array(0.84719, -0.13063, -0.04515, 0.05494, -0.02326, 0.00331);
    $b = Array(1.01183, -0.02625, 0.01926, -0.00396);
    $c = Array(1.01183, -0.23625, 0.21186, -0.05148);
    if ($di){
        $v['ela'] = $fe + $r * $nlo * ($a[0] + $a[1] * pow($ela , 2) + pow($ela , 12) * ($a[2] + $a[3] * pow($ela , 2) + $a[4] * pow($ela , 4) + $a[5] * pow($ela , 6)));
        $v['nlo'] = $fn + $r * $ela * ($b[0] + pow($ela , 8) * ($b[1] + $b[2] * pow($ela , 2) + $b[3] * pow($ela , 4)));
    }else{
        $e = ($ela - $fe) / $r;
        $n = ($nlo - $fn) / $r;
        $Nm = 0.84719 * 0.5351175 * M_PI;
        if ($n > $Nm){
            $n = $Nm;
        }else if ($n < -$Nm){
            $n = -$Nm;
        }
        $phi = $n;
        $i = 1;
        while(true){
            $phia = $phi;
            $f = ($phia * ($b[0] + pow($phia , 8) * ($b[1] + $b[2] * pow($phia , 2) + $b[3] * pow($phia , 4)))) - $n;
            $fp = $c[0] + pow($phia , 8) * ($c[1] + $c[2] + pow($phia , 2) + $c[3] * pow($phia , 4));
            $phi = $phia - ($f / $fp);
            if (Abs($phia - $phi) < 0.000000000001 || $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = $e / ($a[0] + $a[1] * pow($phi , 2) + pow($phi , 12) * ($a[2] + $a[3] * pow($phi , 2) + $a[4] * pow($phi , 4) + $a[5] * pow($phi , 6)));
    }
    $v['h']=$h;
    return $v;
}

function proy106($di, $ela, $nlo, $h){
    //Nell
    if ($di){
        $ti = 1.00371 * $ela - 0.0935382 * pow($ela , 3) - 0.011412 * pow($ela , 5);
        $i = 1;
        while(true){
            $tia = $ti;
            $fti = $tia + Sin($tia) - 2 * Sin($ela);
            $FPti = 1 + Cos($tia);
            $ti = $tia - ($fti / $FPti);
            if (Abs($tia - $ti) < 0.000000000001 || $i > 500){
                break;
            }
            $i++;
        }
        $v['ela'] = $nlo * (1 + Cos($ti)) / 2;
        $v['nlo'] = $ti;
    }else{
        $ti = $nlo;
        $v['ela'] = Asin(($ti + Sin($ti)) / 2);
        $v['nlo'] = (2 * $ela) / (1 + Cos($ti));
    }
    $v['h']=$h;
    return $v;
}

function proy070($di, $ela, $nlo, $h){
    //Nell-Hammer
    if ($di){
        $v['ela'] = $nlo * (1 + Cos($ela)) / 2;
        $v['nlo'] = 2 * ($ela - Tan($ela / 2));
    }else{
        $la = 0;
        $i = 1;
        while(true){
            $ala = $la;
            $Fla = ($la - Tan($la / 2)) - ($nlo / 2);
            $dla = 0.5 / pow((1 / Cos($la)) , 2);
            $la = $ala - ($Fla / $dla);
            if ((Abs($ala - $la) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = (2 * $ela) / (1 + Cos($la));
    }
    $v['h']=$h;
    return $v;
}

function epsg9811($di, $ela, $nlo, $zeta){
    //New Zealand Map Grid
    $D = array(0,1.5627014243,0.5185406398,-0.03333098,-0.1052906,-0.0368594,0.007317,0.0122,0.00394,-0.0013);
    $a = array(0,0.6399175073,-0.1358797613,0.063294409,-0.02526853,0.0117879,-0.0055161,0.0026906,-0.001333,0.00067,-0.00034);
    $b = array(7);
    $c = array(7);
    $b[0]=0;
    $b[1] = new complejo(0.7557853228, 0);
    $b[2] = new complejo(0.249204646, 0.003371507);
    $b[3] = new complejo(-0.001541739, 0.04105856);
    $b[4] = new complejo(-0.10162907, 0.01727609);
    $b[5] = new complejo(-0.26623489, -0.36249218);
    $b[6] = new complejo(-0.6870983, -1.1651967);
    $c[0]=0;
    $c[1] = new complejo(1.3231270439, 0);
    $c[2] = new complejo(-0.577245789, -0.007809598);
    $c[3] = new complejo(0.508307513, -0.112208952);
    $c[4] = new complejo(-0.15094762, 0.18200602);
    $c[5] = new complejo(1.01418179, 1.64497696);
    $c[6] = new complejo(1.9660549, 2.5127645);
    $la0 = -41;
    $lo0 = 173;
    $fe = 2510000;
    $fn = 6023150;
    $Smay = 6378388;
    if ($di){
        $ela = $ela * 180 / M_PI;
        $nlo = $nlo * 180 / M_PI;
        $dla = 0.036 * ($ela - $la0);
        $Dpsi = 0;
        for ($i = 1;$i <= 10;$i++){
            $Dpsi = $Dpsi + $a[$i] * pow($dla , $i);
        }
        $dlo = Radianes(($nlo - $lo0));
        $ti = new complejo($Dpsi, $dlo);
        $z = new complejo(0, 0);
        for ($i = 1 ; $i <= 6 ; $i++){
            $z = isuma($z, iproduct($b[$i], ipow($ti, $i)));
        }
        $x = $z->real;
        $y = $z->imaginario;
        $v['ela'] = ($Smay * $y) + $fe;
        $v['nlo'] = ($Smay * $x) + $fn;
    }else{
        $z = new complejo(($nlo - $fn) / $Smay, ($ela - $fe) / $Smay);
        $ti = new complejo(0, 0);
        for ($i = 1 ; $i <= 6 ; $i++){
            $ti = isuma($ti, iproduct($c[$i], ipow($z, $i)));
        }
        for ($o = 1 ; $o <= 3 ; $o++){
            $Num = $z;
            $den = $b[1];
            for ($i = 2 ; $i<=6 ; $i++){
                $Num = isuma($Num, iproductesc($i - 1,iproduct($b[$i], ipow($ti, $i))));
                $den = isuma($den, iproductesc($i,iproduct($b[$i], ipow($ti, $i - 1))));
            }
            $ti = idiv($Num, $den);
        }
        $Dpsi = $ti->real;
        $dlo = $ti->imaginario;
        $dla=0;
        for ($i = 1 ; $i <= 9 ; $i++){
            $dla = $dla + $D[$i] * pow($Dpsi , $i);
        }
        $v['ela'] = Radianes($la0 + $dla * (pow(10 , 5) / 3600));
        $v['nlo'] = Radianes($lo0 + $dlo * (180 / M_PI));
    }
    $v['z']=$zeta;
    return $v;
}

function proy171($di,$lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Nicolosi Globular
    if ($di) {
        if ((($nlo - $lo0) === 0) || ($ela === 0) || (Abs($nlo - $lo0) === M_PI_2) || (Abs($ela) === M_PI_2)){
            $v['ela'] = 0;
            $v['nlo'] = $r * $ela;
        }else{
            $b = (M_PI / (2 * ($nlo - $lo0))) - ((2 * ($nlo - $lo0)) / M_PI);
            $c = 2 * $ela / M_PI;
            $dd = (1 - pow($c , 2)) / (Sin($ela) - $c);
            $m = (($b * Sin($ela) / $dd) - ($b / 2)) / (1 + (pow($b , 2) / pow($dd , 2)));
            $n = ((pow($dd , 2) * Sin($ela) / pow($b , 2)) + ($dd / 2)) / (1 + (pow($dd , 2) / pow($b , 2)));
            $sigE = (($nlo - $lo0) < 0 ? -1 : 1);
            $sigN = ((-1 * $ela * ($b < 0 ? -1 : 1)) < 0 ? -1 : 1);
            $v['ela'] = ((M_PI * $r / 2) * ($m + (pow((pow($m , 2) + (pow(Cos($ela), 2) / (1 + (pow($b , 2) / pow($dd , 2))))) , 0.5)) * $sigE) + $fe);
            $v['nlo'] = ((M_PI * $r / 2) * (pow($n , 2) + (pow((pow($n , 2) - (((pow($dd , 2) * pow(Sin($ela) , 2) / pow($b , 2)) + ($dd * Sin($ela)) - 1) / (1 + (pow($dd , 2) / pow($b , 2))))) , 0.5)) * $sigN) + $fn);
        }
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }
    $v['h']=$h;
    return $v;
}

function proy088($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //MILLER CYLINDRICAL II
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $fn + ($r * (1.5 * Log(M_PI_4 + ($ela / 3))));
    }else{
        $v['ela'] = 0;   //REVISAR
        $v['nlo'] = $lo0 + (($ela - $fe) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy002($di, $lo1, $lo2, $la1, $la2, $k0, $fe, $fn, $r, $ela, $nlo, $h){
    // OBLICUA MERCATOR Spherical (2 points over central line)
    $aa = ((Cos($la1) * Sin($la2) * Cos($lo1)) - (Sin($la1) * Cos($la2) * Cos($lo2)));
    $bb = (Sin($la1) * Cos($la2) * Sin($lo2)) - (Cos($la1) * Sin($la2) * Sin($lo1));
    $lop = Atan($aa / $bb);
    if ($bb < 0){
        $lop = $lop + M_PI;
    }
    if ($aa < 0){
        $lop = $lop * (-1);
    }
    $lap = Atan(-Cos($lop - $lo1) / Tan($la1));
    $lo0 = $lop + M_PI_2;
    if ($lo0 > M_PI){
        $lo0 = $lo0 - (2 * M_PI);
    }
    if ($di){
        $aaa = (Sin($lap) * Sin($ela)) - (Cos($lap) * Cos($ela) * Sin($nlo - $lo0));
        $c = ((Tan($ela) * Cos($lap)) + (Sin($lap) * Sin($nlo - $lo0)));
        $D = Cos($nlo - $lo0);
        $este = $r * $k0 * Atan($c / $D);
        if ($D < 0){
            $este = $este - M_PI;
        }
        $norte = ($r / 2) * $k0 * Log((1 + $aaa) / (1 - $aaa));
        $v['ela'] = $este + $fe;
        $v['nlo'] = $norte + $fn;
    }else{
        $ela-=$fe;
        $nlo-=$fn;
        $lat = Asin((Sin($lap) * Tanh($nlo / ($r * $k0))) + (Cos($lap) * Sin($ela / ($r * $k0)) / Cosh($nlo / ($r * $k0))));
        $aa = (Sin($lap) * Sin($ela / ($r * $k0))) - (Cos($lap) * sinh($nlo / ($r * $k0)));
        $bb = Cos($ela / ($r * $k0));
        $lon = $lo0 + Atan($aa / $bb);
        if ($bb < 0){
            $lon = $lon + M_PI;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy003($di, $az, $k0, $lac, $loc, $fe, $fn, $r, $ela, $nlo, $h){
    // OBLICUA MERCATOR Spherical (central point and azimuth of central line)
    $aa = -Cos($az);
    $bb = -Sin($lac) * Sin($az);
    $lap = Asin(Cos($lac) * Sin($az));
    $lop = Atan($aa / $bb) + $loc;
    $lo0 = $lop + M_PI_2;
    If ($lo0 > M_PI){
        $lo0 = $lo0 - (2 * M_PI);
    }
    if ($di){
        $aaa = (Sin($lap) * Sin($ela)) - (Cos($lap) * Cos($ela) * Sin($nlo - $lo0));
        $c = (Tan($ela) * Cos($lap)) + (Sin($lap) * Sin($nlo - $lo0));
        $D = Cos($nlo - $lo0);
        $este = $r * $k0 * Atan($c / $D);
        if ($D < 0){
            $este = $este - M_PI;
        }
        $norte = ($r / 2) * $k0 * Log((1 + $aaa) / (1 - $aaa));
        $v['ela'] = $este + $fe;
        $v['nlo'] = $norte + $fn;
    }else{
        $ela = $ela + $fe;
        $nlo = $nlo + $fn;
        $lat = Asin(Sin($lap) * Tanh($nlo / ($r * $k0)) + Cos($lap) * Sin($ela / ($r * $k0)) / cosh($nlo / ($r * $k0)));
        $aa = (Sin($lap) * Sin($ela / ($r * $k0))) - (Cos($lap) * sinh($nlo / ($r * $k0)));
        $bb = Cos($ela / ($r * $k0));
        $lon = $lo0 + Atan($aa / $bb);
        if ($bb < 0){
            $lon = $lon + M_PI;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy073($di, $lo1, $lo2, $k0, $la1, $la2, $fe, $fn, $r, $ela, $nlo, $h){
    //Oblique Equidistant cilindrical spherical (2 points over central line)
    $a = Cos($la1) * Sin($la2) * Cos($lo1) - Sin($la1) * Cos($la2) * Cos($lo2);
    $b = Sin($la1) * Cos($la2) * Sin($lo2) - Cos($la1) * Sin($la2) * Sin($lo1);
    $q = $a / $b;
    $lop = Atan($q);
    if ($b < 0){
        if ($a < 0){
            $lop = ($lop + M_PI) * (-1);
        }else{
            $lop = ($lop + M_PI);
        }
    }else{
        if ($a < 0){
            $lop = $lop * (-1);
        }
    }
    if ($di){
        $lap = Atan(-Cos($lop - $lo1) / Tan($la1));
        $aa = Sin($lap) * Sin($ela) + Cos($lap) * Cos($ela) * Cos($nlo - $lop);
        $c = Cos($lap) * Sin($ela) - Sin($lap) * Cos($ela) * Cos($nlo - $lop);
        $D = Cos($ela) * Sin($nlo - $lop);
        $v['ela'] = $fe + ($r * $k0 * Atan($c / $D));
        $v['nlo'] = $fn + ($r * $k0 * Asin($aa));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy073(True, $lo1, $lo2, $k0, $la1, $la2, $fe, $fn, $r, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy073(True, $lo1, $lo2, $k0, $la1, $la2, $fe, $fn, $r, $la + $lae, $lo, $h);
            $rlo = proy073(True, $lo1, $lo2, $k0, $la1, $la2, $fe, $fn, $r, $la, $lo + $loe, $h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy074($di, $az, $la1, $lo1, $fe, $fn, $r, $ela, $nlo, $h){
    //Oblique Equidistant cilindrical spherical central point and azimuth of central line
    $a = -Cos($az);
    $b = (-Sin($la1) * Sin($az));
    $q = $a / $b;
    $lop = Atan($q) + $lo1;
    if ($b < 0){
        if ($a < 0){
            $lop = ($lop + M_PI) * (-1);
        }else{
            $lop = ($lop + M_PI);
        }
    }else{
        if (a < 0){
            $lop = $lop * (-1);
        }
    }
    if ($di){
        $lap = Asin(Cos($la1) * Sin($az));
        $aa = Sin($lap) * Sin($ela) + Cos($lap) * Cos($ela) * Cos($nlo - $lop);
        $c = Cos($lap) * Sin($ela) - Sin($lap) * Cos($ela) * Cos($nlo - $lop);
        $D = Cos($ela) * Sin($nlo - $lop);
        $v['ela'] = $fe + $r * Atan($c / $D);
        $v['nlo'] = $fn + $r * Asin($aa);
    }else{
        $v['ela'] = 0;
        $v['nlo'] = 0;
    }
    $v['h']=$h;
    return $v;
}

function proy011($di, $lo1, $lo2, $h0, $la1, $la2, $fe, $fn, $r, $ela, $nlo, $h){
    //OBLIQUE LAMBERT CYLINDRICAL EQUAL AREA SPHERICAL (2 points over central line)
    $t1 = Cos($la1) * Sin($la2) * Cos($lo1) - Sin($la1) * Cos($la2) * Cos($lo2);
    $t2 = Sin($la1) * Cos($la2) * Sin($lo2) - Cos($la1) * Sin($la2) * Sin($lo1);
    $lop = Atan($t1 / $t2);
    if ($t2 < 0){
        $lop = $lop = $lop + M_PI;
    }
    $lap = Atan(-Cos($lop - $lo1) / Tan($la1));
    $lo0 = $lop + M_PI_2;
    if ($di){
        $t1 = Tan($ela) * Cos($lap) + Sin($lap) * Sin($nlo - $lo0);
        $t2 = Cos($nlo - $lo0);
        $t3 = Atan($t1 / $t2);
        if ($t2 < 0){
            $t3 = $t3 + M_PI;
        }
        $v['ela'] = ($r * $h0 * $t3) + $fe;
        $v['nlo'] = (($r / $h0) * ((Sin($lap) * Sin($ela)) - (Cos($lap) * Cos($ela) * Sin($nlo - $lo0)))) + $fn;
    }else{
        $y = ($nlo - $fn) * $h0 / $r;
        $x = ($ela - $fe) / ($r * $h0);
        $lat = Asin(($y * Sin($lap)) + (pow((1 - pow($y , 2)) , 0.5) * Cos($lap) * Sin($x)));
        $t1 = pow((1 - pow($y , 2)) , 0.5) * Sin($lap) * Sin($x) - $y * Cos($lap);
        $t2 = pow((1 - pow($y , 2)) , 0.5) * Cos($x);
        $t3 = Atan($t1 / $t2);
        if ($t2 < 0){
            $t3 = $t3 + M_PI;
        }
        $lon = $lo0 + $t3;
        if ($lon > M_PI){
            $lon = $lon - (2 * M_PI);
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy012($di, $az, $h0, $laz, $loz, $fe, $fn, $r, $ela, $nlo, $h){
    //OBLIQUE LAMBERT CYLINDRICAL EQUAL AREA SPHERICAL  (central point and azimuth of central line)
    $lap = Asin(Cos($laz) * Sin($az));
    $t1 = -Cos($az);
    $t2 = -Sin($laz) * Sin($az);
    $t3 = Atan($t1 / $t2);
    if ($t2 < 0){
        $t3 = $t3 + M_PI;
    }
    $lop = $t3 + $loz;
    if ($lop > M_PI){
        $lop = $lop - (2 * M_PI);
    }
    $lo0 = $lop + M_PI_2;
    if ($di){
        $t1 = Tan($ela) * Cos($lap) + Sin($lap) * Sin($nlo - $lo0);
        $t2 = Cos($nlo - $lo0);
        $t3 = Atan($t1 / $t2);
        if ($t2 < 0){
            $t3 = $t3 + M_PI;
        }
        $v['ela'] = ($r * $h0 * $t3) + $fe;
        $v['nlo'] = (($r / $h0) * ((Sin($lap) * Sin($ela)) - (Cos($lap) * Cos($ela) * Sin($nlo - $lo0)))) + $fn;
    }else{
        $y = ($nlo - $fn) * $h0 / $r;
        $x = ($ela - $fe) / ($r * $h0);
        $lat = Asin(($y * Sin($lap)) + (pow((1 - pow($y , 2)) , 0.5) * Cos($lap) * Sin($x)));
        $t1 = pow((1 - pow($y , 2)) , 0.5) * Sin($lap) * Sin($x) - $y * Cos($lap);
        $t2 = pow((1 - pow($y , 2)) , 0.5) * Cos($x);
        $t3 = Atan($t1 / $t2);
        if ($t2 < 0){
            $t3 = $t3 + M_PI;
        }
        $lon = $lo0 + $t3;
        if ($lon > M_PI){
            $lon = $lon - (2 * M_PI);
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy193($di, $la0, $lo0, $la1, $la2, $fe, $fn, $r, $ela, $nlo, $h){
    //Tissot Equal Area Conic - Optimized Albers - Périgonale equal area conic
    if (Abs($la2) === Abs($la1)){
        $D = $la1;
    }else{
        $D = 0.5 * ($la2 - $la1);
    }
    $t = 0.00000001;
    $S = 0.5 * ($la2 + $la1);
    if (abs($S) < $t) {
        $S = $la1;
    }
    $n = Sin($S);
    $CS = Cos($D);
    $rhoc = ($n / $CS) + ($CS / $n);
    $rho0 = pow(($rhoc - 2 * Sin($la0)) / $n,0.5);
    if ($di){
        $rho = $rhoc - $ela;
        $lon = $n * ($nlo - $lo0);
        $v['ela'] = $r * ($rho0 - $rho * Cos($lon)) + $fe;
        $v['nlo'] = $r * $rho * Sin($lon) + $fn;
    }else{
        $y = ($ela - $fe) / $r;
        $x = ($nlo - $fn) / $r;
        $y = $rho0 - $y;
        $rho = pow(pow($x , 2) + pow($y , 2),0.5);
        if ($n < 0){
            $rho = -$rho;
            $x = -$x;
            $y = -$y;
        }
        $v['ela'] = $rhoc - $rho;
        $v['nlo'] = Atan($x / $y) / $n;
    }
    $v['h']=$h;
    return $v;
}

function proy176($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Ortelius Oval
    if ($di) {
        $v['nlo'] = $r * $ela + $fn;
        $lo1 = Abs($nlo - $lo0);
        if ($lo1 >= 0.0000000001){
            if ($lo1 >= M_PI_2){
                $v['ela'] = pow(pow(M_PI_2 , 2) - pow($nlo - $lo0,2) + 0.0000000001,0.5) + $lo1 - M_PI_2;
            }else{
                $f = (pow(M_PI_2 , 2) / $lo1 + $lo1) / 2;
                $v['ela'] = $r * $lo1 - $f + pow(pow($f , 2) - pow($v['nlo'] , 2) / pow($r , 2),0.5);
            }
        }else{
            $v['ela'] = 0;
        }
        $v['ela'] = (($nlo - $lo0) < 0 ? -1 : 1) * $v['ela'];
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9840($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Ortographic
    $v0 = fradiocurvaturaverticalAEL($a, $e, $la0);
    if ($di) {
        $v1 = fradiocurvaturaverticalAEL($a, $e, $ela);
        $v['ela'] = $fe + $v1 * Cos($ela) * Sin($nlo - $lo0);
        $v['nlo'] = $fn + ($v1 * ((Sin($ela) * Cos($la0)) - (Cos($ela) * Sin($la0) * Cos($nlo - $lo0))) + (pow($e , 2) * (($v0 * Sin($la0)) - ($v1 * Sin($ela))) * Cos($la0)));
    }else{
        $phi = $la0;
        $lam = $lo0;
        $i = 1;
        while(true){
            $phia = $phi;
            $lama = $lam;
            $v1 = fradiocurvaturaverticalAEL($a, $e, $phia);
            $p = fradiocurvaturameridianoAEL($a, $e, $phia);
            $EE = $fe + $v1 * Cos($phia) * Sin($lama - $lo0);
            $NN = $fn + ($v1 * ((Sin($phia) * Cos($la0)) - (Cos($phia) * Sin($la0) * Cos($lama - $lo0)))) + (pow($e , 2) * (($v0 * Sin($la0)) - ($v1 * Sin($phia))) * Cos($la0));
            $j11 = -$p * Sin($phia) * Sin($lama - $lo0);
            $j12 = $v1 * Cos($phia) * Cos($lama - $lo0);
            $j21 = $p * ((Cos($phia) * Cos($la0)) + (Sin($phia) * Sin($la0) * Cos($lama - $lo0)));
            $j22 = $v1 * Sin($la0) * Cos($phia) * Sin($lama - $lo0);
            $D = $j11 * $j22 - $j12 * $j21;
            $de = $ela - $EE;
            $dn = $nlo - $NN;
            $phi = $phia + (($j22 * $de - $j12 * $dn) / $D);
            $lam = $lama + ((-$j21 * $de + $j11 * $dn) / $D);
            if (Abs($phia - $phi) < 0.000000000001 Or $i > 300){
                break;
            }
            $i++;
        }
        $v['ela'] = $phi;
        $v['nlo'] = $lam;
    }
    $v['h']=$h;
    return $v;
}

function proy149($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Orthographic Spherical
    if ($di){
        $v['ela'] = $r * Cos($ela) * Sin($nlo - $lo0);
        $v['nlo'] = $r * (Cos($la0) * Sin($ela) - Sin($la0) * Cos($ela) * Cos($nlo - $lo0));
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $c = Asin($p / $r);
        $v['ela'] = Asin(Cos($c) * Sin($la0) + ($y * Sin($c) * Cos($la0) / $p));
        $v['nlo'] = $lo0 + Atan(($x * Sin($c)) / ($p * Cos($c) * Cos($la0) - $y * Sin($c) * Sin($la0)));
    }
    $v['h']=$h;
    return $v;
}

function proy024($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //ROBINSON - Orthophanic
    $vg = Array(0,5,10,15,20,25,30,35,40,45,50,55,60,65,70,75,80,85,90);
    $vx = Array(1,0.9986,0.9954,0.99,0.9822,0.973,0.96,0.9427,0.9216,0.8962,0.8679,0.835,0.7986,0.7597,0.7186,0.6732,0.6213,0.5722,0.5322);
    $vy = Array(0,0.062,0.124,0.186,0.248,0.31,0.372,0.434,0.4958,0.5571,0.6176,0.6769,0.7346,0.7903,0.8435,0.8936,0.9394,0.9761,1);
    if ($di){
        $x = aiken($vg, $vx, 19, Grados($ela));
        $y = aiken($vg, $vy, 19, Grados($ela));
        $v['ela'] = $fe + (0.8487 * $r * $x * ($nlo - $lo0));
        $v['nlo'] = $fn + (1.3523 * $r * $y);
    }else{
        $y = ($nlo - $fn) / (1.3523 * $r);
        $lat = aiken($vy, $vg, 19, $y);
        $x = aiken($vg, $vx, 19, $lat);
        $lon = $lo0 + (($ela - $fe) / (0.8487 * $r * $x));
        $v['ela'] = Radianes($lat);
        $v['nlo'] = $lon;
    }
    $v['h']=$h;
    return $v;
}

function proy132($di, $ela, $nlo, $h){
    //Oxford
    if ($di){
        $t = Tan($ela / 2);
        $v['ela'] = (1 + (pow(2 , 0.5) / 2)) * $t;
        $v['nlo'] = $nlo * ((1 - 0.04 * pow($ela , 4)) / pow(2 , 0.5));
    }else{
        $t = $ela / (1 + (pow(2 , 0.5) / 2));
        $v['ela'] = 2 * Atn($t);
        $v['nlo'] = $nlo / ((1 - 0.04 * pow($v['ela'] , 4)) / pow(2 , 0.5));
    }
    $v['h']=$h;
    return $v;
}

function proy110($di, $la1, $la2, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Perspective Conic
    $L0 = ($la2 + $la1) / 2;
    $L1 = ($la2 - $la1) / 2;
    $n = Sin($L0);
    $p0 = $r * Cos($L1) * (1 / Tan($L0));
    if ($di){
        $p = $r * Cos($L1) * ((1 / Tan($L0)) - Tan($ela - $L0));
        $ti = $n * ($nlo - $lo0);
        $v['ela'] = $fe + $p * Sin($ti);
        $v['nlo'] = $fn + ($p0 - $p * Cos($ti));
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        if ($n < 0){
            $x = $x * -1;
            $y = $y * -1;
            $L0 = $L0 * -1;
        }
        $yp = $p0 - $y;
        $p = pow(pow($x , 2) + pow($yp , 2),0.5);
        if ($n < 0){
            $yp = $yp * -1;
            $p = $p * -1;
        }
        $ti = Atan($x / $yp);
        $v['ela'] = Atan((1 / Tan($L0)) - ($p / ($r * Cos($L1)))) + $L0;
        $v['nlo'] = $lo0 + ($ti / $n);
    }
    $v['h']=$h;
    return $v;
}

function proy080($di, $la1, $la0, $lo0, $D, $fe, $fn, $r, $ela, $nlo, $h){
    //PERSPECTIVA CILINDRICA 2SP
    //            D   - Distancia del punto de proyeccion al centro de la esfera
    if ($di){
        $v['ela'] = ($r * Cos($la1) * ($nlo - $lo0)) + $fe;
        $v['nlo'] = (($D / $r + Cos($la1)) * $r * Sin($ela) / ($D / $r + Cos($ela))) + $fn;
    }else{
        $e = $ela - $fe;
        $n = $nlo - $fn;
        $t1 = $r + (pow($r , 2) / $D * Cos($la1));
        $t2 = pow((pow($n , 2) * (1 - (pow($D , 2) / pow($r , 2)))) + pow($D + ($r * Cos($la1)),2),0.5);
        $t3 = pow($D + $r * Cos($la1),2);
        $t4 = pow($D / $r * $n,2);
        $tla = $D / $r * $n * (($t1 + $t2) / ($t3 - $t4));
        $v['ela'] = Atan($tla);
        $v['nlo'] = ($e / ($r * Cos($la1))) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy095($di, $ela, $nlo, $h){
    //Philbrick SinuMollweide
    $phi = 0.710988959620757;
    $y = 0.0528035274542;
    if ($di){
        if (Abs($ela) > $phi){
            $v = proy023(true, 0, 0, 0, 1, $ela, $nlo, $h);
            $v['nlo'] = $v['nlo'] + $y;
        }else{
            $v = proy022(true, 0, 0, 0, 1, $ela, $nlo, $h);
        }
    }else{
        if (Abs($nlo) > $phi){
            $v = proy023(false, 0, 0, 0, 1, $ela, $nlo - $y,$h);
        }else{
            $v = proy022(false, 0, 0, 0, 1, $ela, $nlo,$h);
        }
    }
    $v['h']=$h;
    return $v;
}

function epsg9810($di, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Polar Stereographic Variant A
    if ($di){
        if ($la0 < 0){
            $t = Tan(M_PI_4 + ($ela / 2)) / pow((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela))), ($e / 2));
        }else{
            $t = Tan(M_PI_4 - ($ela / 2)) * pow((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela))), ($e / 2));
        }
        $p = (2 * $a * $k0 * $t) / pow(pow(1 + $e , 1 + $e) * pow(1 - $e , 1 - $e) , 0.5);
        $v['ela'] = $fe + $p * Sin($nlo - $lo0);
        if ($la0 < 0){
            $v['nlo'] = $fn + $p * Cos($nlo - $lo0);
        }else{
            $v['nlo'] = $fn - $p * Cos($nlo - $lo0);
        }
    }else{
        $p = pow(pow($ela - $fe,2) + pow($nlo - $fn,2),0.5);
        $t = $p * pow(pow(1 + e,1 + e) * pow(1 - e,1 - e) , 0.5) / (2 * $a * $k0);
        if ($la0 === -Pi){
            $chi = 2 * Atan($t) - M_PI_2;
            $v['nlo'] = $lo0 + Atan(($ela - $fe) / ($nlo - $fn));
        }else{
            $chi = M_PI_2 - 2 * Atan($t);
            $v['nlo'] = $lo0 + Atan(($ela - $fe) / ($fn - $nlo));
        }
        $v['ela'] = finvlatconformeELcserie($e, $chi);
    }
    $v['h']=$h;
    return $v;
}

function epsg9829($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Polar Stereographic Variant B
    $m0 = elipx5($e, $la0);
    if ($la0 < 0){
        $t0 = Tan(M_PI_4 + ($la0 / 2)) / pow((1 + ($e * Sin($la0))) / (1 - ($e * Sin($la0))),$e / 2);
    }else{
        $t0 = Tan(M_PI_4 - ($la0 / 2)) * pow((1 + ($e * Sin($la0))) / (1 - ($e * Sin($la0))),$e / 2);
    }
    $k0 = $m0 * pow((pow((1 + $e) , (1 + $e)) * pow((1 - $e) , (1 - $e))) , 0.5) / (2 * $t0);
    if ($di){
        if ($la0 < 0){
            $t = Tan(M_PI_4 + ($ela / 2)) / pow((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela))),$e / 2);
        }else{
            $t = Tan(M_PI_4 - ($ela / 2)) * pow((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela))),$e / 2);
        }
        $p = (2 * $a * $k0 * $t) / pow((pow((1 + $e) , (1 + $e)) * pow((1 - $e) , (1 - $e))) , 0.5);
        $v['ela'] = $fe + $p * Sin($nlo - $lo0);
        if ($la0 < 0){
            $v['nlo'] = $fn + $p * Cos($nlo - $lo0);
        }else{
            $v['nlo'] = $fn - $p * Cos($nlo - $lo0);
        }
    }else{
        $p = pow(pow($ela - $fe,2) + pow($nlo - $fn,2),0.5);
        $t = $p * pow((pow((1 + $e) , (1 + $e)) * pow((1 - $e) , (1 - $e))) , 0.5) / (2 * $a * $k0);
        if ($la0 < 0){
            $chi = 2 * Atan($t) - M_PI_2;
            $v['nlo'] = $lo0 + Atan(($ela - $fe) / ($nlo - $fn));
        }else{
            $chi = M_PI_2 - 2 * Atan($t);
            $v['nlo'] = $lo0 + Atan(($ela - $fe) / ($fn - $nlo));
        }
        $v['ela'] = finvlatconformeELcserie($e, $chi);
    }
    $v['h']=$h;
    return $v;
}

function epsg9830($di, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Polar Stereographic Variant C
    $m0 = elipx5($e, $la0);
    if ($la0 < 0){
        $t0 = Tan(M_PI_4 + ($la0 / 2)) / pow((1 + ($e * Sin($la0))) / (1 - ($e * Sin($la0))),$e / 2);
    }else{
        $t0 = Tan(M_PI_4 - ($la0 / 2)) * pow((1 + ($e * Sin($la0))) / (1 - ($e * Sin($la0))),$e / 2);
    }
    $p0 = $a * $m0;
    if ($di){
        if ($la0 < 0){
            $t = Tan(M_PI_4 + ($ela / 2)) / pow((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela))),$e / 2);
        }else{
            $t = Tan(M_PI_4 - ($ela / 2)) * pow((1 + ($e * Sin($ela))) / (1 - ($e * Sin($ela))),$e / 2);
        }
        $p = $p0 * ($t / $t0);
        $v['ela'] = $fe + $p * Sin($nlo - $lo0);
        if ($la0 < 0){
            $v['nlo'] = $fn - $p0 + $p * Cos($nlo - $lo0);
        }else{
            $v['nlo'] = $fn + $p0 - $p * Cos($nlo - $lo0);
        }
    }else{
        if ($la0 < 0){
            $p = pow(pow($ela - $fe,2) + pow($nlo - $fn + $p0,2),0.5);
        }else{
            $p = pow(pow($ela - $fe,2) + pow($nlo - $fn - $p0,2),0.5);
        }
        $t = $p * ($t0 / $p0);
        if ($la0 < 0){
            $chi = 2 * Atan($t) - M_PI_2;
            $v['nlo'] = $lo0 + Atan(($ela - $fe) / ($nlo - $fn + $p0));
        }else{
            $chi = M_PI_2 - 2 * Atan($t);
            $v['nlo'] = $lo0 + Atan(($ela - $fe) / ($fn - $nlo + $p0));
        }
        $v['ela'] = finvlatconformeELcserie($e, $chi);
    }
    $v['h']=$h;
    return $v;
}

function epsg1024($di, $la0, $lo0, $fn, $fe, $a, $e, $ela, $nlo, $h){
    //WEB MERCATOR / Pseudo Mercator
    if ($di){
        $v['ela'] = $fe + ($a * ($nlo - $lo0));
        $v['nlo'] = $fn + ($a * Log(Tan(M_PI_4 + ($ela / 2))));
    }else{
        $D = ($fn - $nlo) / $a;
        $v['ela'] = M_PI_2 - (2 * Atan(pow(exp(1) , $D)));
        $v['nlo'] = $lo0 + (($ela - $fe) / $a);
    }
    $v['h']=$h;
    return $v;
}

function proy004($di, $fe, $fn, $ela, $nlo, $h){
    //WEB MERCATOR / Pseudo Mercator Forma esférica
    if ($di){
        $v['ela'] = $nlo + $fe;
        $v['nlo'] = Log(Tan(M_PI_4 + ($ela / 2))) + $fn;
    }else{
        $v['ela'] = M_PI_2 - (2 * Atan(pow(exp(1) , -($nlo - $fn))));
        $v['nlo'] = $ela - $fe;
    }
    $v['h']=$h;
    return $v;
}

function proy115($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Ptolemy I
    $p0 = $r * (1 / Tan($la0));
    if ($di){
        $ti = ($nlo - $lo0) * Sin($la0);
        $p = $p0 - ($ela - $la0);
        $v['ela'] = $fe + $p * Sin($ti);
        $v['nlo'] = $fn + $p0 - $p * Cos($ti);
    }else{
        $x = $ela - $fe;
        $y = $p0 - $nlo + $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $ti = Atan($x / $y);
        $v['ela'] = (($p0 - $p) / $r) + $la0;
        $v['nlo'] = ($ti / Sin($la0)) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy117($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Ptolemy II
    if (Abs($la0) > M_PI_2){
        $p0 = 0;
    }else{
        $p0 = $r / Tan($la0);
    }
    if ($di){
        $p = $p0 + $la0 - $ela;
        if (Abs($p0) > 0){
            $ti = ($nlo - $lo0) * Sin($ela);
            $v['ela'] = $fe + $p * Sin($ti);
            $v['nlo'] = $fn + $p0 - $p * Cos($ti);
        }else{
            $v['ela'] = 0;
            $v['nlo'] = 0;
        }
    }else{
        $x = $ela - $fe;
        $y = $p0 - $nlo + $fn;
        $p = pow(pow($x , 2) + pow($y , 2),0.5);
        $ti = Atan($x / $y);
        $v['ela'] = $p0 + $la0 - $p;
        $v['nlo'] = ($ti / Sin($v['ela'])) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function proy039($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P1
    if ($di){
        $v['ela'] = $fe + (0.94745 * $r * ($nlo - $lo0) * pow(1 - (3 * pow($ela / M_PI,2)) , 0.5));
        $v['nlo'] = $fn + (0.94745 * $r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / (0.94745 * $r);
        $v['nlo'] = $lo0 + (($ela-$fe) / (0.94745* $r * pow((1-(3*pow(($v['ela']/M_PI),2))),0.5)));
    }
    $v['h']=$h;
    return $v;
}

function proy040($di, $w, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Putnins p1'
    if ($di){    
        $v1 = proy039(true, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
        $v2 = epsg1029(true, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
        $v['ela'] = $w * $v1['ela'] + (1 - $w) * $v2['ela'];
        $v['nlo'] = $w * $v1['nlo'] + (1 - $w) * $v2['nlo'];
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }
    $v['h']=$h;
    return $v;
}

function proy041($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P2
    if ($di){
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = (2 * $t0) + Sin(2 * $t0) - (2 * Sin($t0)) - ((((4 * M_PI) - (3 * pow(3 , 0.5))) / 6) * Sin($ela));
            $dtp = 2 + (2 * Cos(2 * $t0)) + (2 * Cos($t0));
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i === 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + (1.8949 * $r * ($nlo - $lo0) * (Cos($ti) - (1 / 2)));
        $v['nlo'] = 1.71848 * $r * Sin($ti);
    }else{
        $ti = Asin(($nlo - $fn) / (1.71848 * $r));
        $v['ela'] = Asin(((2 * $ti) + Sin(2 * $ti) - (2 * Sin($ti))) / (((4 * M_PI) - (3 * pow(3 , 0.5))) / 6));
        $v['nlo'] = $lo0 + (($ela - $fe) / (1.8949 * $r * (Cos($ti) - (1 / 2))));
    }
    $v['h']=$h;
    return $v;
}

function proy042($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P2' - WAGNER IV
    $p = M_PI / 3;
    $cp = (2 * $p) + Sin(2 * $p);
    $RR = pow(2 * M_PI * Sin($p) / $cp,0.5);
    $cx = 2 * $RR / M_PI;
    $cy = $RR / Sin($p);
    if ($di){
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = -($t0 + Sin($t0) - ($cp * Sin($ela))) / (1 + Cos($t0));
            $ti = $t0 + $dt;
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i === 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + ($cx * ($nlo - $lo0) * $r * Cos($ti / 2));
        $v['nlo'] = $fn + ($r * $cy * Sin($ti / 2));
    }else{
        $ti = 2 * Asin(($nlo - $fn) / ($r * $cy));
        $v['ela'] = Asin(($ti + Sin($ti)) / $cp);
        $v['nlo'] = $lo0 + (($ela - $fe) / ($cx * $r * Cos($ti / 2)));
    }
    $v['h']=$h;
    return $v;
}

function proy043($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P3
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * $r * pow((2 / M_PI) , 0.5) * (1 - ((4 * pow($ela , 2)) / pow(M_PI , 2))));
        $v['nlo'] = $fn + ($r * pow((2 / M_PI) , 0.5) * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / ($r * pow((2 / M_PI) , 0.5));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (pow((2 / M_PI) , 0.5) * (1 - ((4 * pow($v['ela'] , 2)) / pow(M_PI , 2))))));
    }
    $v['h']=$h;
    return $v;
}

function proy044($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P3'
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * $r * pow((2 / M_PI) , 0.5) * (1 - ((2 * pow($ela , 2)) / pow(M_PI , 2))));
        $v['nlo'] = $fn + ($r * pow((2 / M_PI) , 0.5) * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / ($r * pow((2 / M_PI) , 0.5));
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (pow((2 / M_PI) , 0.5) * (1 - ((2 * pow($v['ela'] , 2)) / pow(M_PI , 2))))));
    }
    $v['h']=$h;
    return $v;
}

function proy046($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P4'
    if ($di){
        $ti = Asin((5 * pow(2 , 0.5) / 8) * Sin($ela));
        $v['ela'] = $fe + (2 * $r * pow((0.6 / M_PI) , 0.5) * ($nlo - $lo0) * (Cos($ti) / Cos($ti / 3)));
        $v['nlo'] = $fn + (2 * $r * pow((1.2 / M_PI) , 0.5) * Sin($ti / 3));
    }else{
        $ti = 3 * Asin(($nlo - $fn) / (2 * $r * pow((1.2 / M_PI) , 0.5)));
        $v['ela'] = Asin(Sin($ti) / (5 * pow(2 , 0.5) / 8));
        $v['nlo'] = $lo0 + ((($ela - $fe) * Cos($ti / 3)) / ((2 * $r * pow((0.6 / M_PI) , 0.5)) * Cos($ti)));
    }
    $v['h']=$h;
    return $v;
}

function proy047($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P5
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * 1.01346 * $r * (2 - pow(1 + ((12 * pow($ela , 2)) / pow(M_PI , 2)),0.5)));
        $v['nlo'] = $fn + (1.01346 * $r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / (1.01346 * $r);
        $v['nlo'] = $lo0 + (($ela - $fe) / (1.01346 * $r * (2 - pow(1 + ((12 * pow($v['ela'] , 2)) / pow(M_PI , 2)),0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy048($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P5'
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * 1.01346 * $r * (1.5 - (0.5 * pow(1 + ((12 * pow($ela , 2)) / pow(M_PI , 2)),0.5))));
        $v['nlo'] = $fn + (1.01346 * $r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / (1.01346 * $r);
        $t = (1.01346 * $r * (1.5 - (0.5 * pow(1 + ((12 * pow($v['ela'] , 2)) / pow(M_PI , 2)),0.5))));
        $v['nlo'] = $lo0 + (($ela - $fe) / $t);
    }
    $v['h']=$h;
    return $v;
}

function proy049($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P6
    if ($di){
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = ((4 - pow((1 + pow($t0 , 2)) , 0.5)) * $t0) - Log($t0 + pow((1 + pow($t0 , 2)) , 0.5)) - (2.14714 * Sin($ela));
            $dtp = 4 - pow((1 + pow($t0 , 2)) , 0.5);
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i === 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + (1.01346 * $r * ($nlo - $lo0) * (2 - pow((1 + pow($ti , 2)) , 0.5)));
        $v['nlo'] = $fn + (0.9191 * $r * $ti);
    }else{
        $ti = ($nlo - $fn) / (0.9191 * $r);
        $v['ela'] = Asin((((4 - pow((1 + pow($ti , 2)) , 0.5)) * $ti) - Log($ti + pow((1 + pow($ti , 2)) , 0.5))) / 2.14714);
        $v['nlo'] = $lo0 + (($ela - $fe) / (1.01346 * $r * (2 - pow((1 + pow($ti , 2)) , 0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy050($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PUTNINS P6'
    if ($di) {
        $t0 = $ela;
        $i = 1;
        while(true){
            $dt = ((6 - pow((1 + pow($t0 , 2)) , 0.5)) * $t0) - Log($t0 + pow((1 + pow($t0 , 2)) , 0.5)) - (5.61125 * Sin($ela));
            $dtp = 6 - pow((1 + pow($t0 , 2)) , 0.5);
            $ti = $t0 - ($dt / $dtp);
            $i++;
            if (Abs($t0 - $ti) < 0.000000000001 || $i === 500){
                break;
            }
            $t0 = $ti;
        }
        $v['ela'] = $fe + (0.44329 * $r * ($nlo - $lo0) * (2 - pow((1 + pow($ti , 2)) , 0.5)));
        $v['nlo'] = $fn + (0.80404 * $r * $ti);
    }else{
        $ti = ($nlo - $fn) / (0.80404 * $r);
        $v['ela'] = Asin((((6 - pow((1 + pow($ti , 2)) , 0.5)) * $ti) - Log($ti + pow((1 + pow($ti , 2)) , 0.5))) / 5.61125);
        $v['nlo'] = $lo0 + (($ela - $fe) / (0.44329 * $r * (2 - pow((1 + pow($ti , 2)) , 0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy112($di, $la1, $la0, $lo0, $fe, $fn, $ela, $nlo, $h){
    //Rectangular Polyconic
    if ($di){
        if (abs($la1) > 0){
            $a = Tan(0.5 * ($nlo - $lo0) * Sin($la1)) * (1 / Sin($la1));
        }else{
            $a = 0.5 * ($nlo - $lo0);
        }
        $b = 2 * Atan($a * Sin($ela));
        if (abs($ela) > 0){
            $v['ela'] = $fe + (1 / Tan($ela)) * Sin($b);
            $v['nlo'] = $fn + $ela - $la0 + (1 - Cos($b)) * (1 / Tan($ela));
        }else{
            $v['ela'] = $fe + 2 * $a;
            $v['nlo'] = $fn - $la0;
        }
    }else{
        $x = $ela - $fe;
        $y = $nlo - $fn;
        if (Abs($y + $la0) < 0.000000000001){
            if (Sin($la0) > 0){
                $v['ela'] = 2 * Atan(0.5 * $x * Sin($la0)) / Sin($la0);
            }else{
                $v['ela'] = $x;
            }
            $v['nlo'] = 0;
        }else{
            $k = pow($x , 2) + pow($y , 2);
            $phi = 0;
            $i = 1;
            while(true){
                $phia = $phi;
                $j = $k - 2 * $y * $phia + pow($phia , 2);
                $Ja = $j;
                $dphi = ($Ja * Tan($phia) + 2 * ($phia - $y)) / (2 + ($Ja * (1 / Cos($phia)) * $phia) + (2 * Tan($phia) * ($phia - $y)));
                $phi = $phia - $dphi;
                if (Abs($dphi) < 0.000000000001 || $i > 300){
                    break;
                }
                $i++;
            }
            $b = $x * Tan($phi);
            if (Abs($y) < Abs($phi + (1 / Tan($phi)))) {
                $a = Tan(0.5 * Asin($b)) / Sin($phi);
            }else{
                $a = Tan(0.5 * Acos($b) + M_PI_4) / Sin($phi);
            }
            $v['ela'] = $phi;
            if (Sin($la0) > 0){
                $v['nlo'] = 2 * Atan($a * Sin($la0)) / Sin($la0);
            }else{
                $v['nlo'] = 2 * $a;
            }
        }
    }
    $v['h']=$h;
    return $v;
}

function proy084($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Savard Egg
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $fn + $r * ($ela + 0.523598775598299 * pow($ela / 1.5707963267949,3));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy084(True, $lo0, $fe, $fn, $r, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy084(True, $lo0, $fe, $fn, $r, $la + $lae, $lo,$h);
            $rlo = proy084(True, $lo0, $fe, $fn, $r, $la, $lo + $loe,$h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy135($di, $ela, $nlo, $h){
    //Siemon
    $c = pow(M_PI / (2 * pow(2 , 0.5)),0.5);
    if ($di){
        $v['ela'] = ($nlo * Cos($ela)) / ($c * Cos($ela / 2));
        $v['nlo'] = 2 * $c * Sin($ela / 2);
    }else{
        $v['ela'] = 2 * Asin($nlo / (2 * $c));
        $v['nlo'] = ($ela * $c * Cos($v['ela'] / 2)) / Cos($v['ela']);
    }
    $v['h']=$h;
    return $v;
}

function proy104($CS, $di, $k, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Simple equal area homotopy - Cilindrical equal area to sinusoidal
    //CS - True: Cilindrical equal area To Sinusoidal , False: Sinusoidal To cilindrical equal area
    $t1 = pow(($k + (1 - $k) * Cos($la0)) / ($k + (1 - $k) * (1 / Cos($la0))),0.5);
    $t2 = pow(($k + (1 - $k) * (1 / Cos($la0))) / ($k + (1 - $k) * Cos($la0)),0.5);
    if ($di){
        if ($CS){
            $v['ela'] = $fe + ($t1 * $r * ($nlo - $lo0) * pow(1 - pow($k , 2) * pow(Sin($ela) , 2),0.5));
            $v['nlo'] = $fn + ($t2 * $r * Asin($k * Sin($ela)) / $k);
        }else{
            $v['ela'] = $fe + ($t2 * (($r * ($nlo - $lo0) * Cos($ela) * Cos($la0)) / (Cos($k * $ela))));
            $v['nlo'] = $fn + ($r * $t1 * Sin($k * $ela) * (1 / Cos($la0))) / $k;
        }
    }else{
        if (CS) {
            $v['ela'] = Asin(Sin(($k * ($nlo - $fn)) / ($r * $t2)) / $k);
            $v['nlo'] = $lo0 + (($ela - $fe) / ($t1 * $r * pow(1 - (pow($k , 2) * pow(Sin($v['ela']) , 2)),0.5)));
        }else{
            $v['ela'] = Asin(($k * ($nlo - $lo0) * Cos($lo0)) / ($r * $t1)) / $k;
            $v['nlo'] = $lo0 + ((($ela - $fe) * Cos($k * $v['ela'])) / ($t2 * $r * Cos($v['ela']) * Cos($la0)));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy096($di, $ab, $t, $la0, $ela, $nlo, $h){
    //Sinucyli
    $k = pow($t , 0.5);
    $a = $k + (1 - $k) * Cos($la0);
    $b = $k + (1 - $k) / Cos($la0);
    $aa = pow($a / $b,0.5);
    $bb = pow($b / $a,0.5);
    if ($di){
        if ($ab) {
            $v['ela'] = Asin($k * Sin($ela)) / ($k * $bb);
            $v['nlo'] = $nlo * $aa * (1 - (pow($k , 2) * pow(Sin($ela) , 2)));
        }else{
            $v['ela'] = ($k * $bb * Sin($k * $ela)) / Cos($la0);
            $v['nlo'] = ($nlo * Cos($ela) * Cos($la0)) / ($aa * Cos($k * $ela));
        }
    }else{
        if ($ab){
            $v['ela'] = Asin(Sin($ela * $k * $bb) / $k);
            $v['nlo'] = $nlo / ($aa * (1 - (pow($k , 2) * pow(Sin($v['ela']) , 2))));
        }else{
            $v['ela'] = Asin(($ela * Cos($la0)) / ($k * $bb)) / $k;
            $v['nlo'] = ($nlo * $aa * Cos($k * $v['ela'])) / (Cos($v['ela']) * Cos($la0));
        }
    }
    $v['h']=$h;
    return $v;
}

function proy097($di, $lo0, $r, $ela, $nlo, $h){
    //Snyder minimum-error flat-pole
    $b1 = 1.24126;
    $b3 = 0.3197;
    $b5 = -0.00768;
    if ($di){
        $t1 = $b1 * Sin($ela);
        $t2 = $b3 * (pow($ela , 2) * Sin($ela) - 2 * $ela * Cos($ela) - 2 * Sin($ela));
        $t3 = $b5 * (pow($ela , 3) * ($ela * Sin($ela) + 4 * Cos($ela)) - 12 * (pow($ela , 2) * Sin($ela) + 2 * $ela * Cos($ela) - 2 * Sin($ela)));
        $v['ela'] = ($r * ($nlo - $lo0)) / ($b1 + $b3 * pow($ela , 2) + $b5 * pow($ela , 4));
        $v['nlo'] = ($t1 + $t2 + $t3) / $r;
    }else{
        $lat = 0;
        $i = 1;
        while(true){
            $lata = $lat;
            $t2 = $b3 * (pow($lata , 2) * Sin($lata) - 2 * $lata * Cos($lata) - 2 * Sin($lata));
            $t3 = $b5 * (pow($lata , 3) * ($lata * Sin($lata) + 4 * Cos($lata)) - 12 * (pow($lata , 2) * Sin($lata) + 2 * $lata * Cos($lata) - 2 * Sin($lata)));
            $lat = Asin(($r * $nlo - $t2 - $t3) / $b1);
            if (Abs($lata - $lat) < 0.000000000001 || $i > 500){
                break;
            }
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lo0 + ($ela * ($b1 + $b3 * pow($lat , 2) + $b5 * pow($lat , 4)) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy098($di, $lo0, $r, $ela, $nlo, $h){
    //Snyder minimum error pointed pole
    $a1 = 1.27326;
    $a3 = -0.4222;
    $a5 = -0.0293;
    if ($di){
        $v['ela'] = ($r * ($nlo - $lo0) * Cos($ela)) / ($a1 + 3 * $a3 * pow($ela , 2) + 5 * $a5 * pow($ela , 4));
        $v['nlo'] = $r * ($a1 * $ela + $a3 * pow($ela , 3) + $a5 * pow($ela , 5));
    }else{
        $lat = 0;
        $i = 1;
        while(true){
            $lata = $lat;
            $lat = (($nlo / $r) - $a3 * pow($lata , 3) - $a5 * pow($lata , 5)) / $a1;
            if (Abs($lata - $lat) < 0.000000000001 || $i > 500){
                break;
            }
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lo0 + (($ela * ($a1 + 3 * $a3 * pow($lat , 2) + 5 * $a5 * pow($lat , 4))) / ($r * Cos($lat)));
    }
    $v['h']=$h;
    return $v;
}

function epsg9809($di, $la0, $lo0, $k0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Stereographic Oblique - con la0=o Stereographic Equatorial
    $m0 = elipx5($e, $la0);
    $chi0 = flatconformeEL($e, $la0);
    if ($di){
        $chi = flatconformeEL($e, $ela);
        $aa = (2 * $a * $k0 * $m0) / (Cos($chi0) * (1 + (Sin($chi0) * Sin($chi)) + (Cos($chi0) * Cos($chi) * Cos($nlo - $lo0))));
        $v['ela'] = $aa * Cos($chi) * Sin($nlo - $lo0) + $fe;
        $v['nlo'] = $aa * (Cos($chi0) * Sin($chi) - Sin($chi0) * Cos($chi) * Cos($nlo - $lo0)) + $fn;
    }else{
        $ela = $ela - $fe;
        $nlo = $nlo - $fn;
        $p = pow(pow($ela , 2) + pow($nlo , 2),0.5);
        $c = 2 * Atan(($p * Cos($chi0)) / (2 * $a * $k0 * $m0));
        $chi = Asin(Cos($c) * Sin($chi0) + ($nlo * Sin($c) * Cos($chi0) / $p));
        $v['ela'] = finvlatconformeELcserie($e, $chi);
        $v['nlo'] = $lo0 + Atan(($ela * Sin($c)) / (($p * Cos($chi0) * Cos($c)) - ($nlo * Sin($chi0) * Sin($c))));
    }
    $v['h']=$h;
    return $v;
}

function proy076($di, $lac, $loc, $k0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Swiss Oblique Mercator
    $alfa = pow(1 + ((pow($e , 2) * pow(Cos($lac) , 4)) / (1 - pow($e , 2))),0.5);
    $B0 = Asin(Sin($lac) / $alfa);
    $k = Log(Tan(M_PI_4 + $B0 / 2)) - ($alfa * Log(Tan(M_PI_4 + $lac / 2))) + ($alfa * $e * 0.5 * Log((1 + $e * Sin($lac)) / (1 - $e * Sin($lac))));
    $Rc = $k0 * $a * pow(1 - pow($e , 2),0.5) / (1 - pow($e , 2) * pow(Sin($lac) , 2));
    if ($di){
        $S = $alfa * Log(Tan(M_PI_4 + $ela / 2)) - $alfa * $e * 0.5 * Log((1 + $e * Sin($ela)) / (1 - $e * Sin($ela))) + $k;
        $lap = 2 * (atan(pow(exp(1),$S)) - M_PI_4);
        $lop = $alfa * ($nlo - $loc);
        $lapp = Asin(Cos($B0) * Sin($lap) - Sin($B0) * Cos($lap) * Cos($lop));
        $lopp = Asin((Cos($lap) * Sin($lop)) / Cos($lapp));
        $v['ela'] = $fe + ($Rc * $lopp);
        $v['nlo'] = $fn + ($Rc * Log(Tan(M_PI_4 + $lapp / 2)));
    }else{
        $lapp = 2 * (Atan(exp(($nlo - $fn) / $Rc)) - M_PI_4);
        $lopp = ($ela - $fe) / $Rc;
        $lap = Asin(Cos($B0) * Sin($lapp) + Sin($B0) * Cos($lapp) * Cos($lopp));
        $lop = Asin(Cos($lapp) * Sin($lopp) / Cos($lap));
        $cc = ($k - Log(Tan(M_PI_4 + $lap / 2))) / $alfa;
        for ($i = 1 ; $i <= 6 ; $i++){
            $dp = ($cc + Log(Tan(M_PI_4 + $lap / 2)) - ($e / 2) * Log((1 + $e * Sin($lap)) / (1 - $e * Sin($lap)))) * (1 - pow($e , 2) * pow(Sin($lap) , 2)) * Cos($lap) / (1 - pow($e , 2));
            $lap = $lap - $dp;
        }
        $v['ela'] = $lap;
        $v['nlo'] = $loc + $lop / $alfa;
    }
    $v['h']=$h;
    return $v;
}

function proy099($di, $ela, $nlo, $h){
    //The Times
    if ($di){
        $t = Tan($ela / 2);
        $S = Sin($t * M_PI_4);
        $v['ela'] = 1.70711 * $t;
        $v['nlo'] = $nlo * (0.74482 - 0.34588 * pow($S , 2));
    }else{
        $v['ela'] = 2 * Atan($ela / 1.70711);
        $t = Tan($v['ela'] / 2);
        $S = Sin($t * M_PI_4);
        $v['nlo'] = $nlo / (0.74482 - 0.34588 * pow($S , 2));
    }
    $v['h']=$h;
    return $v;
}

function proy192($di, $n, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Tobler G1
    if ($di){
        $b = 1 - $n;
        $phi = Abs($ela);
        if ($ela === 0.0){
            $v['ela'] = $r * ($nlo - $lo0) + $fe;
        }else{
            $v['ela'] = $r * ($nlo - $lo0) * Cos($phi) * ((pow($phi , $b) * pow(Sin($phi) , $n)) / ($n * Sin($phi) + $b * $phi * Cos($phi))) + $fe;
        }
        $v['nlo'] = $r * pow($phi , $n) * pow(Sin($phi) , $b) * ($ela < 0 ? -1 : 1) + $fn;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy192(True, $n, $lo0, $fe, $fn, $r, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy192(True, $n, $lo0, $fe, $fn, $r, $la + $lae, $lo, $h);
            $rlo = proy192(True, $n, $lo0, $fe, $fn, $r, $la, $lo + $loe,$h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy092($di, $alfa, $k, $gama, $ela, $nlo, $h){
    //Tobler Hyperelliptical
    $g = 1 / fzeta(1, $alfa, $k);
    $m = (1.00000001) * $g;
    $aprox=array();
    for ($i = 1 ; $i <= 1000 ; $i++){
        $aprox[$i] = fzeta($i / 1000, $alfa, $k) * $m;
    }
    $ratio = 2 * fy(1, $aprox) / M_PI * $g / $gama;
    if ($di){
        $este = fy(Abs(Sin($ela)), $aprox);
        $norte = felliptic($este, $alfa, $k) * $nlo;
        $este = $este / $ratio;
        if ($ela >= 0.0){
            $v['ela'] = $este;
        }else{
            $v['ela'] = -$este;
        }
        $v['nlo'] = $norte;
    }else{
        $este = $ela * $ratio;
        if (Abs($este) < 1.0){
            $lat = Asin(fzeta(Abs($este), $alfa, $k) * $g);
            if ($este < 0.0){
                $lat = $lat * -1;
            }
        }
        $v['ela'] = $lat;
        $v['nlo'] = $nlo / felliptic(Abs($este), $alfa, $k);
    }
    $v['h']=$h;
    return $v;
}

function proy100($di, $la0, $ela, $nlo, $h){
    //Tobler Mercator
    $k0 = pow(Cos($la0) , 2);
    if ($di){
        $v['ela'] = $k0 * $nlo;
        $v['nlo'] = $k0 * Log(Tan(M_PI_4 + ($ela / 2)));
    }else{
        $v['ela'] = M_PI_2 - 2 * Atan(exp(-$nlo / $k0));
        $v['nlo'] = $ela / $k0;
    }
    $v['h']=$h;
    return $v;
}

function proy090($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Toblers alternate #1 to O.M.Miller Cylindrical I
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $fn + $r * $ela * (1 + (pow($ela , 2) / 6));
    }else{
        $lat = 0.0;
        $i=1;
        while(true){
            $lata = $lat;
            $lat = ($nlo - $fn) / ($r * (1 + (pow($lata , 2) / 6)));
            if ((Abs($lata - $lat) < 0.000000000001) || ($i > 500)){
                break;
            }
            $lata = $lat;
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lo0 + (($ela - $fe) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy091($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h) {
    //Toblers alternate #2 to O.M.Miller Cylindrical I
    if ($di) {
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $r * $ela * (1 + 1 / 6 * pow($ela , 2) + 1 / 24 * pow($ela , 4));
    }else{
        $lat = 0.0;
        $i=1;
        while(true){
            $lata = $lat;
            $lat = ($nlo - $fn) / ($r * (1 + (pow($lata , 2) / 6) + (pow($lata , 4) / 24)));
            if ((Abs($lata - $lat) < 0.000000000001) || ($i > 500)){
                break;
            }
            $lata = $lat;
            $i++;
        }
        $v['ela'] = $lat;
        $v['nlo'] = $lo0 + (($ela - $fe) / $r);
    }
    $v['h']=$h;
    return $v;
}

function proy006($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //PERSPECTIVA CILINDRICA TRANSVERSA
    if ($di){
        $b = Cos($ela) * Sin($nlo - $lo0);
        if ($b === 1.0 Or $b === -1.0) {
            $v['ela'] = 9999999 * $b;
        }else{
            $v['ela'] = ($r * $b / pow(1 - pow($b , 2),0.5)) + $fe;
        }
        $v['nlo'] = $r * Atan(Tan($ela) / Cos($nlo - $lo0)) + $fn;
    }else{
        if (Abs($ela) === 9999999) {
            $v['ela'] = 0.0;
            $v['nlo'] = Radianes(90) * ($ela < 0 ? -1 : 1);
        }else{
            $y = $ela;
            $x = $nlo;
            $la = 0.0;
            $lo = 0.0;
            $err2 = 0.0;
            $dla = 0.0;
            $dlo = 0.0;
            $i = 0.0;
            while(true){
                $p = proy006(True, $lo0, $fe, $fn, $r, $la, $lo,$h);
                $tx = $p['nlo'] - $x;
                $ty = $p['ela'] - $y;
                $h = pow($tx , 2) + pow($ty , 2);
                if ($h > $err2) {
                    $dla = $dla / 2;
                    $dlo = $dlo / 2;
                    $la = $la - $dla;
                    $lo = $lo - $dlo;
                }
                $err2 = $h;
                $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
                $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
                $rla = proy006(True,  $lo0, $fe, $fn, $r, $la + $lae, $lo,$h);
                $rlo = proy006(True,  $lo0, $fe, $fn, $r, $la, $lo + $loe,$h);
                $dyla = ($rla['ela'] - $p['ela']) / $lae;
                $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
                $dylo = ($rlo['ela'] - $p['ela']) / $loe;
                $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
                $D = $dylo * $dxla - $dyla * $dxlo;
                if ($D){
                    $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
                }else{
                    $t=1.0;
                }
                $dla = ($ty * $dxlo - $tx * $dylo) * $t;
                $dlo = ($tx * $dyla - $ty * $dxla) * $t;
                $la = $la + $dla;
                $lo = $lo + $dlo;
                if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                    break;
                }
                $i++;
            }
            $v['ela'] = $la;
            $v['nlo'] = $lo;
        }
    }
    $v['h']=$h;
    return $v;
}

function proy007($di, $h0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //LAMBERT TRANSVERSAL CYLINDRICAL EQUAL AREA
    $m0 = farcmerEqLat($a, $e, $la0);
    if ($ela > 0){
        $qp = fqEla($e, M_PI_2);
    }else{
        $qp = fqEla($e, -M_PI_2);
    }
    if ($di){
        $q = fqEla($e, $ela);
        $lab = flatautalicaElat($q, $qp);
        $labc = Atan(Tan($lab) / (Cos($nlo - $lo0)));
        $qc = $qp * Sin($labc);
        $laci = Asin($qc / 2);
        $indi = 1;
        while(true){
            $lac = $laci + (((1 - (pow($e , 2) * pow(Sin($laci) , 2))) / (2 * Cos($laci))) * (($qc / (1 - pow($e , 2))) - (Sin($laci) / (1 - (pow($e , 2) * pow(Sin($laci) , 2)))) + (Log((1 - ($e * Sin($laci))) / (1 + ($e * Sin($laci)))) / (2 * $e))));
            if (Abs($lac - $laci) < 0.000000000001 || $indi > 500){
                break;
            }
            $laci = $lac;
            $indi++;
        }
        $mc = farcmerEqLat($a, $e, $lac);
        $v['ela'] = $fe + ($a * ((Cos($lab) * Cos($lac) * Sin($nlo - $lo0)) / ($h0 * Cos($labc) * pow((1 - (pow($e , 2) * pow(Sin($lac) , 2))) , 0.5))));
        $v['nlo'] = $fn + ($h0 * ($mc - $m0));
    }else{
        $mc = $m0 + ($nlo / $h0);
        $uc = flatrecAEM($a, $e, $mc);
        $e1 = fexentPrima($e);
        $lac = flatLatRec26($e1, $uc);
        $qc = fqEla($e, $lac);
        $labc = flatautalicaElat($qc, $qp);
        $labcp = -Asin(($h0 * $ela * Cos($labc) * pow((1 - (pow($e , 2) * pow(Sin($lac) , 2))) , 0.5)) / ($a * Cos($lac)));
        $lab = Asin(Cos($labcp) * Sin($labc));
        $qc = $qp * Sin($lab);
        $laci = Asin($qc / 2);
        $indi = 1;
        while(true){
            $lac = $laci + ((pow((1 - (pow($e , 2) * pow(Sin($laci) , 2))) , 0.5) / (2 * Cos($laci))) * (($qc / (1 - pow($e , 2))) - (Sin($laci) / (1 - (pow($e , 2) * pow(Sin($laci) , 2)))) + ((1 / (2 * $e)) * Log((1 - ($e * Sin($laci))) / (1 + ($e * Sin($laci)))))));
            if (Abs($lac - $laci) < 0.000000000001 || $indi > 500){
                break;
            }
            $laci = $lac;
            $indi++;
        }
        $v['ela'] = $lac;
        $v['nlo'] = $lo0 - Atan(Tan($labcp) / Cos($labc));
    }
    $v['h']=$h;
    return $v;
}

function proy008($di, $h0, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //TRANSVERSE LAMBERT CYLINDRICAL EQUAL AREA SPHERICAL
    if ($di){
        $v['ela'] = $fe + (($r / $h0) * Cos($ela) * Sin($nlo - $lo0));
        $v['nlo'] = $fn + (($r / $h0) * (Atan(Tan($ela) / Cos($nlo - $lo0)) - $la0));
    }else{
        $D = ($nlo / ($r * $h0)) + $la0;
        $v['ela'] = Asin(pow((1 - pow(($h0 * $ela / $r) , 2)) , 0.5) * Sin($D));
        $v['nlo'] = $lo0 + Atan(($h0 * $ela / $r) / (pow((1 - pow(($h0 * $ela / $r) , 2)) , 0.5) * Cos($D)));
    }
    $v['h']=$h;
    return $v;
}

function proy001($di, $k0, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //TRANSVERSA MERCATOR (Spherical)
    if ($di){
        $b = Cos($ela) * Sin($nlo - $lo0);
        $v['ela'] = $r * $k0 * Log((1 + $b) / (1 - $b)) / 2;
        $v['nlo'] = $r * $k0 * (Atan(Tan($ela) / Cos($nlo - $lo0)) - $la0);
    }else{
        $D = $nlo / ($r * $k0) + $la0;
        $v['ela'] = Asin(Sin($D) / cosh($ela / ($r * $k0)));
        $v['nlo'] = $lo0 + Atan(sinh($ela / ($r * $k0)) / Cos($D));
    }
    $v['h']=$h;
    return $v;
}

function proy077($di, $t1, $t2, $t3, $t4, $t5, $t6, $ela, $nlo, $h){
    //Transverse Mercator 27
    if ($di){
        $las = ($ela * (180 / M_PI)) * 3600;
        $los = ($nlo * (180 / M_PI)) * 3600;
        $s1 = 30.92241724 * Cos($ela) / pow(1 - 0.006768658 * pow(Sin($ela) , 2),0.5) * ($t2 - $los - 3.9174 * pow(($t2 - $los) / pow(10 , 4),3));
        $sm = $s1 + 4.0831 * pow($s1 / pow(10 , 5),3);
        $la1 = $las + (25.52381 / pow(10 , 10)) * pow($sm , 2) * (1 - 0.006768658 * pow(Sin($ela) , 2)) * Tan($ela);
        $La1r = ($la1 / 3600) * (M_PI / 180);
        $la2 = $las + (25.52381 / pow(10 , 10)) * pow($sm , 2) * pow(1 - 0.006768658 * pow(Sin($La1r) , 2),2) * Tan($La1r);
        $La2r = ($la2 / 3600) * (M_PI / 180);
        $Lg = intval($la2 / 3600);
        $Lm = intval((($la2 / 3600) - $Lg) * 60);
        $La2m = $Lg * 60 + $Lm;
        $La2s = (((($la2 / 3600) - $Lg) * 60) - $Lm) * 60;
        $v['ela'] = $t1 + 3.28083333 * $sm * $t5 + pow(3.28083333 * $sm * $t5 / pow(10 , 5),3) * $t6;
        $v['nlo'] = 101.2794065 * $t5 * (60 * ($La2m - $t3) + $La2s - $t4 - (1052.893882 - (4.483344 - 0.02352 * pow(Cos($La2r) , 2)) * pow(Cos($La2r) , 2)) * Sin($La2r) * Cos($La2r));
    }else{
        $Sg = $ela - $t1 - $t6 * pow(($ela - $t1) / pow(10 , 5),3);
        $sm = (0.3048006099 / $t5) * ($ela - $t1 - $t6 * pow($Sg / pow(10 , 5),3));
        $T3s = $t3 * 60;
        $wm = $t4 + (0.009873675553 / $t5) * $nlo;
        $ws = $T3s + $t4 + (0.009873675553 / $t5) * $nlo;
        $w = ($ws / 3600) * (M_PI / 180);
        $La0s = $wm + (1047.54671 + (6.19276 + 0.050912 * pow(Cos($w) , 2)) * pow(Cos($w) , 2)) * Sin($w) * Cos($w);
        $lam = (($T3s + $La0s) / 3600) * (M_PI / 180);
        $las = $La0s - 25.52381 * pow(1 - 0.006768658 * pow(Sin($lam) , 2),2) * pow($sm / pow(10 , 5),2) * Tan($lam);
        $S0 = $sm - 4.0831 * pow($sm / pow(10 , 5),3);
        $s1 = $sm - 4.0831 * pow($S0 / pow(10 , 5),3);
        $Lar = (($T3s + $las) / 3600) * (M_PI / 180);
        $lo1 = ($s1 * pow(1 - 0.006768658 * pow(Sin($Lar) , 2),0.5)) / (30.92241724 * Cos($Lar));
        $lo0 = $lo1 + 3.9174 * pow($lo1 / pow(10 , 4),3);
        $v['ela'] = $Lar;
        $v['nlo'] = $t2 - $lo1 - 3.9174 * pow($lo0 / pow(10 , 4),3);
        $v['nlo'] = ($v['nlo'] / 3600) * (M_PI / 180);
    }
    $v['h']=$h;
    return $v;
}

function epsg9808($di, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //TRANSVERSA MERCATOR (South Orientated)
    $e2 = f2exentricidadE($e);
    $am0 = farcmerEqLat($a, $e, $la0);
    if ($di){
        $t = pow(Tan($ela) , 2);
        $aa = ($nlo - $lo0) * Cos($ela);
        $rv = fradiocurvaturaverticalAEL($a, $e, $ela);
        $c = (pow($e , 2) * pow(Cos($ela) , 2)) / (1 - pow($e , 2));
        $am = farcmerEqLat($a, $e, $ela);
        $v['ela'] = $fe - ($k0 * $rv * ($aa + (((1 - $t + $c) * pow($aa , 3)) / 6) + (((5 - (18 * $t) + pow($t , 2) + (72 * $c) - (58 * pow($e2 , 2))) * pow($aa , 5)) / 120)));
        $ter1 = (((5 - $t + (9 * $c) + (4 * pow($c , 2))) * pow($aa , 4)) / 24);
        $ter2 = (((61 - (58 * $t) + pow($t , 2) + (600 * $c) - (330 * pow($e2 , 2))) * pow($aa , 6)) / 720);
        $v['nlo'] = $fn - ($k0 * ($am - $am0 + ($rv * Tan($ela) * ((pow($aa , 2) / 2) + $ter1 + $ter2))));
    }else{
        $e1 = fexentPrima($e);
        $am = $am0 - (($nlo - $fn) / $k0);
        $lr = flatrecAEM($a, $e, $am);
        $la1 = flatLatRec26($e1, $lr);
        $p = fradiocurvaturameridianoAEL($a, $e, $la1);
        $rv = fradiocurvaturaverticalAEL($a, $e, $la1);
        $t = pow(Tan($la1) , 2);
        $c = pow($e2 , 2) * pow(Cos($la1) , 2);
        $D = -($ela - $fe) / ($rv * $k0);
        $v['ela'] = $la1 - (($rv * Tan($la1) / $p) * ((pow($D , 2) / 2) - (((5 + (3 * $t) + (10 * $c) - (4 * pow($c , 2)) - (9 * pow($e2 , 2))) * pow($D , 4)) / 24) + (((61 + (90 * $t) + (298 * $c) + (45 * pow($t , 2)) - (252 * pow($e2 , 2)) - (3 * pow($c , 2))) * pow($D , 6)) / 720)));
        $v['nlo'] = $lo0 + (($D - ((1 + (2 * $t) + $c) * pow($D , 3) / 6) + (((5 - (2 * $c) + (28 * $t) - (3 * pow($c , 2)) + (8 * pow($e2 , 2)) + (24 * pow($t , 2))) * pow($D , 5)) / 120)) / Cos($la1));
    }
    $v['h']=$h;
    return $v;
}

function epsg9824($di, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
//TRANSVERSA MERCATOR ZONE GRID SYSTEM
$e2 = f2exentricidadE($e);
$b = fsemimenorAE($a,$e);
if ($di){
    $ela = Abs($ela);
    $aa = 1 + (3 / 4) * pow($e , 2) + (45 / 64) * pow($e , 4) + (175 / 256) * pow($e , 6) + (11025 / 16348) * pow($e , 8) + (43659 / 65536) * pow($e , 10);
    $bb = (3 / 4) * pow($e , 2) + (15 / 16) * pow($e , 4) + (525 / 512) * pow($e , 6) + (2205 / 2048) * pow($e , 8) + (72765 / 65536) * pow($e , 10);
    $cc = (15 / 64) * pow($e , 4) + (105 / 256) * pow($e , 6) + (2205 / 4096) * pow($e , 8) + (10395 / 16348) * pow($e , 10);
    $dd = (35 / 512) * pow($e , 6) + (315 / 2048) * pow($e , 8) + (31185 / 131072) * pow($e , 10);
    $EE = (315 / 16384) * pow($e , 8) + (3465 / 65536) * pow($e , 10);
    $FF = (693 / 131072) * pow($e , 10);
    $B0 = $a * (1 - pow($e , 2)) * ($aa * $ela - ($bb / 2) * Sin(2 * $ela) + ($cc / 4) * Sin(4 * $ela) - ($dd / 6) * Sin(6 * $ela) + ($EE / 8) * Sin(8 * $ela) - ($FF / 10) * Sin(10 * $ela));
    $l = $lo0 - $nlo;
    $n = $a / pow(1 - pow($e , 2) * pow(Sin($ela) , 2),0.5);
    $a1 = $n * Cos($ela);
    $A2 = -(1 / 2) * $n * pow(Cos($ela) , 2) * Tan($ela);
    $A3 = -(1 / 6) * $n * pow(Cos($ela) , 3) * (1 - pow(Tan($ela) , 2) + pow($e2 , 2) * pow(Cos($ela) , 2));
    $A4 = (1 / 24) * $n * pow(Cos($ela) , 4) * Tan($ela) * (5 - pow(Tan($ela) , 2) + 9 * pow($e2 , 2) * pow(Cos($ela) , 2));
    $A5 = (1 / 120) * $n * pow(Cos($ela) , 5) * (5 - 18 * pow(Tan($ela) , 2) + pow(Tan($ela) , 4));
    $v['ela'] = $B0 - $A2 * pow($l , 2) + $A4 * pow($l , 4) + $fe;
    $v['nlo'] = $a1 * $l - $A3 * pow($l , 3) + $A5 * pow($l , 5) + $fn;
}else{
    $ela = $ela - $fe;
    $nlo = $nlo - $fn;
    $NN = ($a - $b) / ($a + $b);
    $p2 = 3 / 2 * $NN - 27 / 32 * pow($NN , 3) + 269 / 512 * pow($NN , 5);
    $p4 = 21 / 16 * pow($NN , 2) - 55 / 32 * pow($NN , 4);
    $p6 = 151 / 96 * pow($NN , 3) - 417 / 128 * pow($NN , 5);
    $p8 = 1097 / 512 * pow($NN , 4);
    $p10 = 8011 / 2560 * pow($NN , 5);
    $A0 = 1 / ($NN + 1) * (1 + 1 / 4 * pow($NN , 2) + 1 / 64 * pow($NN , 4));
    $fb = $ela / ($a * $A0);
    $fa = $fb + $p2 * Sin(2 * $fb) + $p4 * Sin(4 * $fb) + $p6 * Sin(6 * $fb) + $p8 * Sin(8 * $fb) + $p10 * Sin(10 * $fb);
    $Nf = $a / pow(1 - pow($e , 2) * pow(Sin($fa) , 2),0.5);
    $B1 = 1 / ($Nf * Cos($fa));
    $B2 = Tan($fa) / (2 * pow($Nf , 2) * Cos($fa));
    $B3 = (1 + 2 * pow(Tan($fa) , 2) + pow($e2 , 2) * pow(Cos($fa) , 2)) / (6 * pow($Nf , 3) * Cos($fa));
    $B4 = (Tan($fa) * (5 + 6 * pow(Tan($fa) , 2) + pow($e2 , 2) * pow(Cos($fa) , 2))) / (24 * pow($Nf , 4) * Cos($fa));
    $b5 = (5 + 28 * pow(Tan($fa) , 2) + 24 * pow(Tan($fa) , 4)) / (120 * pow($Nf , 5) * Cos($fa));
    $d1 = Cos($fa) * (1 + pow($e2 ^ 2) * pow(Cos($fa) , 2));
    $d2 = -1 / 2 * pow(Cos($fa) , 2) * Tan($fa) * (1 + 4 * pow($e2 , 2) * pow(Cos($fa) , 2));
    $v['ela'] = ($fa - $B2 * $d1 * pow($nlo , 2) + ($B4 * $d1 + pow($B2 , 2) * $d2) * pow($nlo , 4));
    $v['nlo'] = $lo0 - ($B1 * $nlo - $B3 * pow($nlo , 3) + $b5 * pow($nlo , 5));
}
$v['h']=$h;
return $v;
}

function proy145($di, $la1, $la2, $la0, $lo0, $fe, $fn, $ela, $nlo, $h){
    //Trapezoidal
    $n1 = (Cos($la1) - Cos($la2)) / ($la1 - $la2);
    $n0 = ($la2 * Cos($la1) - $la1 * Cos($la2)) / ($la1 - $la2);
    if ($di){
        $v['ela'] = $fe + $ela * ($nlo - $lo0) * ($n1 - $n0);
        $v['nlo'] = $fn + $ela - $la0;
    }else{
        $v['ela'] = $nlo - $fn + $la0;
        $v['nlo'] = (($ela - $fe) / ($v['ela'] * ($n1 - $n0))) + $lo0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9816($di, $la0, $lo0, $fe, $fn, $ela, $nlo, $h){
    //Tunisia Mining Grid
    //la0 y lo0 en grads - lo0 referido al este de Paris
    $ela = grados($ela) * 1.111111111;
    $nlo = grados($nlo) * 1.111111111 - 2.5969213;
    $lo0 = grados($lo0) * 1.111111111 - 2.5969213;
    if ($di){
        if ($ela > $la0){
            $a = 0.010015;
        }else{
            $a = 0.01002;
        }
        $v['ela'] = $fe + (($nlo - $lo0) / 0.012185);
        $v['nlo'] = $fn + (($ela - $la0) / $a);
    }else{
        if ($nlo > $fn){
            $a = 0.010015;
        }else{
            $a = 0.01002;
        }
        $v['ela'] = $la0 + (($nlo - $fn) * $a);
        $v['nlo'] = $lo0 + (($ela - $fe) * 0.012185);
    }
    $v['h']=$h;
    return $v;
}

function proy146($di, $k0, $la0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //Universal Polar Stereographic (UPS)
    $k = pow(pow(1 - $e,1 - $e)  * pow(1 + $e,1 + $e),0.5);
    if ($di){
        $p = pow((1 + $e * Sin($ela)) / (1 - $e * Sin($ela)),$e / 2);
        $cChi = (2 * Cos($ela)) / (((1 + Sin($ela)) / $p) + ((1 - Sin($ela)) / $p));
        $sChi = (((1 + Sin($ela)) / $p) - ((1 - Sin($ela)) / $p)) / (((1 + Sin($ela)) / $p) + ((1 - Sin($ela)) / $p));
        $v['ela'] = $fe + ((2 * $a * Sin($nlo - $lo0) * $cChi) / ($k * (1 + $sChi))) * $k0;
        $v['nlo'] = $fn + $k0 * ((-2 * $a * Cos($nlo - $lo0) * $cChi) / ($k * (1 + $sChi)));
    }else{
        $x = ($ela - $fe) / $k0;
        if ($la0 < 0){
            $y = ($nlo - $fn) / -$k0;
        }else{
            $y = ($nlo - $fn) / $k0;
        }
        $r2 = pow(($k * $x) / (2 * $a),2) + pow(($k * $y) / (2 * $a),2);
        $cChi = (2 * pow($r2 , 0.5)) / (1 + $r2);
        $sChi = (1 - $r2) / (1 + $r2);
        $si = $sChi;
        $i = 1;
        while(true){
            $sia = $si;
            $p = pow((1 + $e * $sia) / (1 - $e * $sia),$e / 2);
            $sPhi = ((1 + $sChi) * pow($p , 2) - (1 - $sChi)) / ((1 + $sChi) * pow($p , 2) + (1 - $sChi));
            if (Abs($sia - $si) < 0.000000000001 || $i > 300){
                break;
            }
            $i++;
        }
        $cPhi = ((((1 + $sPhi) / $p) + ((1 - $sPhi) / $p)) / 2) * $cChi;
        $v['ela'] = Atan($sPhi / $cPhi);
        if (Abs($y) > 0){
            $v['nlo'] = Atan($x / -$y) + $lo0;
        }else{
            $v['nlo'] = M_PI_2;
        }
    }
    $v['h']=$h;
    return $v;
}

function proy059($di, $n, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Urmayev Flat-Polar Sinusoidal Series
    $m = 2 * pow(3 , 1 / 4) / 3;
    if ($di){
        $ti = Asin($n * Sin($ela));
        $v['ela'] = $fe + ($r * $m * ($nlo - $lo0) * Cos($ti));
        $v['nlo'] = $fn + ($r * (3 * $ti) / ($m * $n));
    }else{
        $ti = (($nlo - $fn) * $m * $n) / (3 * $r);
        $v['ela'] = Asin(Sin($ti) / $n);
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * $m * Cos($ti)));
    }
    $v['h']=$h;
    return $v;
}

function proy058($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    // Urmayev II   Polynomial Cilindrical
    if ($di){
        $Tita = pow($ela * (180 / (10 * M_PI)),2);
        $v['ela'] = $fe + ($r * ($nlo - $lo0));
        $v['nlo'] = $fn + ($r * $ela * (1 + ($Tita * ((188 / 48384) + ($Tita / 80640)))));
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy058(True, $lo0, $fe, $fn, $r, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy058(True, $lo0, $fe, $fn, $r, $la + $lae, $lo, $h);
            $rlo = proy058(True, $lo0, $fe, $fn, $r, $la, $lo + $loe, $h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy020($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Urmayev III Polynomial Cilindrical
    if ($di){
        $v['ela'] = $r * ($nlo - $lo0) + $fe;
        $v['nlo'] = $r * ((0.92813 * $ela) + ((1.11426 / 3) * pow($ela , 3))) + $fn;
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy020(True, $lo0, $fe, $fn, $r, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy020(True, $lo0, $fe, $fn, $r, $la + $lae, $lo,$h);
            $rlo = proy020(True, $lo0, $fe, $fn, $r, $la, $lo + $loe,$h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy063($di, $n, $q, $ela, $nlo, $h){
    //Urmayev V
    $m = 0.877382675301662;
    if ($di){
        $Tita = Asin($n * Sin($ela));
        $v['ela'] = $m * $nlo * Cos($Tita);
        $v['nlo'] = ($Tita / ($m * $n)) * (1 + (($q * pow($Tita , 2)) / 3));
    }else{
        $Tita = 0;
        $i = 1;
        while(true){
            $Atita = $Tita;
            $Tita = ($nlo * ($m * $n)) / (1 + (($q * pow($Atita , 2)) / 3));
            if ((Abs($Atita - $Tita) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = Asin(Sin($Tita) / $n);
        $v['nlo'] = $ela / ($m * Cos($Tita));
    }
    $v['h']=$h;
    return $v;
}

function proy177($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Van Der Grinten I
    if ($di){
        $a = 0.5 * Abs((M_PI / ($nlo - $lo0)) - (($nlo - $lo0) / M_PI));
        $Tir = Abs(Asin((2 * $ela) / M_PI));
        $g = Cos($Tir) / (Sin($Tir) + Cos($Tir) - 1);
        $p = $g * (2 / Sin($Tir) - 1);
        $q = pow($a , 2) + $g;
        if ($ela === 0.0){
            $v['ela'] = $r * ($nlo - $lo0) + $fe;
            $v['nlo'] = 0;
        }else if (Abs($ela) === M_PI_2 || $nlo === $lo0){
            $v['ela'] = 0;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * M_PI * $r * Tan($Tir / 2);
        }else{
            $v['ela'] = (M_PI * $r * (($a * ($g - pow($p , 2))) + pow(((pow($a , 2) * pow(($g - pow($p , 2)) , 2)) - ((pow($p , 2) + pow($a , 2)) * (pow($g , 2) - pow($p , 2)))) , 0.5)) / (pow($p , 2) + pow($a , 2))) * (($nlo - $lo0) < 0 ? -1 : 1) + $fe;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * ((M_PI * $r * ($p * $q - $a * pow((pow($a , 2) + 1) * (pow($p , 2) + pow($a , 2)) - pow($q , 2),0.5))) / (pow($p , 2) + pow($a , 2))) + $fn;
        }
    }else{
        $x = ($ela - $fe) / (M_PI * $r);
        $y = ($nlo - $fn) / (M_PI * $r);
        $c1 = $y * (1 + pow($x , 2) + pow($y , 2));
        $c2 = $c1 - 2 * pow($y , 2) + pow($x , 2);
        $c3 = -(2 * $c1) + 1 + (2 * pow($y , 2)) + pow((pow($x , 2) + pow($y , 2)) , 2);
        $D = (pow($y , 2) / $c3) + (((2 * pow($c2 , 3)) / (pow($c3 , 3)) - ((9 * $c1 * $c2) / pow($c3 , 2))) / 27);
        $a = ($c1 - (pow($c2 , 2) / (3 * $c3))) / $c3;
        $m = 2 * pow(-$a / 3,0.5);
        $ti = (1 / 3) * Acos((3 * $D) / ($a * $m));
        $v['ela'] = M_PI * (-$m * Cos($ti + (M_PI / 3)) - ($c2 / (3 * $c3))) * (($y < 0 ? -1 : 1));
        $v['nlo'] = $lo0 + ((M_PI * (pow($x , 2) + pow($y , 2) - 1 + pow(1 + 2 * (pow($x , 2) - pow($y , 2)) + pow(pow($x , 2) + pow($y , 2),2),0.5))) / (2 * $x));
    }
    $v['h']=$h;
    return $v;
}

function proy178($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Van der Grinten II
    if ($di){
        $b = Abs(2 * $ela / M_PI);
        $c = pow(1 - pow($b , 2),0.5);
        if ($nlo === $lo0){
            $v['ela'] = 0;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * M_PI * $r * $b / (1 + $c) + $fn;
        }else{
            $a = Abs((M_PI / ($nlo - $lo0)) - (($nlo - $lo0) / M_PI)) / 2;
            $x = ($c * pow(1 + pow($a , 2),0.5) - $a * pow($c , 2)) / (1 + pow($a , 2) * pow($b , 2));
            $v['ela'] = (($nlo - $lo0) < 0 ? -1 : 1) * M_PI * $r * $x + $fe;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * M_PI * $r * pow((1 - pow($x , 2) - (2 * $a * $x)) , 0.5);
        }
    }else{
        $v['ela'] = 0;
        $v['nlo'] = 0;
    }    
    $v['h']= $h;
    return $v;
}

function proy179($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){ 
    //Van der Grinten III
    if ($di){
        $b = Abs(2 * $ela / M_PI);
        $c = pow(1 - pow($b , 2),0.5);
        if ($nlo === $lo0 || $ela === 0.0){
            $v['ela'] = 0;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * M_PI * $r * $b / (1 + $c) + $fn;
        }else{
            $a = Abs((M_PI / ($nlo - $lo0)) - (($nlo - $lo0) / M_PI)) / 2;
            $y = $b / (1 + $c);
            $v['ela'] = (($nlo - $lo0) < 0 ? -1 : 1) * M_PI * $r * (pow(pow($a , 2) + 1 - pow($y , 2),0.5) - $a) + $fe;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * M_PI * $r * $y;
        }
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }    
    $v['h']=$h;
    return $v;
}

function proy180($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Van der Grinten IV
    if ($di){
        if ($ela === 0.0){
            $v['ela'] = $r * ($nlo - $lo0) + $fe;
            $v['nlo'] = 0;
        }else if (Abs($ela) === M_PI_2 || ($nlo - $lo0) === 0.0){
            $v['ela'] = 0;
            $v['nlo'] = $r * $ela + $fn;
        }else{
            $b = Abs(2 * $ela / M_PI);
            $c = (8 * $b - pow($b , 4) - 2 * pow($b , 2) - 5) / (2 * pow($b , 3) - 2 * pow($b , 2));
            $D = ((Abs($nlo - $lo0) - M_PI_2) < 0 ? -1 : 1) * pow((pow((((2 * ($nlo - $lo0)) / M_PI) + (M_PI / (2 * ($nlo - $lo0)))) , 2) - 4) , 0.5);
            $f = (pow(($b + $c) , 2) * (pow($b , 2) + (pow($c , 2) * pow($D , 2)) - 1)) + ((1 - pow($b , 2)) * ((pow($b , 2) * (pow(($b + (3 * $c)) , 2) + (4 * pow($c , 2)))) + (12 * $b * pow($c , 3)) + (4 * pow($c , 4))));
            $x = ($D * (pow($b + $c,2) + pow($c , 2) - 1) + 2 * pow($f , 0.5)) / (4 * pow($b + $c,2) + pow($D , 2));
            $v['ela'] = (($nlo - $lo0) < 0 ? -1 : 1) * M_PI * $r * $x / 2;
            $v['nlo'] = ($ela < 0 ? -1 : 1) * (M_PI * $r / 2) * pow(1 + $D * Abs($x) - pow($x , 2),0.5);
        }
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9838($di, $h0, $hv, $la0, $lo0, $a, $e, $ela, $nlo, $h){
    //Vertical Perspective
    if ($di){
        $v0 = fradiocurvaturaverticalAEL($a, $e, $la0);
        $v1 = fradiocurvaturaverticalAEL($a, $e, $ela);
        $UU = ($v1 + $h) * Cos($ela) * Sin($nlo - $lo0);
        $vv = ($v1 + $h) * ((Sin($ela) * Cos($la0)) - (Cos($ela) * Sin($la0) * Cos($nlo - $lo0))) + (pow($e , 2) * (($v0 * Sin($la0)) - ($v1 * Sin($ela))) * Cos($la0));
        $WW = ($v1 + $h) * ((Sin($ela) * Sin($la0)) + (Cos($ela) * Cos($la0) * Cos($nlo - $lo0))) + (pow($e , 2) * (($v0 * Sin($la0)) - ($v1 * Sin($ela))) * Sin($la0)) - ($v0 + $h0);
        $v['ela'] = ($UU * $hv) / ($hv - $WW);
        $v['nlo'] = ($vv * $hv) / ($hv - $WW);
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }
    $v['h']=$h;
    return $v;
}

function epsg9839($di, $h0, $hv, $la0, $lo0, $a, $e, $ela, $nlo, $h){
    //Vertical Perspective Orthographic case
    if($di){
        $v0 = fradiocurvaturaverticalAEL($a, $e, $la0);
        $v1 = fradiocurvaturaverticalAEL($a, $e, $ela);
        $v['ela'] = ($v1 + $h) * Cos($ela) * Sin($nlo - $lo0);
        $v['nlo'] = ($v1 + $h) * ((Sin($ela) * Cos($la0)) - (Cos($ela) * Sin($la0) * Cos($nlo - $lo0))) + (pow($e , 2) * (($v0 * Sin($la0)) - ($v1 * Sin($ela))) * Cos($la0));
    }else{
        $v['ela']=0;
        $v['nlo']=0;
    }
    $v['h']=$h;
    return $v;
}

function proy061($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Wagner II
    if ($di){
        $ti = Asin(0.88022 * Sin(0.8855 * $ela));
        $v['ela'] = $fe + (0.92483 * $r * ($nlo - $lo0) * Cos($ti));
        $v['nlo'] = $fn + (1.38725 * $r * $ti);
    }else{
        $ti = ($nlo - $fn) / (1.38725 * $r);
        $v['ela'] = Asin(Sin($ti) / 0.88022) / 0.8855;
        $v['nlo'] = $lo0 + (($ela - $fe) / (0.92483 * $r * Cos($ti)));
    }
    $v['h']=$h;
    return $v;
}

function proy062($di, $las, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Wagner III
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (Cos($las) / Cos(2 * $las / 3)) * Cos(2 * $ela / 3));
        $v['nlo'] = $fn + ($r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / $r;
        $v['nlo'] = $lo0 + (($ela - $fe) / ($r * (Cos($las) / Cos(2 * $las / 3)) * Cos(2 * $v['ela'] / 3)));
    }
    $v['h']=$h;
    return $v;
}

function proy083($di, $fe, $fn, $ela, $nlo, $h){
    //Wagner V
    if ($di){
        $Tita = $ela;
        $i = 1;
        while(true){
            $Atita = $Tita;
            $Dtita = -($Tita + Sin($Tita) - (3.00896 * Sin($ela))) / (1 + Cos($Tita));
            $Tita = $Atita + $Dtita;
            if ((Abs($Atita - $Tita) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = 0.90977 * $nlo * Cos($Tita / 2) + $fe;
        $v['nlo'] = 1.65014 * Sin($Tita / 2) + $fn;
    }else{
        $ela=$ela-$fe;
        $nlo=$nlo-$fn;
        $Tita = 2 * Asin($nlo / 1.65014);
        $v['ela'] = Asin(($Tita + Sin($Tita)) / 3.00895);
        $v['nlo'] = $ela / (0.90977 * Cos($Tita / 2));
    }
    $v['h']=$h;
    return $v;
}

function proy065($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Wagner VI
    if ($di){
        $v['ela'] = $fe + (($nlo - $lo0) * 1.8949 * $r * (-0.5 + pow((1 - 3 * pow(($ela / M_PI) , 2)) , 0.5)));
        $v['nlo'] = $fn + ($ela * 0.94745 * $r);
    }else{
        $v['ela'] = ($nlo - $fn) / (0.94745 * $r);
        $v['nlo'] = $lo0 + (($ela - $fe) / (1.8949 * $r * (-0.5 + pow((1 - 3 * pow(($v['ela'] / M_PI) , 2)) , 0.5))));
    }
    $v['h']=$h;
    return $v;
}

function proy051($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //WERENSKIOLD I
    if ($di){
        $ti = Asin((5 * pow(2 , 0.5) / 8) * Sin($ela));
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (Cos($ti) / Cos($ti / 3)));
        $v['nlo'] = $fn + ($r * M_PI * pow(2 , 0.5) * Sin($ti / 3));
    }else{
        $ti = 3 * Asin(($nlo - $fn) / ($r * M_PI * pow(2 , 0.5)));
        $v['ela'] = Asin(Sin($ti) / (5 * pow(2 , 0.5) / 8));
        $v['nlo'] = $lo0 + ((($ela - $fe) * Cos($ti / 3)) / ($r * Cos($ti)));
    }
    $v['h']=$h;
    return $v;
}

function proy168($di, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Wiechel
    if ($di){
        $nlo = $nlo - $lo0;
        $lam = Atan((Sin($nlo) * Cos($ela)) / (-Sin($ela)));
        $Sp = 1 - (Cos($nlo) * Cos($ela));
        $cp = pow(1 - pow(Cos($nlo) * Cos($ela),2),0.5);
        $v['ela'] = $r * (-Cos($lam) * $cp - Sin($lam) * $Sp) + $fe;
        $v['nlo'] = $r * (Sin($lam) * $cp - Cos($lam) * $Sp) + $fn;
    }else{
        $x = ($nlo - $fn) / $r;
        $y = ($ela - $fe) / $r;
        $Sp = (pow($x , 2) + pow($y , 2)) / -2;
        $cp = pow(-$Sp * (2 + $Sp),0.5);
        $a = $x * $Sp - $y * $cp;
        $b = $y * $Sp + $x * $cp;
        $D = pow(pow($a , 2) + pow($b , 2),0.5);
        if ($D === 0.0){
            $v['ela'] = 0;
        }else{
            $v['ela'] = Asin(($a * $cp) / $D);
        }
        $t1 = $D * (1 + $Sp);
        $t2 = $b * $cp;
        $v['nlo'] = $lo0 + (-Atan2($t2, $t1));
    }
    $v['h']=$h;
    return $v;
}

function proy053($di, $la0, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //WINKEL I
    if ($di){
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (Cos($la0) + Cos($ela)) / 2);
        $v['nlo'] = $fn + ($r * $ela);
    }else{
        $v['ela'] = ($nlo - $fn) / $r;
        $v['nlo'] = $lo0 + ((2 * ($ela - $fe)) / ($r * (Cos($la0) + Cos($v['ela']))));
    }
    $v['h']=$h;
    return $v;
}

function proy054($di, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Winkel II
    if ($di){
        $ti = 0.9 * $ela;
        $i = 1;
        while(true){
            $Ati = $ti;
            $fti = (2 * $ti) + Sin(2 * $ti) - (M_PI * Sin($ela));
            $Dti = 2 + (2 * Cos(2 * $ti));
            $ti = $Ati - ($fti / $Dti);
            if ((Abs($Ati - $ti) < 0.000000000001) || ($i > 500)){
                break;
            }
            $i++;
        }
        $v['ela'] = $fe + ($r * ($nlo - $lo0) * (Cos($ti) + Cos($la1)) / 2);
        $v['nlo'] = $fn + (M_PI * $r * (Sin($ti) + (2 * $ela / M_PI)) / 4);
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy054(True, $la1, $lo0, $fe, $fn, $r, $la, $lo, $h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy054(True, $la1, $lo0, $fe, $fn, $r, $la + $lae, $lo, $h);
            $rlo = proy054(True, $la1, $lo0, $fe, $fn, $r, $la, $lo + $loe, $h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function proy159($di, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h){
    //Winkel Tripel
    if ($di){
        $v = epsg1029(true, $la1, $lo0, $fe, $fn, $r, $ela, $nlo, $h);
        $EE = $v['ela'];
        $ne = $v['nlo'];
        $v = proy158(True, $lo0, 0, $fn, $fe, $r, $ela, $nlo, $h);
        $ea = $v['ela'];
        $na = $v['nlo'];
        $v['ela'] = ($ea + $EE) / 2;
        $v['nlo'] = ($na + $ne) / 2;

        /*
        $a=ACOS(COS($ela)*COS(0.5*$nlo));
        $ca=sin($a)/$a;
        $v['ela']=0.5*($nlo*COS($la1)+((2*COS($ela)*Sin(0.5*$nlo))/$ca));
        $v['nlo']=0.5*($ela+(Sin($ela)/$ca));
         * 
         */
    }else{
        $y = $ela;
        $x = $nlo;
        $la = 0.0;
        $lo = 0.0;
        $err2 = 0.0;
        $dla = 0.0;
        $dlo = 0.0;
        $i = 0.0;
        while(true){
            $p = proy159(True, $la1, $lo0, $fe, $fn, $r, $la, $lo,$h);
            $tx = $p['nlo'] - $x;
            $ty = $p['ela'] - $y;
            $h = pow($tx , 2) + pow($ty , 2);
            if ($h > $err2) {
                $dla = $dla / 2;
                $dlo = $dlo / 2;
                $la = $la - $dla;
                $lo = $lo - $dlo;
            }
            $err2 = $h;
            $lae = ($la > 0 ? 1 : -1) * 0.000000000001;
            $loe = ($lo > 0 ? 1 : -1) * 0.000000000001;
            $rla = proy159(True, $la1, $lo0, $fe, $fn, $r, $la + $lae, $lo,$h);
            $rlo = proy159(True, $la1, $lo0, $fe, $fn, $r, $la, $lo + $loe,$h);
            $dyla = ($rla['ela'] - $p['ela']) / $lae;
            $dxla = ($rla['nlo'] - $p['nlo']) / $lae;
            $dylo = ($rlo['ela'] - $p['ela']) / $loe;
            $dxlo = ($rlo['nlo'] - $p['nlo']) / $loe;
            $D = $dylo * $dxla - $dyla * $dxlo;
            if ($D){
                $t = (Abs($D) < 0.5 ? 0.5 : 1) / $D;
            }else{
                $t=1.0;
            }
            $dla = ($ty * $dxlo - $tx * $dylo) * $t;
            $dlo = ($tx * $dyla - $ty * $dxla) * $t;
            $la = $la + $dla;
            $lo = $lo + $dlo;
            if ((Abs($dla) < 0.000000000001 && Abs($dlo) < 0.000000000001) || $i > 300) {
                break;
            }
            $i++;
        }
        $v['ela'] = $la;
        $v['nlo'] = $lo;
    }
    $v['h']=$h;
    return $v;
}

function epsg9804($di, $k0, $lo0, $fe, $fn, $a, $e, $ela, $nlo, $h){
    //MERCATOR con el ecuador como paralelo estándar Variante A
    if ($di){
        $li = flatisometricaElat($e, $ela);
        $v['ela'] = $fe + ($a * $k0 * ($nlo - $lo0));
        $v['nlo'] = $fn + ($a * $k0 * $li);
    }else{
        $param = pow(exp(1) , ($fn - $nlo) / ($a * $k0));
        $lc = elipx3($param);
        $v['ela'] = finvlatconformeELcserie($e, $lc);
        $v['nlo'] = (($ela - $fe) / ($a * $k0)) + $lo0;
    }
    $v['h']=$h;
    return $v;
}
