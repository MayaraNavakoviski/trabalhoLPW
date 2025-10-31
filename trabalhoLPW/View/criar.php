<?php
require_once(__DIR__ . "/../Controller/CofrinhoController.php");

$cofrinhoCont = new CofrinhoController();
$valorInicial = $_POST['valor'] ?? 0;
$msg = $cofrinhoCont->criar($valorInicial);

header("Location: ../index.php?msg=$msg");
exit;
