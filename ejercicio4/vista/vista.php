<!DOCTYPE html>
<html>
    <head lang="es">
        <title>Ejercicio 4</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Generador de arrayas</h1>
        <p>Esta página se encarga de generar dos arryas y un tercero con los valores de los dos arrays anteriores</p>

        <form action="../controlador/controlador.php" method="post">
            <p><button type="submit" value="on" name="generador"><b>GENERAR</b></button></p>
        </form>

    <?php
    session_start();

    if (!empty($_SESSION['error'])) {
        echo "<h1 style = 'color:red'>ERRORES</h1>";
        echo "<ul>";
        foreach($_SESSION['error'] as $error) {
            echo "<li>".$error."</li>";
        }
        unset($_SESSION['error']);
        unset($_SESSION['result']);
    }

        if (!empty($_SESSION['result'])) {
        echo "<h1 style = 'color:green'>RESULTADOS</h1>";
        echo "<ul>";
        foreach($_SESSION['result'] as $indice => $result) {
            echo "<p>".$indice.":</p>";
            foreach ($result as $r) {
                echo "<li>".$r."</li>";
            }
        }
        unset($_SESSION['error']);
        unset($_SESSION['result']);
    }
    
    ?>
    </body>
</html>