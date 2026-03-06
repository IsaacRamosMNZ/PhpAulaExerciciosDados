<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 9 - Checkbox de interesses</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Checkbox de interesses</h1>

        <form method="POST" action="">
            <p class="label-checkbox">Escolha as linguagens:</p>

            <div class="grupo-checkbox">
                <label><input type="checkbox" name="linguagens[]" value="HTML"> HTML</label>
                <label><input type="checkbox" name="linguagens[]" value="CSS"> CSS</label>
                <label><input type="checkbox" name="linguagens[]" value="JavaScript"> JavaScript</label>
                <label><input type="checkbox" name="linguagens[]" value="PHP"> PHP</label>
                <label><input type="checkbox" name="linguagens[]" value="Java"> Java</label>
            </div>

            <button type="submit">Enviar</button>
        </form>

        <?php if ($mostrarResultado): ?>
            <p class="mensagem">Linguagens escolhidas:</p>
            <?php foreach ($linguagensEscolhidas as $linguagem): ?>
                <p class="mensagem mensagem-item"><?= $linguagem ?></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>

</html>