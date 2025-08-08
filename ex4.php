<?php

class Pessoa {
    public $nome;
    public $idade;

    public function dizerOla() {
        echo "Ola meu nome é " . $this->nome . "e eu tenho " . $this->idade . " anos.";
    }
}

$pessoa = new Pessoa();
$pessoa->nome = "Augusto";
$pessoa->idade = "18";
$pessoa->dizerOla();