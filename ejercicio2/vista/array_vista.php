<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Ejercicio 2</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Arrays</h1>
        <hr>
        <p>Este programa generará una array aleatorio de 10 números y te mostrará lo siguiente:</p>
        <ul>
            <li>Valores en orden inverso</li>
            <li>Media aritmética</li>
            <li>Valor mayor y su posición</li>
            <li>Valor menor y su posición</li>
            <br>
        </ul>

        <form action="../controlador/array_controlador.php" method="post">
            <button type="submit" name="pulsado" value="true"><b>GENERAR</b></button>
        </form>
        <hr>

        <?php
        session_start();

        if(!empty($_SESSION['error'])) {
            echo "<h1 style = 'color:red'>ERRORES</h1>";
            echo "<ul>";
            foreach($_SESSION['error'] as $error) {
            echo "<li>".$error."</li>";
            }
            echo "</ul>";
            unset($_SESSION['error']);
            unset($_SESSION['result']);
        }

            if(!empty($_SESSION['result'])) {
            echo "<h1 style = 'color:green'>RESULTADO</h1>";
            echo "<ul>";
            foreach($_SESSION['result'] as $indice => $result) {
                if (is_array($result)) {
                echo "<li>".$indice."</li>";
                echo "<br>";
                    foreach($result as $r) {
                    echo "<li>".$r."</li>";
                    }
                echo "<br>";
                } else {
                    echo "<li>".$indice.": ".$result."</li>";
                }
            }
            echo "</ul>";
            unset($_SESSION['error']);
            unset($_SESSION['result']);
        }

        ?>
    </body>
</html>