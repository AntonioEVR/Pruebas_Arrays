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
    $_SESSION['error'] = "Envío de datos inválido";
    header ("location: ../vista/vista.php");
    exit;
}

$input = sanear($_POST['envio']);
validar($input);

$array_1 = [];
$array_2 = [];
$array_C = [];

for ($i = 0; $i<10; $i++) {
    $array_1[] = rand(1,100);
    $array_2[] = rand(1,100);
}

sort($array_1);
sort($array_2);

$array_C = array_merge($array_1,$array_2);
sort($array_C);

$array_C = array_unique($array_C);

$_SESSION['result'] = [
    "Primer array" => $array_1,
    "Segundo array" => $array_2,
    "Array combinado" => $array_C
];

header("location: ../vista/vista.php");
exit;
?>