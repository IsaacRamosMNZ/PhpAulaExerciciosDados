<?php
$resultado = '';
$erro = '';
$mostrarResultado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero1 = filter_input(INPUT_POST, 'numero1', FILTER_VALIDATE_FLOAT);
    $numero2 = filter_input(INPUT_POST, 'numero2', FILTER_VALIDATE_FLOAT);
    $operacao = $_POST['operacao'] ?? '';

    if ($numero1 === false || $numero1 === null || $numero2 === false || $numero2 === null) {
        $erro = 'Informe dois números válidos.';
    } else {
        switch ($operacao) {
            case 'somar':
                $resultado = (string) ($numero1 + $numero2);
                $mostrarResultado = true;
                break;

            case 'subtrair':
                $resultado = (string) ($numero1 - $numero2);
                $mostrarResultado = true;
                break;

            case 'multiplicar':
                $resultado = (string) ($numero1 * $numero2);
                $mostrarResultado = true;
                break;

            case 'dividir':
                if ((float) $numero2 == 0.0) {
                    $erro = 'Não é possível dividir por zero.';
                } else {
                    $resultado = (string) ($numero1 / $numero2);
                    $mostrarResultado = true;
                }
                break;

            default:
                $erro = 'Selecione uma operação válida.';
                break;
        }
    }
}
