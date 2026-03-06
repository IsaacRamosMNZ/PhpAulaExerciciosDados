<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7 - Escolha de sexo</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Escolha de sexo</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <p class="label-radio">Sexo:</p>
            <div class="grupo-radio">
                <label><input type="radio" name="sexo" value="Masculino" required> Masculino</label>
                <label><input type="radio" name="sexo" value="Feminino" required> Feminino</label>
            </div>

            <button type="submit">Enviar</button>
        </form>

        <?php if ($mostrarResultado): ?>
            <p class="mensagem">Nome: <?= $nomeSeguro ?></p>
            <p class="mensagem">Sexo selecionado: <?= $sexoSeguro ?></p>
        <?php endif; ?>
    </main>
</body>

</html>