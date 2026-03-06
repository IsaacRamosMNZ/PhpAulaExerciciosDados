<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 2 - Formulário com dois campos</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Formulário com dois campos</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="idade">Idade:</label>
            <input type="number" name="idade" id="idade" min="0" required>

            <button type="submit">Enviar</button>
        </form>

        <?php if ($mostrarResultado): ?>
            <p class="mensagem">Nome: <?= $nomeSeguro ?></p>
            <p class="mensagem">Idade: <?= $idadeSegura ?> anos</p>
            <p class="mensagem"><?= $mensagemMaioridade ?></p>
        <?php endif; ?>
    </main>
</body>


</html>