<?php

function sanear($dato) {
    return htmlspecialchars(trim($dato));
}

function validar($dato) {
    if (!isset($dato) || trim($dato) === "") {
        $_SESSION['error'][] = "Dató inválido";
        header ("location: ../vista/vista.php");
        exit;
    }
}


?>