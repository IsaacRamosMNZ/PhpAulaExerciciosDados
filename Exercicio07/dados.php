<?php
$nomeSeguro = '';
$sexoSeguro = '';
$mostrarResultado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $sexo = $_POST['sexo'] ?? '';

    if ($nome !== '' && ($sexo === 'Masculino' || $sexo === 'Feminino')) {
        $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
        $sexoSeguro = htmlspecialchars($sexo, ENT_QUOTES, 'UTF-8');
        $mostrarResultado = true;
    }
}
