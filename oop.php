<?php

class Carro {
    public $modelo;
    public $cor;

    public function ligar() {
        echo "O carro do modelo " . $this->modelo . " e da cor" . $this->cor . " está ligado";
    }

    public function setModelo($modelo) {
        $this->modelo = $modelo;
    }

    public function setCor($cor) {
        $this->cor = $cor;
    }
}

$carro = new Carro();
$carro->setModelo("Dodge");
$carro->setCor("Roxo");

$carro->ligar();