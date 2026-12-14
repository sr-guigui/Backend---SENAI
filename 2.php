<?php
$tarifas = ['moto' => 5, 'carro' => 8, 'caminhonete' => 12];
$motorista = trim($_POST['motorista'] ?? '');
$veiculo = $_POST['veiculo'] ?? '';
$horas = filter_var($_POST['horas'] ?? null, FILTER_VALIDATE_INT);
$valido = $_SERVER['REQUEST_METHOD'] === 'POST' && $motorista !== '' && isset($tarifas[$veiculo]) && $horas !== false && $horas > 0;
$total = $valido ? $tarifas[$veiculo] * $horas : 0;
?>
<!doctype html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Resultado do estacionamento</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <main class="card">
            <p class="marca">Desafio Extra 2</p>
            <h1>Resultado do estacionamento</h1>
            <?php if ($valido): ?>
                <section class="resultado">
                    <p>Motorista: <?= htmlspecialchars($motorista, ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Veículo: <?= htmlspecialchars(ucfirst($veiculo), ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Tempo: <?= $horas ?>
                        <?= $horas === 1 ? 'hora' : 'horas' ?>
                    </p>
                    <p class="total">Total: R$ <?= number_format($total, 2, ',', '.') ?></p>
                </section>
            <?php else: ?>
                <p class="erro">Informe o nome, um veículo válido e uma quantidade inteira de horas maior que zero.</p>
            <?php endif; ?>
            <a class="voltar" href="2.html">← Voltar ao formulário</a>
        </main>
    </body>
</html>
