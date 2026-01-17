<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Ejercicio 6</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Generador de arrays</h1>
        
        <p>Esta página genera dos arrays de 10 números enteros aleatorios entre 1 y 100, 
            ordenados. Además muestra un tercer array con el contenido de ambos arrays anteriores y sin valores duplicados</p>

        <form action="../controlador/controlador.php" method="post">
            <button type="submit" name="envio" value="on"><b>GENERAR</b></button>
        </form>

    <?php
    session_start();

    if (!empty($_SESSION['error'])) {
        echo "<h1 style: 'color:red'>ERRORES</h1><ul>";
        foreach($_SESSION['error'] as $error) {
            echo "<li>".$error."</li>";
        }
        echo "</ul>";
        unset($_SESSION['error']);
        unset($_SESSION['result']);
    }

    if (!empty($_SESSION['result'])) {
        echo "<h1 style: 'color:green'>RESULTADOS</h1>";
        foreach($_SESSION['result'] as $indice => $result) {
            echo "<p>".$indice.":</p>";
            echo implode(" | ", $result);
        }
        unset($_SESSION['error']);
        unset($_SESSION['result']);
    }
    ?>
    </body>
</html>