<?php

class Animal {

    public $nome;
    public $especie;

    public function emitirSom() {
        echo "O animal " . $this->nome . " da especie " . $this->especie . " está fazendo um som peculiar";
    }
}

$pessoa = new Animal();
$pessoa->nome = "Aligator";
$pessoa->especie = "Alligator mississippiensis";
$pessoa->emitirSom();