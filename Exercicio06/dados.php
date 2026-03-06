<?php
$nomeSeguro = '';
$emailSeguro = '';
$idadeSegura = '';
$mensagemErro = '';
$mostrarResultado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $idade = trim($_POST['idade'] ?? '');

    if ($nome === '' || $email === '' || $idade === '') {
        $mensagemErro = 'Preencha todos os campos';
    } else {
        $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
        $emailSeguro = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $idadeSegura = htmlspecialchars($idade, ENT_QUOTES, 'UTF-8');
        $mostrarResultado = true;
    }
}
