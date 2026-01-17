<?php

function comp_dat($dato) {
    if (!isset($dato) || trim($dato) === "") {
        $_SESSION['error'][] = "No se ha pulsado el botón";
        header ("location: ../vista/array_vista.php");
        exit;
    } 

    $dato= htmlspecialchars(trim($dato));
}

?>