<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5 - Verificador de número</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Verificador de número</h1>

        <form method="POST" action="">
            <label for="numero">Digite um número:</label>
            <input type="number" name="numero" id="numero" step="1" required>
            <button type="submit">Verificar</button>
        </form>

        <?php if ($mensagem !== ''): ?>
            <p class="<?= $classeMensagem ?>">
                <?= $mensagem ?>
            </p>
        <?php endif; ?>
    </main>
</body>

</html>