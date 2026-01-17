<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Ejercicio 5 </title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1 style = color:aqua>Generador de arrays</h1>
        <hr>
        <form action="../controlador/controlador.php" method="post">
            <p><label for="1">Tamaño: </label><input type="number" name="tamaño" id="1" min="1" max="50" autofocus></p>
            <p><label for="2">Dígito final: </label><input type="number" name="digito" id="2" min="0" max="9"></p>
            <p><button type="submit"><b>GENERAR</b></button></p>
        </form>
        <hr>
    <?php
    session_start();

    if (!empty($_SESSION['error'])) {
        echo "<h1 style = 'color:red'>ERRORES</h1><ul>";
        foreach ($_SESSION['error'] as $error) {
            echo "<li>".$error."</li>";
        }
        echo "</ul>";
        unset($_SESSION['error']);
        unset($_SESSION['result']);
    }

    if (!empty($_SESSION['result'])) {
        echo "<h1 style = 'color:green'>RESULTADO</h1>";
        foreach ($_SESSION['result'] as $indice => $result) {
            echo "<p>".$indice.":</p>";
                echo implode(" | ",$result);
        }
     
        unset($_SESSION['error']);
        unset($_SESSION['result']);
    }
    ?>
    </body>        
</html>