<?php
require_once(__DIR__ . "/../Controller/CofrinhoController.php");

$cofrinhoCont = new CofrinhoController();
$msg = $cofrinhoCont->remover();

header("Location: ../index.php?msg=$msg");
exit;
