<?php

class ContaBancaria {
    private $saldo;

    public function setSaldo($valor) {
        $this->saldo = $valor;
    }

    public function getSaldo() {
        echo "Seu saldo é de " . $this->saldo;
    }

    public function depositar($valor) {
        $this->saldo += $valor;  
    }

    public function sacar($valor) {
        $this->saldo -= $valor;
    }
}

$final = new ContaBancaria();
$final->setSaldo(2000);
$final->depositar(500);
$final->sacar(1000);
$final->getsaldo();