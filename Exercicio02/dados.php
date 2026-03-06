<?php
$nomeSeguro = '';
$idadeSegura = '';
$mensagemMaioridade = '';
$mostrarResultado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);

    if ($nome !== '' && $idade !== false && $idade !== null) {
        $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
        $idadeSegura = (string) $idade;
        $mensagemMaioridade = $idade >= 18 ? 'Você é maior de idade' : 'Você é menor de idade';
        $mostrarResultado = true;
    }
}

