<?php

class Livro {
    public $titulo;
    public $autor;

    public function exibirDetalhes() {
        echo "O livro " . $this->titulo . " é do escritor " . $this->autor;
    }
}

$livro = new Livro();
$livro->titulo = "Cujo";
$livro->autor = "Stephen King";
$livro->exibirDetalhes();




