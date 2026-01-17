<?php
session_start();

require_once "../modelo/modelo.php";

if (!isset($_SESSION['error'])) {
    $_SESSION['error'] = [];
}

if (!isset($_SESSION['result'])) {
    $_SESSION['result'] = [];
}

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    $_SESSION['error'][] = "Envío de datos inválido";
    header ("location: ../vista/vista.php");
    exit;
}

$tam = sanear($_POST['tamaño']);
$dig = sanear($_POST['digito']);

validar($tam);
validar($dig);


$array_A = [];
$array_D = [];

for ($i = 0; $i < $tam; $i++) {
    $array_A[] = rand(1,300);
}

foreach ($array_A as $num) {
    if ($num % 10 == $dig) {
        $array_D[] = $num;
    }
}



$_SESSION['result']['Array aleatorio'] = $array_A;

$_SESSION['result']['Números con el dígito final escogido'] = $array_D;

header("location: ../vista/vista.php");
exit;
?>