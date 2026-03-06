<?php
$erro = '';
$mostrarResultado = false;

$dadosSeguro = [
    'nome' => '',
    'email' => '',
    'assunto' => '',
    'mensagem' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($nome === '' || $email === '' || $assunto === '' || $mensagem === '') {
        $erro = 'Preencha todos os campos';
    } else {
        $dadosSeguro['nome'] = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
        $dadosSeguro['email'] = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $dadosSeguro['assunto'] = htmlspecialchars($assunto, ENT_QUOTES, 'UTF-8');
        $dadosSeguro['mensagem'] = htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8');
        $mostrarResultado = true;
    }
}
