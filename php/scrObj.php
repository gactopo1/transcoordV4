<?php


class scrObj {
    public $tipo;
    public $sistema;
    public $datum;
    public $semimayor;
    public $semimenor;
    public $aplanamiento;
    public $linunisemi;
    public $primeridiano;
    public $angunipri;
    public $geodesicas;
    public $proyeccion;
    public $falsoeste;
    public $falsonorte;
    public $elevacion;
    public $radioesfera;
    public $factorescala;
    public $longitudorigen;
    public $latitudorigen;
    public $paraleloestandar1;
    public $paraleloestandar2;
    public $azimuth;
    public $azimuthskew;
    public $angulorot;
    public $anguni;
    public $linuni;
    public $escuni;
    public $parametros;
    
    public function __construct() {
        $this->tipo = "";
        $this->sistema = "";
        $this->datum = "";
        $this->semimayor = 0.0;
        $this->semimenor = 0.0;
        $this->aplanamiento = 0.0;
        $this->linunisemi = 0.0;
        $this->primeridiano = 0.0;
        $this->angunipri = 0.0;
        $this->geodesicas = "";
        $this->proyeccion = "";
        $this->falsoeste = 0.0;
        $this->falsonorte = 0.0;
        $this->elevacion = 0.0;
        $this->radioesfera = 0.0;
        $this->factorescala = 0.0;
        $this->longitudorigen = 0.0;
        $this->latitudorigen = 0.0;
        $this->paraleloestandar1 = 0.0;
        $this->paraleloestandar2 = 0.0;
        $this->azimuth = 0.0;
        $this->azimuthskew = 0.0;
        $this->angulorot = 0.0;
        $this->anguni = 0.0;
        $this->linuni = 0.0;
        $this->escuni = 0.0;
        $this->parametros = "";
    }
}
