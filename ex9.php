<?php

class Usuario {

    public $nome;
    public $email;

    public function exibirinformacoes() {
        echo "O usuario de nome " . $this->nome . " tem o email " . $this->email;
    }
}

$pessoa = new Usuario();
$pessoa->nome = "Renan";
$pessoa->email = "renan@yahoo.respostas.com.bn";
$pessoa->exibirinformacoes();