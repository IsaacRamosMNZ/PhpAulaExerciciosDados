<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1 - Primeiro formulário</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Primeiro formulário</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>
            <button type="submit">Enviar</button>
        </form>

        <?php if ($mensagem !== ''): ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>
    </main>
</body>


</html>