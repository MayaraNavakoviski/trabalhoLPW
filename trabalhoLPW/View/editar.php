<?php
require_once(__DIR__ . "/../Controller/CofrinhoController.php");

$cofrinhoCont = new CofrinhoController();
$valorAdicional = $_POST['novo_valor'] ?? 0;
$msg = $cofrinhoCont->alterar($valorAdicional);

header("Location: ../index.php?msg=$msg");
exit;
