<?php
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cidade = $_POST['cidade'] ?? '';

    $cidadesValidas = ['Sapucaia', 'Esteio', 'São Leopoldo', 'Porto Alegre'];

    if ($nome !== '' && in_array($cidade, $cidadesValidas, true)) {
        $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
        $cidadeSegura = htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8');
        $mensagem = $nomeSeguro . ' mora em ' . $cidadeSegura;
    }
}
