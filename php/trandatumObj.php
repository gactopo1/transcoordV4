<?php

class trandatumObj {
    public $codigo;
    public $trans;
    public $dx;
    public $dy;
    public $dz;
    public $xp;
    public $yp;
    public $zp;
    public $linuni;
    public $k;
    public $ds;
    public $escuni;
    public $rx;
    public $ry;
    public $rz;
    public $drx;
    public $dry;
    public $drz;
    public $anguni;
    public $param1;
    public $param2;
    public $inverso;
    
    public function __construct() {
        $this->codigo="";
        $this->trans="";
        $this->dx=0.0;
        $this->dy=0.0;
        $this->dz=0.0;
        $this->xp=0.0;
        $this->yp=0.0;
        $this->zp=0.0;
        $this->linuni=0.0;
        $this->k=0.0;
        $this->ds=0.0;
        $this->escuni=0.0;
        $this->rx=0.0;
        $this->ry=0.0;
        $this->rz=0.0;
        $this->drx=0.0;
        $this->dry=0.0;
        $this->drz=0.0;
        $this->anguni=0.0;
        $this->param1="";
        $this->param2="";
        $this->inverso = 0;
    }
}

