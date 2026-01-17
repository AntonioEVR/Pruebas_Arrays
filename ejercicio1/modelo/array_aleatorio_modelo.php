<?php

function datovs($dato) {
    if (!isset($dato) || trim($dato) === "") {
        $_SESSION['error'][] = "No se ha pulsado el boton";
        header("location:../vista/array_aleatorio_vista.php");
        exit;
    } else {
        $dato = htmlspecialchars(trim($dato));
    }
}
?>