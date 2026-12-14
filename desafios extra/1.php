<?php
$precos = ['gasolina' => 6.20, 'etanol' => 4.20, 'diesel' => 6.00];
$combustivel = $_POST['combustivel'] ?? '';
$litros = filter_var($_POST['litros'] ?? null, FILTER_VALIDATE_FLOAT);
$valido = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($precos[$combustivel]) && $litros !== false && $litros > 0;
$total = $valido ? $precos[$combustivel] * $litros : 0;
?>
<!doctype html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Resultado do abastecimento</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <main class="card">
            <p class="marca">Desafio Extra 1</p>
            <h1>Resultado do abastecimento</h1>
            <?php if ($valido): ?>
                <section class="resultado">
                    <p>Você abasteceu <?= number_format($litros, 2, ',', '.') ?> litros de <?= htmlspecialchars(ucfirst($combustivel), ENT_QUOTES, 'UTF-8') ?>.</p>
                    <p class="total">Total: R$ <?= number_format($total, 2, ',', '.') ?></p>
                </section>
            <?php else: ?>
                <p class="erro">Informe um combustível válido e uma quantidade de litros maior que zero.</p>
            <?php endif; ?>
            <a class="voltar" href="1.html">← Voltar ao formulário</a>
        </main>
    </body>
</html>
