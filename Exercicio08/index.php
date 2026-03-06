<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8 - Seleção de cidade</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Seleção de cidade</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="cidade">Cidade:</label>
            <select name="cidade" id="cidade" required>
                <option value="">Selecione...</option>
                <option value="Sapucaia">Sapucaia</option>
                <option value="Esteio">Esteio</option>
                <option value="São Leopoldo">São Leopoldo</option>
                <option value="Porto Alegre">Porto Alegre</option>
            </select>

            <button type="submit">Enviar</button>
        </form>

        <?php if ($mensagem !== ''): ?>
            <p class="mensagem">
                <?= $mensagem ?>
            </p>
        <?php endif; ?>
    </main>
</body>

</html>