<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Ejercicio 3</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Meses</h1>
        <hr>
        <form action="../controlador/array_controlador.php" method="post">
            <p><label for="1">Mes: </label><input type="number" name="mes" max="12" min="1" autofocus></p>
            <button type="submit">ENVIAR</button>
        </form>
        <hr>
        <?php
        session_start();

        if (!empty($_SESSION['error'])) {
            echo "<h1 style = 'color:red'>ERROR</h1>";
            echo "<ul>";
            foreach($_SESSION['error'] as $error) {
                echo "<li>".$error."</li>";
            }
            echo "</ul>";
            unset ($_SESSION['error']);
            unset ($_SESSION['result']);
        }

        if (!empty($_SESSION['result'])) {
            echo "<h1 style = 'color:green'>RESULTADO</h1>";
            echo "<ul>";
            foreach($_SESSION['result'] as $result) {
                echo "<li>".$result."</li>";
                }
            echo "</ul>";
            unset ($_SESSION['error']);
            unset ($_SESSION['result']);
        }


        ?>
    </body>
</html>