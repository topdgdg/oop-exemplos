<?php

class Calculadora {
    public function somar($a, $b) {
        return $a + $b;
    }

    public function subtrair($a, $b) {
        return $a - $b;
    }

    public function multiplicar($a, $b) {
        return $a * $b;
    }

    public function dividir($a, $b) {
        return $a / $b;
    }

    public function resultado($a, $b) {
        echo "A soma " . $this->somar($a, $b) . " a subtração " . $this->subtrair($a, $b) . " a multiplicação " . $this->multiplicar($a, $b) . " a divisão " . $this->dividir($a, $b); 
    }
}

$calculo = new Calculadora();
$calculo->resultado(20, 5);