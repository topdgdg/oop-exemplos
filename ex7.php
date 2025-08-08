<?php

class Produto {
    public $nome;
    private $preco;

    public function setPreco($valor) {
        $this->preco = $valor;
    }

    public function getPreco() {
        echo "O produto " . $this->nome . " tem o preco de " . $this->preco;
    }
}

$final = new Produto();
$final->nome = "bola de volei";
$final->setPreco(250);
$final->getPreco();