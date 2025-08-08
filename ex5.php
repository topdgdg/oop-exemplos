<?php

class Circulo {
    public $raio;

    public function calcularArea() {
        return round($this->raio * $this->raio * M_PI);
    }

    public function calcularCircunferencia() {
        return round($this->raio * M_PI * 2);
    }

    public function resultado() {
        echo "A area é " . $this->calcularArea() . " e a circunferencia é " . $this->calcularCircunferencia();
    }
}

$calculo = new Circulo();
$calculo->raio = "4";
$calculo->resultado();
