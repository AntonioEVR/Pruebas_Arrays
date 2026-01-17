<?php
session_start();

require_once "../modelo/array_modelo.php";

if (!isset($_SESSION['error'])) {
    $_SESSION['error'] = [];
}

if (!isset($_SESSION['result'])) {
    $_SESSION['result'] = [];
}

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    $_SESSION['error'][] = "Acceso inválido";
    header ("location: ../vista/array_vista.php");
    exit;
}

$mes = [];

$mes = mesS($_POST['mes']);
$mes = mesV($mes);

if (in_array($mes,[1,3,5,7,8,10,12])) {
    $_SESSION['result'][] = "Mes de 31 días";
}

if (in_array($mes,[4,6,9,11])) {
    $_SESSION['result'][] = "Mes de 30 días";
}

if (in_array($mes,[2])) {
    $_SESSION['result'][] = "Mes de 28 días";
}

header ("location: ../vista/array_vista.php");
exit;

?>