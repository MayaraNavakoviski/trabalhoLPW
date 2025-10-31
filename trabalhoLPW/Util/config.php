<?php

define("SESSAO_VALOR", "VALOR");


function iniciarSessao() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function destruirSessao() {
    if (session_status() !== PHP_SESSION_NONE) {
        session_unset();
        session_destroy();
    }
}
