<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11 - Formulário de contato</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Formulário de contato</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="assunto">Assunto:</label>
            <input type="text" name="assunto" id="assunto" required>

            <label for="mensagem">Mensagem:</label>
            <textarea name="mensagem" id="mensagem" rows="5" required></textarea>

            <button type="submit">Enviar</button>
        </form>

        <?php if ($erro !== ''): ?>
            <p class="mensagem mensagem-erro"><?= $erro ?></p>
        <?php elseif ($mostrarResultado): ?>
            <div class="resultado">
                <p class="mensagem">Mensagem enviada com sucesso!</p>
                <p class="mensagem">Nome: <?= $dadosSeguro['nome'] ?></p>
                <p class="mensagem">Email: <?= $dadosSeguro['email'] ?></p>
                <p class="mensagem">Assunto: <?= $dadosSeguro['assunto'] ?></p>
                <p class="mensagem">Mensagem:</p>
                <p class="mensagem mensagem-texto"><?= nl2br($dadosSeguro['mensagem']) ?></p>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>