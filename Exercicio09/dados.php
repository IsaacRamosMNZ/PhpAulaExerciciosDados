<?php
$linguagensEscolhidas = [];
$mostrarResultado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $opcoesValidas = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Java'];
    $recebidas = $_POST['linguagens'] ?? [];

    if (is_array($recebidas)) {
        foreach ($recebidas as $linguagem) {
            if (in_array($linguagem, $opcoesValidas, true)) {
                $linguagensEscolhidas[] = htmlspecialchars($linguagem, ENT_QUOTES, 'UTF-8');
            }
        }
    }

    if (!empty($linguagensEscolhidas)) {
        $mostrarResultado = true;
    }
}
