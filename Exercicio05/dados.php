<?php
$mensagem = '';
$classeMensagem = 'mensagem';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = filter_input(INPUT_POST, 'numero', FILTER_VALIDATE_INT);

    if ($numero !== false && $numero !== null) {
        if ($numero === 67) {
            $mensagem = 'AURA + EGO';
            $classeMensagem = 'mensagem mensagem-aura';
        } elseif ($numero === 69) {
            $mensagem = 'Impar';
            $classeMensagem = 'mensagem mensagem-impar';
        } else {
            $mensagem = ($numero % 2 === 0) ? 'Par' : 'Ímpar';
        }
    }
}
