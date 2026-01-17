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
    $_SESSION['error'][] = "Acceso inválido";
    header ("location: ../vista/vista.php");
    exit;
}

$input = sanear($_POST['generador']);
validar($input);

$array_1 = [];
$array_2 = [];
$array_3 = [];

for ($i=0;$i<10;$i++) {
    $array_1[] = rand(1,10);
    $array_2[] = rand(1,10);
}

$array_3 = array_merge($array_1,$array_2);

$_SESSION['result'] = [
    'Primer array' => $array_1,
    'Segundo array' => $array_2,
    'Array combinado' => $array_3
];




header("location: ../vista/vista.php");
exit;

?>