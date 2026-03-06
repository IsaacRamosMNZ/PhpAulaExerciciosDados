<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6 - Cadastro simples</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Cadastro simples</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="idade">Idade:</label>
            <input type="number" name="idade" id="idade" min="0" step="1" required>

            <button type="submit">Cadastrar</button>
        </form>

        <?php if ($mensagemErro !== ''): ?>
            <p class="mensagem mensagem-erro">
                <?= $mensagemErro ?>
            </p>
        <?php elseif ($mostrarResultado): ?>
            <div class="resultado">
                <p class="mensagem">Cadastro realizado com sucesso!</p>
                <p class="mensagem">Nome:
                    <?= $nomeSeguro ?>
                </p>
                <p class="mensagem">Email:
                    <?= $emailSeguro ?>
                </p>
                <p class="mensagem">Idade:
                    <?= $idadeSegura ?>
                </p>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>