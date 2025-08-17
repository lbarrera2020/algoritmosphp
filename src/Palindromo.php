<?php
namespace App;

class Palindromo {
    protected $palabra;

    public function __construct($palabra) {
        $this->palabra = $palabra;
    }
    public function __get($name){
        if(property_exists($this, $name)){
            return $this->$name;
        }
        return null;
    }
    function esPalindromo($cadena) {
        $cadena = strtolower($cadena);
        $cadena = preg_replace("/[^A-Za-z0-9]/", "", $cadena);
        return $cadena === strrev($cadena);
    }
}
