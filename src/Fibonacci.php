<?php

namespace App;

class Fibonacci {
    protected $nfibonacci;


    public function __construct($nfibonacci) {
        $this->nfibonacci = $nfibonacci;
    }

    public function __get($name){
        if(property_exists($this, $name)){
            return $this->$name;
        }
        return null;
    }

    function generarFibonacci($n) {
        if ($n <= 0) {
            return [];
        }
        $fibonacci = [];
        if ($n >= 1) $fibonacci[] = 0;
        if ($n >= 2) $fibonacci[] = 1;
        for ($i = 2; $i < $n; $i++) {
            $fibonacci[] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
        }

        return $fibonacci;
    }
}
?>