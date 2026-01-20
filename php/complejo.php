<?php

class complejo {
    public $real;
    public $imaginario;

    public function __construct($real, $imaginario) {
        $this->real = $real;
        $this->imaginario = $imaginario;
    }

    public function __toString(): string {
        return $this->real . " + " . $this->imaginario . "i";
    }
}
