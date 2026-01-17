<?php
session_start();

require_once "../modelo/array_modelo.php";

if (!isset($_SESSION['error'])) {
    $_SESSION['error'] = [];
}

if (!isset($_SESSION['result'])) {
    $_SESSION['result'] = [];
}


comp_dat($_POST['pulsado']);

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    $_SESSION['error'][] = "Método de envío de datos incorrecto";
    header ("location: ../vista/array_vista.php");
    exit;
}

$array_n=[];
$aux=0;

for ($i=0;$i<10;$i++) {
    $n=rand(1,10);
    $array_n[] = $n;
    $aux = $aux + $n;
}


$_SESSION['result']['Array aleatorio normal:'] = $array_n;

$array_i = $array_n;
rsort($array_i);

$_SESSION['result']['Array inverso'] = $array_i;

$media = $aux / count($array_n);

$_SESSION['result']['Media aritmética'] = $media;



header("location: ../vista/array_vista.php");
exit;

?>