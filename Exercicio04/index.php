<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4 - Calculadora simples</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Calculadora simples</h1>

        <form method="POST" action="">
            <label for="numero1">Número 1:</label>
            <input type="number" name="numero1" id="numero1" step="any" required>

            <label for="numero2">Número 2:</label>
            <input type="number" name="numero2" id="numero2" step="any" required>

            <label for="operacao">Operação:</label>
            <select name="operacao" id="operacao" required>
                <option value="somar">Somar</option>
                <option value="subtrair">Subtrair</option>
                <option value="multiplicar">Multiplicar</option>
                <option value="dividir">Dividir</option>
            </select>

            <button type="submit">Calcular</button>
        </form>

        <?php if ($erro !== ''): ?>
            <p class="mensagem"><?= $erro ?></p>
        <?php elseif ($mostrarResultado): ?>
            <p class="mensagem">Resultado: <?= $resultado ?></p>
        <?php endif; ?>
    </main>
</body>

</html>