<?php

class Retangulo {
    public $largura;
    public $altura;

    public function calcularArea() {
        return $this->largura * $this->altura;

    }
    public function calcularPerimetro() {
        return 2 * ($this->largura + $this->altura);
    }

    public function resultado() {
        echo "O perimetro é " . $this->calcularPerimetro() . "e a area é " . $this->calcularArea();
    }
}

$calculo = new Retangulo();
$calculo->largura = "2";
$calculo->altura = "4";
$calculo->resultado();

