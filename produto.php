<?php

class Produto {
    private $preço;

    public function setPreço($valor) {
        $this->preço = $valor;
    }

    public function getPreço() {
        return $this->preço;
    }
}

$produto = new Produto();
$produto->setPreço(100);

echo $produto->getPreço();


class ContaBancaria {
    private $saldo;

    public function setSaldo($valor) {
        $this->saldo = $valor;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function depositar($valor) {
        $this->saldo += $valor;
    }

    public function sacar($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
        } else {
            echo "Saldo insuficiente para saque.<br>";
        }
    }
}

// Criando o objeto e realizando operações
$conta = new ContaBancaria();
$conta->setSaldo(1000);     // saldo inicial
$conta->depositar(500);     // depósito
$conta->sacar(300);         // saque

echo "Saldo final: R$ " . $conta->getSaldo();
