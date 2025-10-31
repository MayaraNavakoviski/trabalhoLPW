<?php
class Cofrinho {
    private $valor;

    public function __construct($valorInicial = 0) {
        $this->valor = (float)$valorInicial;
    }

    public function getValor() {
        return $this->valor;
    }

    public function setValor($novoValor) {
        $this->valor = $novoValor;
    }
}
