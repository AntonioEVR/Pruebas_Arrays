<?php

function mesS($mes) {
    $mes = htmlspecialchars(trim($mes));
    return $mes;
}

function mesV($mes) {
    if (!isset($mes) || trim($mes) === "" || !is_numeric($mes)) {
        $_SESSION['error'][] = "Dato inválido";
        header ("location: ../vista/array_vista.php");
        exit;
    }
    return $mes;
}
?>