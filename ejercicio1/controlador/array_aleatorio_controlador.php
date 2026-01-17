    <?php
    session_start();

    require_once "../modelo/array_aleatorio_modelo.php";

    if (!isset($_SESSION['error'])) {
        $_SESSION['error'] = [];
    }

    if (!isset($_SESSION['resultado'])) {
        $_SESSION['resultado'] = [];
    }

    $dato=$_POST['pulsado'];

    datovs($dato);


    $array_a = [];


    for ($i = 0; $i<10; $i++) {
        $array_a[] = rand(1,10);
    }
    
    $_SESSION['resultado'][] = $array_a;


    header ("location: ../vista/array_aleatorio_vista.php");
    exit;

    ?>