<?php

class meshcode {
    public $mesh_code1;
    public $mesh_code2;
    public $mesh_code3;
    public $mod_latitude;
    public $mod_longitude;

    public function __construct($mc1, $mc2, $mc3, $mlat=0.0, $mlon=0.0) {
        $this->mesh_code1 = $mc1;
        $this->mesh_code2 = $mc2;
        $this->mesh_code3 = $mc3;
        $this->mod_latitude = $mlat;
        $this->mod_longitude = $mlon;
    }

    public function mesh_code123() {
        return $this->mesh_code1 * 10000 + $this->mesh_code2 * 100 + $this->mesh_code3;
    }

    public function mesh_code_str() {
        return sprintf("%04d-%02d-%02d", $this->mesh_code1, $this->mesh_code2, $this->mesh_code3);
    }
}
