<?php
$nome = '';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');

    if ($nome !== '') {
        $mensagem = 'Olá, ' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . '!';
    }
}

