<?php
require_once __DIR__ . '/../Model/Cofrinho.php';
require_once __DIR__ . '/../Util/config.php';

class CofrinhoService {

    public function criarCofrinho($valor) {
        iniciarSessao();
        if (isset($_SESSION[SESSAO_VALOR])) {
            return 2;
        }
        $cofre = new Cofrinho($valor);
        $_SESSION[SESSAO_VALOR] = $cofre->getValor();
        return 1;
    }

    public function somarCofrinho($valorAdicional) {
        iniciarSessao();
        if (!isset($_SESSION[SESSAO_VALOR])) {
            return 0;
        }
        $_SESSION[SESSAO_VALOR] += (float)$valorAdicional;
        return 3;
    }

    public function removerCofrinho() {
        iniciarSessao();
        if (!isset($_SESSION[SESSAO_VALOR])) {
            return 0;
        }
        destruirSessao();
        return 4;
    }

    public function exibirCofrinho() {
        iniciarSessao();
        return $_SESSION[SESSAO_VALOR] ?? null;
    }
}
