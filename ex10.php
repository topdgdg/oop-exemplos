<?php

class Pedido {
    private $total;

    public function adicionarItem($preco) {
        $this->total += $preco;  
    }

    public function removarItem($preco) {
        $this->total -= $preco;
    }

    public function getTotal() {
        echo "A bicicleta tem seu preço de " . $this->total;
    }
}

$final = new Pedido();
$final->adicionarItem(2000);
$final->adicionarItem(230);
$final->adicionarItem(50);
$final->removarItem(500);
$final->getTotal();