<?php

class Pessoa {
    public $nome;
    public $idade;

    public function correr() {
        echo "O " . $this->nome . " está correndo";
    }
}

$pessoa = new Pessoa();
$pessoa->nome = "João";
$pessoa->correr();