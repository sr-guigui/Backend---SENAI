<?php
$nome = trim($_POST['nome'] ?? '');
$peso = filter_var($_POST['peso'] ?? null, FILTER_VALIDATE_FLOAT);
$altura = filter_var($_POST['altura'] ?? null, FILTER_VALIDATE_FLOAT);
$valido = $_SERVER['REQUEST_METHOD'] === 'POST' && $nome !== '' && $peso !== false && $altura !== false && $peso > 0 && $altura > 0;
$imc = null;
$classificacao = '';
$orientacao = '';

if ($valido) {
    $imc = $peso / ($altura * $altura);

    if ($imc < 18.5) {
        $classificacao = 'Abaixo do peso';
        $orientacao = 'Uma avaliação individualizada pode ajudar a entender suas necessidades nutricionais.';
    } elseif ($imc < 25) {
        $classificacao = 'Peso normal';
        $orientacao = 'Continue cultivando uma alimentação equilibrada e uma rotina ativa.';
    } elseif ($imc < 30) {
        $classificacao = 'Sobrepeso';
        $orientacao = 'O acompanhamento do peso pode ajudar a identificar hábitos que precisam de atenção. Procure um profissional para uma avaliação individualizada.';
    } else {
        $classificacao = 'Obesidade';
        $orientacao = 'Procure uma nutricionista para receber orientações adequadas à sua saúde e à sua rotina.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>NutriVida | Resultado do IMC</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
        <main class="card card-largo">
            <header class="clinica">
                <div>
                    <p class="marca">NutriVida</p>
                    <h1>Seu resultado de IMC</h1>
                </div>
            </header>
            <div class="hero">
                <div>
                    <h2>Cuidar de você começa com informação</h2>
                    <p>O IMC é uma referência inicial. Sua saúde envolve muitos fatores; converse com uma profissional para uma avaliação completa.</p>
                </div>
                <img src="nutricao.svg" alt="Ilustração de alimentos saudáveis em um prato">
            </div>
            <?php if ($valido): ?>
                <section class="resultado" aria-live="polite">
                    <h2>Resultado da avaliação</h2>
                    <p>Paciente: <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></p>
                    <p>Peso: <?= number_format($peso, 2, ',', '.') ?> kg</p>
                    <p>Altura: <?= number_format($altura, 2, ',', '.') ?> m</p>
                    <p class="total">IMC: <?= number_format($imc, 2, ',', '.') ?></p>
                    <p>Classificação: <strong><?= $classificacao ?></strong></p>
                    <p><?= $orientacao ?></p>
                </section>
            <?php else: ?>
                <p class="erro">Informe nome, peso e altura válidos, com valores maiores que zero.</p>
            <?php endif; ?>
            <a class="voltar" href="3.html">← Calcular novamente</a>
            <footer>
                <h2>Quer cuidar melhor da sua saúde?</h2>
                <p>Agende uma consulta com nossa nutricionista!</p>
                <a class="botao" href="mailto:contato@nutrivida.com.br?subject=Agendar%20consulta">Agendar consulta</a>
            </footer>
        </main>
    </body>
</html>
