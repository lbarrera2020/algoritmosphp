<?php
namespace App;

class Primo {
    protected $nprimo;

    public function __construct($nprimo) {
        $this->nprimo = $nprimo;
    }
    public function __get($name){
        if(property_exists($this, $name)){
            return $this->$name;
        }
        return null;
    }
    function esPrimo($numero) {
        if ($numero <= 1) {
            return false;
        }
        if ($numero == 2) {
            return true;
        }
        if ($numero % 2 == 0) {
            return false;
        }
        $limite = sqrt($numero);
        for ($i = 3; $i <= $limite; $i += 2) {
            if ($numero % $i == 0) {
                return false;
            }
        }
        return true;
    }
}
