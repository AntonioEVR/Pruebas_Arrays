<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Ejercicio1</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Array aleatorio</h1>

        <form method="post" action="../controlador/array_aleatorio_controlador.php">
            <button type="submit" name="pulsado" value="on"><b>GENERAR ARRAY</b></button>

        </form>
        <?php
        session_start();

        if (!empty($_SESSION['error'])) {
            echo "<h2 style = 'color:red'>ERRORES</h2>";
            echo "<ul>";
            foreach($_SESSION['error'] as $e) {
                echo "<li>".$e."</li>";
            }
            unset($_SESSION['error']);
            unset($_SESSION['resultado']);
        }

            if (!empty($_SESSION['resultado'])) {
            echo "<h2 style = 'color:green'>RESULTADOS</h2>";
            echo "<ul>";
            foreach ($_SESSION['resultado'] as $n) {
                foreach ($n as $r) {
                echo "<li>".$r."</li>";
                }
            }
            unset($_SESSION['error']);
            unset($_SESSION['resultado']);
        }

        ?>
    </body>
    
</html>