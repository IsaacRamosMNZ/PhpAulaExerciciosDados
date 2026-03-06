<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3 - Soma de dois números</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Soma de dois números</h1>

        <form method="POST" action="">
            <label for="numero1">Número 1:</label>
            <input type="number" name="numero1" id="numero1" step="any" required>

            <label for="numero2">Número 2:</label>
            <input type="number" name="numero2" id="numero2" step="any" required>

            <button type="submit">Calcular</button>
        </form>

        <?php if ($mostrarResultado): ?>
            <p class="mensagem">Resultado da soma: <?= $resultado ?></p>
        <?php endif; ?>
    </main>
</body>

</html>