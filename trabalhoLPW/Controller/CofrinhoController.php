<?php
require_once(__DIR__ . "/../Service/CofrinhoService.php");
require_once(__DIR__ . "/../Util/config.php");

class CofrinhoController {
    private CofrinhoService $cofrinhoService;

    public function __construct() {
        $this->cofrinhoService = new CofrinhoService();
    }

    public function criar($valor) {
        return $this->cofrinhoService->criarCofrinho($valor);
    }

    public function alterar($valorAdicional) {
        return $this->cofrinhoService->somarCofrinho($valorAdicional);
    }

    public function listar() {
        return $this->cofrinhoService->exibirCofrinho();
    }

    public function remover() {
        return $this->cofrinhoService->removerCofrinho();
    }

    public function verificarSeExiste() {
        iniciarSessao();
        return isset($_SESSION[SESSAO_VALOR]);
    }
}
