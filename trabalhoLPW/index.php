<?php
require_once(__DIR__ . "/Controller/CofrinhoController.php");

$cofrinhoCont = new CofrinhoController();

$mensagens = [
    0 => "<i class='bi bi-exclamation-triangle'></i> Ops! Nenhum cofrinho encontrado. Hora de criar o seu porquinho mágico!",
    1 => "<i class='bi bi-check-circle'></i> Cofrinho criado! Hora de encher de moedas douradas!",
    2 => "<i class='bi bi-exclamation-triangle'></i> Opa! Seu porquinho já está no jogo. Não tente criar outro agora!",
    3 => "<i class='bi bi-pencil-square'></i> Moedas adicionadas! Seu cofrinho está mais pesado e feliz!",
    4 => "<i class='bi bi-trash3'></i> Cofrinho destruído! Adeus moedas… hora de começar do zero!"
];

$valorCofrinho = $cofrinhoCont->listar();
$msgId = $_GET['msg'] ?? 3;
$mensagem = $mensagens[$msgId] ?? "";
$sessaoExiste = $cofrinhoCont->verificarSeExiste();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cofrinho Virtual</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="Style/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Mystery+Quest&display=swap" rel="stylesheet">
</head>
<body>
<div class="container pt-3 pb-4 mt-3">

    <div class="titulo mt-2 d-flex justify-content-center align-items-center">
        <h2 class="m-2" style="font-family: Mystery Quest, Verdana, sans-serif;">Cofrinho Virtual</h2>
    </div>

    <?php if($mensagem): ?>
        <div class="msg alert-info m-3"><?= $mensagem ?></div>
    <?php endif; ?>

    <div class="funcoes mt-3 d-flex flex-column align-items-center">

        <form action="View/criar.php" method="post" class="d-flex align-items-center mb-2">
            <input type="number" name="valor" class="form-control-lg me-2" placeholder="Valor inicial" required>
            <button type="submit" class="btn btn-outline-light"><i class="bi bi-plus"></i> Criar Cofrinho</button>
        </form>

        <form action="View/editar.php" method="post" class="d-flex align-items-center mb-2">
            <input type="number" name="novo_valor" class="form-control-lg me-2" placeholder="Adicionar Valor" required>
            <button type="submit" class="btn btn-outline-warning"><i class="bi bi-gift"></i> Adicionar Moeda</button>
        </form>

    </div>

    <div class="contador mt-4 text-center">
        <?php if($sessaoExiste): ?>
            <p class="m-2 fw-bolder">Valor Total:
                <span class="fw-bold fs-5 text-warning">
                    <?= 'R$ '.number_format($valorCofrinho,2,',','.') ?>
                </span>
            </p>

            <a href="View/excluir.php" class="btn btn-outline-danger mt-3"><i class="bi bi-trash3"></i> Excluir Cofrinho</a>

        <?php else: ?>
            <div class="msg alert-danger"><?= $mensagem ?></div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
