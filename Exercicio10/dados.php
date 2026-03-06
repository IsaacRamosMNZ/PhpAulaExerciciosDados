<?php
$erro = '';
$mostrarResultado = false;

$dadosSeguro = [
    'nome' => '',
    'email' => '',
    'senha' => '',
    'idade' => '',
    'sexo' => '',
    'cidade' => '',
    'linguagens' => [],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $camposPresentes = isset($_POST['nome'], $_POST['email'], $_POST['senha'], $_POST['idade'], $_POST['sexo'], $_POST['cidade']);

    if (!$camposPresentes) {
        $erro = 'Preencha todos os campos';
    } else {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = trim($_POST['senha']);
        $idade = trim($_POST['idade']);
        $sexo = trim($_POST['sexo']);
        $cidade = trim($_POST['cidade']);
        $linguagens = isset($_POST['linguagens']) && is_array($_POST['linguagens']) ? $_POST['linguagens'] : [];

        $sexosValidos = ['Masculino', 'Feminino'];
        $cidadesValidas = ['Sapucaia', 'Esteio', 'São Leopoldo', 'Porto Alegre'];
        $linguagensValidas = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Java'];

        $camposVazios = ($nome === '' || $email === '' || $senha === '' || $idade === '' || $sexo === '' || $cidade === '');

        if ($camposVazios || empty($linguagens)) {
            $erro = 'Preencha todos os campos';
        } elseif (!in_array($sexo, $sexosValidos, true) || !in_array($cidade, $cidadesValidas, true)) {
            $erro = 'Dados inválidos enviados.';
        } else {
            $linguagensFiltradas = [];

            foreach ($linguagens as $linguagem) {
                if (in_array($linguagem, $linguagensValidas, true)) {
                    $linguagensFiltradas[] = htmlspecialchars($linguagem, ENT_QUOTES, 'UTF-8');
                }
            }

            if (empty($linguagensFiltradas)) {
                $erro = 'Preencha todos os campos';
            } else {
                $dadosSeguro['nome'] = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
                $dadosSeguro['email'] = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                $dadosSeguro['senha'] = htmlspecialchars($senha, ENT_QUOTES, 'UTF-8');
                $dadosSeguro['idade'] = htmlspecialchars($idade, ENT_QUOTES, 'UTF-8');
                $dadosSeguro['sexo'] = htmlspecialchars($sexo, ENT_QUOTES, 'UTF-8');
                $dadosSeguro['cidade'] = htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8');
                $dadosSeguro['linguagens'] = $linguagensFiltradas;
                $mostrarResultado = true;
            }
        }
    }
}
