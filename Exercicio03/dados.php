<?php
$resultado = '';
$mostrarResultado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero1 = filter_input(INPUT_POST, 'numero1', FILTER_VALIDATE_FLOAT);
    $numero2 = filter_input(INPUT_POST, 'numero2', FILTER_VALIDATE_FLOAT);

    if ($numero1 !== false && $numero1 !== null && $numero2 !== false && $numero2 !== null) {
        $soma = $numero1 + $numero2;
        $resultado = (string) $soma;
        $mostrarResultado = true;
    }
}
