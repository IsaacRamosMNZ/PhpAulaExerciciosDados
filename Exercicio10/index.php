<?php require_once 'dados.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10 - Formulário completo</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <main class="container">
        <h1>Formulário completo</h1>

        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required>

            <label for="idade">Idade:</label>
            <input type="number" name="idade" id="idade" min="0" step="1" required>

            <p class="campo-titulo">Sexo:</p>
            <div class="grupo-opcoes">
                <label><input type="radio" name="sexo" value="Masculino" required> Masculino</label>
                <label><input type="radio" name="sexo" value="Feminino" required> Feminino</label>
            </div>

            <label for="cidade">Cidade:</label>
            <select name="cidade" id="cidade" required>
                <option value="">Selecione...</option>
                <option value="Sapucaia">Sapucaia</option>
                <option value="Esteio">Esteio</option>
                <option value="São Leopoldo">São Leopoldo</option>
                <option value="Porto Alegre">Porto Alegre</option>
            </select>

            <p class="campo-titulo">Linguagens favoritas:</p>
            <div class="grupo-opcoes">
                <label><input type="checkbox" name="linguagens[]" value="HTML"> HTML</label>
                <label><input type="checkbox" name="linguagens[]" value="CSS"> CSS</label>
                <label><input type="checkbox" name="linguagens[]" value="JavaScript"> JavaScript</label>
                <label><input type="checkbox" name="linguagens[]" value="PHP"> PHP</label>
                <label><input type="checkbox" name="linguagens[]" value="Java"> Java</label>
            </div>

            <button type="submit">Enviar</button>
        </form>

        <?php if ($erro !== ''): ?>
            <p class="mensagem mensagem-erro">
                <?= $erro ?>
            </p>
        <?php elseif ($mostrarResultado): ?>
            <div class="resultado">
                <p class="mensagem">Cadastro realizado com sucesso</p>
                <p class="mensagem">Nome:
                    <?= $dadosSeguro['nome'] ?>
                </p>
                <p class="mensagem">Email:
                    <?= $dadosSeguro['email'] ?>
                </p>
                <p class="mensagem">Senha:
                    <?= $dadosSeguro['senha'] ?>
                </p>
                <p class="mensagem">Idade:
                    <?= $dadosSeguro['idade'] ?>
                </p>
                <p class="mensagem">Sexo:
                    <?= $dadosSeguro['sexo'] ?>
                </p>
                <p class="mensagem">Cidade:
                    <?= $dadosSeguro['cidade'] ?>
                </p>

                <p class="mensagem linguagens-titulo">Linguagens favoritas:</p>
                <?php foreach ($dadosSeguro['linguagens'] as $linguagem): ?>
                    <p class="mensagem mensagem-item">
                        <?= $linguagem ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>